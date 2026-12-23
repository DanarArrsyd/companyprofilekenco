<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Minimal reusable upload foundation — safe storage for images and
 * documents. MIME/size rules live in each Form Request (the standard
 * Laravel validation layer); this service only handles safe naming,
 * storage, and best-effort image optimization.
 */
class MediaUploadService
{
    /**
     * Longest side, in pixels, an optimized image is constrained to.
     * Public pages never display an image larger than this, and raw
     * camera/phone uploads routinely arrive several times over it.
     */
    private const MAX_DIMENSION = 2000;

    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Store a public image (jpg/jpeg/png/webp) and return its relative path.
     * The path may end in .webp even if the upload didn't — see optimizeNewUpload().
     */
    public function storePublicImage(UploadedFile $file, string $directory): string
    {
        $path = $file->storeAs($directory, $this->safeFilename($file), 'public');

        return $this->optimizeNewUpload($path) ?? $path;
    }

    /**
     * Store a public image exactly as uploaded — no resize or WebP re-encode.
     * For small assets whose format matters, like a favicon (.ico has no
     * WebP equivalent and browser tabs need the original transparency).
     */
    public function storePublicImageAsIs(UploadedFile $file, string $directory): string
    {
        return $file->storeAs($directory, $this->safeFilename($file), 'public');
    }

    /**
     * Store a private document (e.g. a certification PDF) and return its
     * relative path on the private local disk.
     */
    public function storePrivateDocument(UploadedFile $file, string $directory): string
    {
        return $file->storeAs($directory, $this->safeFilename($file), 'local');
    }

    /**
     * Store any allowed public file (image or document) for the Media
     * Library, applying WebP optimization only when it's an image.
     */
    public function storePublicFile(UploadedFile $file, string $directory): string
    {
        $path = $file->storeAs($directory, $this->safeFilename($file), 'public');

        if (str_starts_with($file->getMimeType() ?: '', 'image/')) {
            return $this->optimizeNewUpload($path) ?? $path;
        }

        return $path;
    }

    /**
     * Replace the file at an existing Media Library path in place, so any
     * stored reference to that path keeps resolving to the new content.
     * The path (and its extension) can't change here, so an image in another
     * format is re-encoded to the format the path promises.
     *
     * @throws ValidationException when the image cannot be converted.
     */
    public function replacePublicFile(string $existingPath, UploadedFile $file): void
    {
        $extension = strtolower(pathinfo($existingPath, PATHINFO_EXTENSION));
        $image = in_array($extension, self::IMAGE_EXTENSIONS, true) ? $this->loadImage($file->getRealPath()) : null;

        if ($image) {
            $this->writeImage($image, Storage::disk('public')->path($existingPath), $extension);
        } elseif (pathinfo($this->safeFilename($file), PATHINFO_EXTENSION) === ($extension === 'jpeg' ? 'jpg' : $extension)) {
            Storage::disk('public')->put($existingPath, file_get_contents($file->getRealPath()));
        } else {
            throw ValidationException::withMessages(['file' => "This file could not be converted to {$extension}. Upload a {$extension} file instead."]);
        }

        // Same path, new pixels: stale responsive copies must be rebuilt.
        app(ImageVariantService::class)->forget($existingPath);
    }

    /**
     * Actual size/dimensions/mime of a stored public file, read from disk
     * so it reflects optimization (resize, WebP conversion) rather than
     * whatever the original upload looked like before it was processed.
     */
    public function metadataOf(string $path): array
    {
        $fullPath = Storage::disk('public')->path($path);
        $imageInfo = @getimagesize($fullPath);

        return [
            'size' => @filesize($fullPath) ?: null,
            'width' => $imageInfo[0] ?? null,
            'height' => $imageInfo[1] ?? null,
            'mime_type' => $imageInfo['mime'] ?? null,
        ];
    }

    public function deletePublic(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
            app(ImageVariantService::class)->forget($path);
        }
    }

    public function deletePrivate(?string $path): void
    {
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }

    /**
     * Stored extensions come from the sniffed content, never the client's
     * file name: validation checks the bytes, so trusting the name would let
     * a valid PDF/PNG named "x.html" land on the public disk as same-origin
     * HTML. Anything outside the upload allowlist is stored inert as .bin.
     */
    private const STORABLE_EXTENSIONS = ['jpg', 'png', 'webp', 'pdf', 'ico', 'doc', 'docx'];

    private function safeFilename(UploadedFile $file): string
    {
        $extension = strtolower((string) $file->guessExtension());
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;

        if (! in_array($extension, self::STORABLE_EXTENSIONS, true)) {
            $extension = 'bin';
        }

        return Str::uuid()->toString().'.'.$extension;
    }

    /**
     * Convert a freshly stored image to a size-constrained WebP file and
     * return its (renamed) path, deleting the original. Safe to rename
     * here because nothing references this path yet. Returns null (keep
     * the original path/format untouched) when GD or WebP isn't available.
     */
    private function optimizeNewUpload(string $path): ?string
    {
        $disk = Storage::disk('public');
        $image = $this->loadImage($disk->path($path));

        if (! $image) {
            return null;
        }

        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $path);
        $this->writeImage($image, $disk->path($webpPath), 'webp');

        if ($webpPath !== $path) {
            $disk->delete($path);
        }

        return $webpPath;
    }

    private function writeImage(\GdImage $image, string $fullPath, string $extension): void
    {
        try {
            match ($extension) {
                'jpg', 'jpeg' => imagejpeg($image, $fullPath, 85),
                'png' => imagepng($image, $fullPath),
                'webp' => imagewebp($image, $fullPath, 82),
            };
        } finally {
            imagedestroy($image);
        }
    }

    /**
     * Best-effort image read, ready to store: upright and no larger than
     * MAX_DIMENSION. The format comes from the content, not the file name.
     * Returns null (caller keeps the file untouched) when GD/WebP support is
     * missing or the file isn't a format we know how to decode —
     * optimization must never block or corrupt an upload.
     */
    private function loadImage(string $fullPath): ?\GdImage
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return null;
        }

        try {
            $type = @getimagesize($fullPath)[2] ?? null;

            $image = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($fullPath),
                IMAGETYPE_PNG => @imagecreatefrompng($fullPath),
                IMAGETYPE_WEBP => @imagecreatefromwebp($fullPath),
                default => null,
            };

            if (! $image instanceof \GdImage) {
                return null;
            }

            imagepalettetotruecolor($image);
            $image = $this->constrainDimensions($image);

            if ($type === IMAGETYPE_JPEG) {
                $image = $this->applyOrientation($image, $fullPath);
            }

            imagealphablending($image, true);
            imagesavealpha($image, true);

            return $image;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Phones store portrait photos sideways plus an EXIF note on how to turn
     * them. Re-encoding drops that note, so turn the pixels themselves.
     */
    private function applyOrientation(\GdImage $image, string $fullPath): \GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($fullPath)['Orientation'] ?? 1) : 1;

        // Degrees are counter-clockwise, as imagerotate() expects.
        $degrees = match ($orientation) {
            3, 4 => 180,
            5, 6 => 270,
            7, 8 => 90,
            default => 0,
        };

        if ($degrees !== 0) {
            $image = imagerotate($image, $degrees, 0) ?: $image;
        }

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }

    private function constrainDimensions(\GdImage $image): \GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= self::MAX_DIMENSION && $height <= self::MAX_DIMENSION) {
            return $image;
        }

        $scale = self::MAX_DIMENSION / max($width, $height);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);

        return $resized;
    }
}

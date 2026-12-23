<?php

use App\Models\Article;
use App\Models\Media;
use App\Models\User;
use App\Services\ImageVariantService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;

beforeEach(function () {
    Storage::fake('public');
    Permission::findOrCreate('media.manage', 'web');
});

function createMediaAdmin(): User
{
    $user = User::factory()->create();
    $user->givePermissionTo('media.manage');

    return $user;
}

function responsiveCopyUrl(string $path): string
{
    return '/storage/'.app(ImageVariantService::class)->variantPath($path, 480);
}

test('authorized user can view the media library', function () {
    $user = createMediaAdmin();

    $this->actingAs($user)->get(route('admin.media'))->assertOk();
});

test('unauthorized user is denied access to the media library', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.media'))->assertForbidden();
});

test('valid image upload is accepted and creates a media record', function () {
    $user = createMediaAdmin();

    $response = $this->actingAs($user)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->image('photo.jpg', 400, 300)->size(500),
        'alt_text' => 'A test photo',
    ]);

    $response->assertRedirect();
    $media = Media::where('original_name', 'photo.jpg')->firstOrFail();
    expect($media->width)->toBe(400)->and($media->height)->toBe(300);
    Storage::disk('public')->assertExists($media->path);
});

test('invalid mime type is rejected', function () {
    $user = createMediaAdmin();

    $response = $this->actingAs($user)->post(route('admin.media.store'), [
        'file' => UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload'),
    ]);

    $response->assertSessionHasErrors('file');
});

test('media not referenced by content can be deleted', function () {
    $user = createMediaAdmin();
    $media = Media::factory()->create();

    $response = $this->actingAs($user)->delete(route('admin.media.destroy', $media));

    $response->assertRedirect();
    $this->assertDatabaseMissing('media', ['id' => $media->id]);
});

test('media still referenced by content cannot be deleted', function () {
    $user = createMediaAdmin();
    $media = Media::factory()->create();
    Article::factory()->create(['featured_image' => $media->path]);

    $response = $this->actingAs($user)->delete(route('admin.media.destroy', $media));

    $response->assertRedirect()->assertSessionHas('error');
    $this->assertDatabaseHas('media', ['id' => $media->id]);
});

test('alt text can be updated', function () {
    $user = createMediaAdmin();
    $media = Media::factory()->create(['alt_text' => 'Old text']);

    $response = $this->actingAs($user)->put(route('admin.media.alt-text', $media), ['alt_text' => 'New text']);

    $response->assertRedirect();
    expect($media->fresh()->alt_text)->toBe('New text');
});

test('private CV uploads never appear in the media library', function () {
    $user = createMediaAdmin();
    Media::factory()->create(['original_name' => 'public-asset.jpg']);

    $response = $this->actingAs($user)->get(route('admin.media'));

    $response->assertInertia(fn ($page) => $page
        ->component('admin/media/Index')
        ->has('media.data', 1)
    );
});

test('picker response includes pagination and usage count', function () {
    $user = createMediaAdmin();
    $media = Media::factory()->create(['path' => 'library/used.jpg', 'mime_type' => 'image/jpeg']);
    Article::factory()->create(['featured_image' => $media->path]);

    $this->actingAs($user)
        ->getJson(route('admin.media.picker', ['type' => 'image']))
        ->assertOk()
        ->assertJsonPath('data.0.usage_count', 1)
        ->assertJsonStructure(['current_page', 'last_page', 'data']);
});

test('media library response includes asset usages', function () {
    $user = createMediaAdmin();
    $media = Media::factory()->create(['path' => 'library/used.jpg']);
    $article = Article::factory()->create([
        'title' => 'Shared image article',
        'featured_image' => $media->path,
    ]);

    $this->actingAs($user)
        ->get(route('admin.media'))
        ->assertInertia(fn ($page) => $page
            ->where('media.data.0.usage_count', 1)
            ->where('media.data.0.usages.0.type', 'article')
            ->where('media.data.0.usages.0.id', $article->id)
            ->where('media.data.0.usages.0.label', 'Shared image article')
        );
});

/** A JPEG whose pixels are landscape but whose EXIF note says how to turn them. */
function jpegWithOrientation(int $orientation, int $width, int $height): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    imagefilledrectangle($image, 0, 0, intdiv($width, 2) - 1, $height, imagecolorallocate($image, 255, 0, 0));
    imagefilledrectangle($image, intdiv($width, 2), 0, $width, $height, imagecolorallocate($image, 0, 0, 255));
    ob_start();
    imagejpeg($image, null, 95);
    $jpeg = ob_get_clean();

    $exif = "Exif\0\0II*\0".pack('VvvvVvvV', 8, 1, 0x0112, 3, 1, $orientation, 0, 0);

    return UploadedFile::fake()->createWithContent(
        'phone.jpg',
        substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2),
    );
}

test('replacing an image with another format keeps the path, its format and the responsive copies', function (string $format) {
    $this->actingAs(createMediaAdmin())->post(route('admin.media.store'), ['file' => UploadedFile::fake()->image('old.jpg', 1200, 800)]);
    $media = Media::firstOrFail();

    $this->post(route('admin.media.replace', $media), ['file' => UploadedFile::fake()->image("new.{$format}", 1000, 500)])
        ->assertSessionHasNoErrors();

    expect($media->fresh()->path)->toBe($media->path)
        ->and($media->fresh()->mime_type)->toBe('image/webp')
        ->and($media->fresh()->width)->toBe(1000)
        ->and(getimagesize(Storage::disk('public')->path($media->path))['mime'])->toBe('image/webp');
    $this->get(responsiveCopyUrl($media->path))->assertOk();
})->with(['jpg', 'png', 'webp']);

test('images and documents cannot replace each other', function () {
    $this->actingAs(createMediaAdmin());
    $pdf = fn () => UploadedFile::fake()->createWithContent('file.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");

    $this->post(route('admin.media.store'), ['file' => UploadedFile::fake()->image('photo.jpg')]);
    $this->post(route('admin.media.store'), ['file' => $pdf()]);
    $image = Media::where('original_name', 'photo.jpg')->firstOrFail();
    $document = Media::where('original_name', 'file.pdf')->firstOrFail();

    $this->post(route('admin.media.replace', $image), ['file' => $pdf()])->assertSessionHasErrors('file');
    $this->post(route('admin.media.replace', $document), ['file' => UploadedFile::fake()->image('photo.png')])->assertSessionHasErrors('file');
    $this->post(route('admin.media.replace', $document), ['file' => $pdf()])->assertSessionHasNoErrors();

    expect($image->fresh()->mime_type)->toBe('image/webp')
        ->and($document->fresh()->mime_type)->toBe('application/pdf');
});

test('an image left in the wrong format by an earlier replacement still gets responsive copies', function () {
    Storage::disk('public')->put('library/legacy.webp', UploadedFile::fake()->image('legacy.png', 900, 600)->getContent());

    $this->get(responsiveCopyUrl('library/legacy.webp'))->assertOk();
});

test('phone photos are stored upright', function (int $orientation, string $redEdge) {
    $this->actingAs(createMediaAdmin())->post(route('admin.media.store'), ['file' => jpegWithOrientation($orientation, 600, 300)]);
    $media = Media::firstOrFail();
    $image = imagecreatefromwebp(Storage::disk('public')->path($media->path));
    [$w, $h] = [imagesx($image), imagesy($image)];
    $points = ['left' => [20, $h / 2], 'right' => [$w - 20, $h / 2], 'top' => [$w / 2, 20], 'bottom' => [$w / 2, $h - 20]];
    $red = fn (string $edge) => (imagecolorat($image, (int) $points[$edge][0], (int) $points[$edge][1]) >> 16 & 0xFF) > 200;

    expect([$media->width, $media->height])->toBe(in_array($redEdge, ['top', 'bottom'], true) ? [300, 600] : [600, 300])
        ->and($red($redEdge))->toBeTrue()
        ->and($red(['left' => 'right', 'right' => 'left', 'top' => 'bottom', 'bottom' => 'top'][$redEdge]))->toBeFalse();
})->with([
    'untouched' => [1, 'left'],
    'mirrored' => [2, 'right'],
    'upside down' => [3, 'right'],
    'flipped' => [4, 'left'],
    'transposed' => [5, 'top'],
    'turned right' => [6, 'top'],
    'transversed' => [7, 'bottom'],
    'turned left' => [8, 'bottom'],
])->skip(! function_exists('exif_read_data'), 'The exif extension is missing.');

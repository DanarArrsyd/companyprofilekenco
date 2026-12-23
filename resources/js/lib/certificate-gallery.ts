/** Rules of the certificate gallery (/certifications), kept free of React so they can be tested. */

export type GalleryLayout = 'empty' | 'single' | 'stage' | 'wall';

/** Beyond this many, stepping through a stage is slower than seeing everything at once. */
const STAGE_MAX = 6;

export function galleryLayout(count: number): GalleryLayout {
    if (count <= 0) return 'empty';
    if (count === 1) return 'single';

    return count <= STAGE_MAX ? 'stage' : 'wall';
}

/** CMS order, with expired certificates behind the current ones. */
export function orderCertificates<T extends { is_expired?: boolean }>(items: T[]): T[] {
    return [...items.filter((item) => !item.is_expired), ...items.filter((item) => item.is_expired)];
}

/** Index of the slide whose centre is closest to `position`. */
export function nearestIndex(centers: number[], position: number): number {
    return centers.reduce(
        (nearest, center, index) => (Math.abs(center - position) < Math.abs(centers[nearest] - position) ? index : nearest),
        0,
    );
}

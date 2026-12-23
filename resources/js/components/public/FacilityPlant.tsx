import type { FacilityFeatureItem } from '@/components/public/FacilityFeature';
import { ImagePlaceholder } from '@/components/public/ImagePlaceholder';
import { MachineFigures } from '@/components/public/MachineFigures';
import { IMAGE_SIZES, responsiveImage } from '@/lib/responsive-image';

/** One production site: the whole photo first, then where it is and what runs in it. */
export function FacilityPlant({ facility }: { facility: FacilityFeatureItem }) {
    const machines = facility.machines ?? [];

    return (
        <article>
            <div data-reveal="image" className="aspect-[4/3] w-full overflow-hidden rounded-lg bg-muted sm:aspect-[16/9]">
                {facility.image ? (
                    <img
                        {...responsiveImage(facility.image, IMAGE_SIZES.content)}
                        alt={facility.name}
                        loading="lazy"
                        decoding="async"
                        className="h-full w-full object-cover"
                    />
                ) : (
                    <ImagePlaceholder />
                )}
            </div>

            <div className="mt-8 grid gap-10 lg:mt-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-16">
                <div data-reveal="up">
                    <h3 className="text-balance text-h3 text-navy-900">{facility.name}</h3>
                    {facility.location && <p className="mt-2 text-body text-slate-700">{facility.location}</p>}
                    {facility.description && <p className="mt-4 max-w-[34rem] text-pretty text-body text-slate-700">{facility.description}</p>}
                </div>
                {machines.length > 0 && <MachineFigures machines={machines} className="sm:grid-cols-3" />}
            </div>
        </article>
    );
}

import { Link } from '@inertiajs/react';

import { Breadcrumb, type BreadcrumbItem } from '@/components/public/Breadcrumb';
import { Container } from '@/components/public/Section';
import { useLocale } from '@/hooks/use-locale';
import { responsiveImage } from '@/lib/responsive-image';

/** The photo fills the panel on phones and tablets, and its right 58% on desktop. */
const PANEL_SIZES = '(min-width: 1024px) 58vw, 100vw';

/**
 * One process, one screen: the capability photo with its name and summary.
 * The photos are portrait, so on desktop they fill the right side and melt
 * into navy instead of being stretched across the screen; on smaller screens
 * they fill the panel and the text sits on a navy base that grows with it.
 * With `href` the whole panel links to the capability; without it, the panel
 * is the opening of the detail page.
 */
export function CapabilityPanel({
    name,
    summary,
    image,
    href,
    priority = false,
    as: Heading = 'h2',
    breadcrumb,
}: {
    name: string;
    summary?: string | null;
    image?: string | null;
    href?: string;
    /** Load the photo first: only for the panel visible when the page opens. */
    priority?: boolean;
    as?: 'h1' | 'h2';
    breadcrumb?: BreadcrumbItem[];
}) {
    const { localize, t } = useLocale();
    const height = image
        ? 'min-h-[max(28rem,80svh)] lg:min-h-[max(30rem,85svh)]'
        : 'min-h-[24rem]';
    const className = `group/panel relative isolate flex w-full items-end overflow-hidden bg-navy-950 text-white lg:items-center ${height}`;

    const content = (
        <>
            {image && (
                <div data-reveal-skip className="absolute inset-0 -z-10 lg:left-[42%]">
                    <img
                        {...responsiveImage(image, PANEL_SIZES)}
                        alt=""
                        decoding="async"
                        {...(priority ? { loading: 'eager', fetchPriority: 'high' } : { loading: 'lazy' })}
                        className={`h-full w-full object-cover object-[50%_32%] ${href ? 'transition-transform duration-700 ease-out group-hover/panel:scale-[1.03] motion-reduce:transition-none' : ''}`}
                    />
                    {/* Wider than the photo by a hair so no bright edge shows while it zooms. */}
                    <div
                        aria-hidden="true"
                        className="absolute inset-y-0 -left-px hidden w-2/3 bg-gradient-to-r from-navy-950 via-navy-950/50 to-transparent lg:block"
                    />
                </div>
            )}

            {/* As the page opener the text keeps clear of the fixed header, however long it gets. */}
            <div
                className={`relative w-full ${breadcrumb ? 'mt-28 lg:mt-0' : ''} ${image ? "bg-navy-950/85 before:absolute before:inset-x-0 before:bottom-full before:h-40 before:bg-gradient-to-t before:from-navy-950/85 before:to-transparent before:content-[''] lg:bg-transparent lg:before:hidden" : ''}`}
            >
                <Container className={`pb-10 pt-2 sm:pb-12 lg:py-16 ${breadcrumb ? 'lg:pt-28' : ''}`}>
                    <div data-reveal="up" className="lg:max-w-[29rem]">
                        {breadcrumb && <Breadcrumb items={breadcrumb} tone="inverse" />}
                        <Heading className={`text-balance break-words text-[2.5rem] font-bold leading-[1.05] tracking-tight sm:text-[3.25rem] lg:text-[4rem] ${breadcrumb ? 'mt-5' : ''}`}>
                            {name}
                        </Heading>
                        {summary && <p className="mt-4 max-w-[34rem] text-pretty text-body-lg text-white/85">{summary}</p>}
                        {href && (
                            <span className="mt-6 inline-block border-b border-white/50 pb-1 text-body font-semibold transition-colors group-hover/panel:border-white">
                                {t('View process')}
                            </span>
                        )}
                    </div>
                </Container>
            </div>
        </>
    );

    if (href) {
        return (
            <Link
                href={localize(href)}
                className={`${className} focus-visible:outline-none focus-visible:after:absolute focus-visible:after:inset-2 focus-visible:after:rounded-lg focus-visible:after:ring-2 focus-visible:after:ring-white focus-visible:after:content-['']`}
            >
                {content}
            </Link>
        );
    }

    return <section className={className}>{content}</section>;
}

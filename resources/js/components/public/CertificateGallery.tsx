import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useEffect, useRef, useState, type KeyboardEvent, type ReactNode } from 'react';

import { CertificateDialog } from '@/components/public/CertificateDialog';
import { CertificateSheet } from '@/components/public/CertificateSheet';
import type { CertificationItemData } from '@/components/public/CertificationItem';
import { Container } from '@/components/public/Section';
import { useLocale } from '@/hooks/use-locale';
import { galleryLayout, nearestIndex, orderCertificates } from '@/lib/certificate-gallery';

const SHEET_CLASS = 'block aspect-[1/1.414] w-full overflow-hidden rounded-lg border border-border bg-white';
const FOCUS_CLASS = 'rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-4';

/** One certificate stands alone, up to six share a stage, more become a wall. */
export function CertificateGallery({ certifications }: { certifications: CertificationItemData[] }) {
    const { t } = useLocale();
    const [opened, setOpened] = useState<CertificationItemData | null>(null);
    const items = orderCertificates(certifications);
    const layout = galleryLayout(items.length);

    if (layout === 'empty') {
        return (
            <Container className="pb-24 pt-6 text-center">
                <p className="text-body text-muted-foreground">{t('No certifications published yet.')}</p>
            </Container>
        );
    }

    return (
        <>
            {layout === 'wall' ? <Wall items={items} onOpen={setOpened} /> : <Stage items={items} onOpen={setOpened} />}
            <CertificateDialog cert={opened} onClose={() => setOpened(null)} />
        </>
    );
}

interface LayoutProps {
    items: CertificationItemData[];
    onOpen: (cert: CertificationItemData) => void;
}

function Stage({ items, onOpen }: LayoutProps) {
    const { t } = useLocale();
    const listRef = useRef<HTMLUListElement>(null);
    const [active, setActive] = useState(0);
    const current = items[Math.min(active, items.length - 1)];
    const several = items.length > 1;

    // The centred certificate is whatever the visitor scrolled to, however they did it.
    useEffect(() => {
        const list = listRef.current;
        if (!list) return;

        let frame = 0;
        const sync = () => {
            frame = 0;
            const centers = Array.from(list.children, (slide) => (slide as HTMLElement).offsetLeft + (slide as HTMLElement).offsetWidth / 2);
            setActive(nearestIndex(centers, list.scrollLeft + list.clientWidth / 2));
        };
        const onScroll = () => {
            frame ||= requestAnimationFrame(sync);
        };

        sync(); // A reload can restore an earlier scroll position.
        list.addEventListener('scroll', onScroll, { passive: true });
        return () => {
            list.removeEventListener('scroll', onScroll);
            cancelAnimationFrame(frame);
        };
    }, []);

    const goTo = (index: number, focus = false) => {
        const list = listRef.current;
        const slide = list?.children[index] as HTMLElement | undefined;
        if (!list || !slide) return;

        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (focus) slide.querySelector('button')?.focus({ preventScroll: true });
        list.scrollTo({ left: slide.offsetLeft - (list.clientWidth - slide.offsetWidth) / 2, behavior: still ? 'auto' : 'smooth' });
    };

    const onKeyDown = (event: KeyboardEvent) => {
        const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
        if (!step || !several) return;

        event.preventDefault();
        goTo(Math.min(Math.max(active + step, 0), items.length - 1), true);
    };

    return (
        <section aria-label={t('Certifications')} className="overflow-hidden pb-20 lg:pb-24">
            <div data-reveal="auto">
                <ul
                    ref={listRef}
                    data-reveal-skip
                    onKeyDown={onKeyDown}
                    className="certificate-stage scrollbar-hide relative flex snap-x snap-mandatory gap-2 overflow-x-auto overscroll-x-contain py-4 sm:gap-4"
                >
                    {items.map((cert, index) => {
                        const isActive = index === active;

                        return (
                            <li key={cert.id} className="w-[var(--sheet)] shrink-0 snap-center">
                                <button
                                    type="button"
                                    onClick={() => (isActive ? onOpen(cert) : goTo(index))}
                                    aria-label={t(isActive ? 'Enlarge :name' : 'Show :name', { name: cert.name })}
                                    aria-current={several && isActive ? 'true' : undefined}
                                    className={`block w-full transition-[transform,opacity] duration-300 motion-reduce:transition-none ${FOCUS_CLASS} ${
                                        isActive ? 'cursor-zoom-in' : 'scale-[0.82] opacity-45 hover:opacity-70 focus-visible:opacity-100'
                                    }`}
                                >
                                    <span className={SHEET_CLASS}><CertificateSheet cert={cert} sizes="22rem" eager={index === 0} /></span>
                                </button>
                            </li>
                        );
                    })}
                </ul>

                <Container data-reveal-skip className="mt-6 flex flex-col items-center text-center">
                    <div aria-live="polite" aria-atomic="true"><Details cert={current} /></div>

                    {several && (
                        <div className="mt-7 flex items-center gap-4">
                            <StepButton label={t('Previous certificate')} disabled={active === 0} onClick={() => goTo(active - 1)}>
                                <ChevronLeft className="h-5 w-5" aria-hidden="true" />
                            </StepButton>
                            <span className="min-w-12 text-small tabular-nums text-slate-700">{active + 1} / {items.length}</span>
                            <StepButton label={t('Next certificate')} disabled={active === items.length - 1} onClick={() => goTo(active + 1)}>
                                <ChevronRight className="h-5 w-5" aria-hidden="true" />
                            </StepButton>
                        </div>
                    )}
                </Container>
            </div>
        </section>
    );
}

function StepButton({ label, disabled, onClick, children }: { label: string; disabled: boolean; onClick: () => void; children: ReactNode }) {
    return (
        <button
            type="button"
            onClick={onClick}
            aria-label={label}
            // Stays focusable at the ends, so keyboard focus is not lost on the last step.
            aria-disabled={disabled}
            className={`inline-flex h-11 w-11 items-center justify-center rounded-full border border-border bg-white text-navy-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2 ${
                disabled ? 'cursor-default opacity-35' : 'hover:border-navy-900'
            }`}
        >
            {children}
        </button>
    );
}

function Details({ cert }: { cert: CertificationItemData }) {
    const { t, formatDate } = useLocale();
    const facts = [
        cert.certificate_number && t('No. :number', { number: cert.certificate_number }),
        cert.issued_at && t('Issued :date', { date: formatDate(cert.issued_at) }),
    ].filter(Boolean);

    return (
        <>
            <h2 className="max-w-2xl text-balance break-words text-h3 text-navy-900">{cert.name}</h2>
            {cert.issuer && <p className="mt-2 max-w-xl text-balance text-body text-slate-700">{cert.issuer}</p>}
            <Validity cert={cert} className="mt-2 text-body" />
            {facts.length > 0 && <p className="mt-2 text-small text-muted-foreground">{facts.join(' · ')}</p>}
        </>
    );
}

function Validity({ cert, className }: { cert: CertificationItemData; className: string }) {
    const { t, formatDate } = useLocale();

    if (cert.is_expired) return <p className={`${className} font-medium text-danger`}>{t('Expired')}</p>;
    if (!cert.expires_at) return null;

    return <p className={`${className} text-slate-700`}>{t('Valid until :date', { date: formatDate(cert.expires_at) })}</p>;
}

function Wall({ items, onOpen }: LayoutProps) {
    const { t } = useLocale();

    return (
        <Container as="section" aria-label={t('Certifications')} className="pb-20 pt-4 lg:pb-24">
            <ul data-reveal-group className="grid grid-cols-2 gap-x-4 gap-y-10 md:grid-cols-3 md:gap-x-6 lg:grid-cols-4 lg:gap-x-8">
                {items.map((cert) => (
                    <li key={cert.id} className="min-w-0">
                        <button type="button" onClick={() => onOpen(cert)} aria-label={t('Enlarge :name', { name: cert.name })} className={`group block w-full cursor-zoom-in ${FOCUS_CLASS}`}>
                            <span className={`${SHEET_CLASS} transition-colors group-hover:border-navy-900`}><CertificateSheet cert={cert} sizes="(min-width: 1024px) 18rem, 45vw" /></span>
                        </button>
                        <h2 className="mt-4 break-words text-h4 text-navy-900">{cert.name}</h2>
                        {cert.issuer && <p className="mt-1 text-small text-slate-700">{cert.issuer}</p>}
                        <Validity cert={cert} className="mt-1 text-small" />
                    </li>
                ))}
            </ul>
        </Container>
    );
}

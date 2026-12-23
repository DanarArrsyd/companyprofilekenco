import { ArrowUpRight, X } from 'lucide-react';
import { useEffect, useRef, type MouseEvent } from 'react';

import { CertificateSheet } from '@/components/public/CertificateSheet';
import type { CertificationItemData } from '@/components/public/CertificationItem';
import { useLocale } from '@/hooks/use-locale';
import { IMAGE_SIZES } from '@/lib/responsive-image';

/** Large view of one certificate. Closes with Esc, the button or a click beside it. */
export function CertificateDialog({ cert, onClose }: { cert: CertificationItemData | null; onClose: () => void }) {
    const { localizedRoute, t } = useLocale();
    const ref = useRef<HTMLDialogElement>(null);

    useEffect(() => {
        if (cert && !ref.current?.open) ref.current?.showModal();
    }, [cert]);

    // Safari has no `closedby`: the dialog has no padding, so only its backdrop targets the element itself.
    const closeOnBackdrop = (event: MouseEvent<HTMLDialogElement>) => {
        if (event.target === event.currentTarget) event.currentTarget.close();
    };

    return (
        <dialog
            ref={ref}
            closedby="any"
            onClose={onClose}
            onClick={closeOnBackdrop}
            data-lenis-prevent
            aria-labelledby="certificate-dialog-title"
            className="certificate-dialog m-auto w-[min(94vw,60rem)] max-w-none overflow-hidden rounded-lg bg-white p-0 text-foreground"
        >
            {cert && (
                <div className="flex h-[92dvh] flex-col">
                    <div className="flex items-center justify-between gap-4 border-b border-border px-4 py-3 sm:px-6">
                        <h2 id="certificate-dialog-title" className="min-w-0 truncate text-body font-semibold text-navy-900">{cert.name}</h2>
                        <div className="flex shrink-0 items-center gap-2">
                            {cert.has_document && (
                                <a
                                    href={localizedRoute('public.certifications.document', cert.id)}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="inline-flex h-11 items-center gap-1.5 rounded px-3 text-small font-medium text-navy-700 transition-colors hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700"
                                >
                                    {t('Open PDF')} <ArrowUpRight className="h-4 w-4" aria-hidden="true" />
                                </a>
                            )}
                            <button
                                type="button"
                                onClick={() => ref.current?.close()}
                                aria-label={t('Close')}
                                className="inline-flex h-11 w-11 items-center justify-center rounded-full text-navy-900 transition-colors hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700"
                            >
                                <X className="h-5 w-5" aria-hidden="true" />
                            </button>
                        </div>
                    </div>
                    <div className="min-h-0 flex-1 bg-muted p-3 sm:p-6">
                        <CertificateSheet key={cert.id} cert={cert} sizes={IMAGE_SIZES.content} eager />
                    </div>
                </div>
            )}
        </dialog>
    );
}

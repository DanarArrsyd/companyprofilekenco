import type { CertificationItemData } from '@/components/public/CertificationItem';
import { PdfPagePreview } from '@/components/public/PdfPagePreview';
import { useLocale } from '@/hooks/use-locale';
import { responsiveImage } from '@/lib/responsive-image';

/**
 * The certificate itself, filling its parent: page one of the PDF, else the
 * image from the CMS, else a plain sheet carrying the name and issuer.
 */
export function CertificateSheet({ cert, sizes, eager = false }: { cert: CertificationItemData; sizes: string; eager?: boolean }) {
    const { localizedRoute, t } = useLocale();

    const fallback = cert.image ? (
        <img
            {...responsiveImage(cert.image, sizes)}
            alt={t('Certification mark for :name', { name: cert.name })}
            loading={eager ? 'eager' : 'lazy'}
            draggable={false}
            className="h-full w-full object-contain p-[8%]"
        />
    ) : (
        <span className="flex h-full w-full flex-col items-center justify-center gap-3 p-[10%] text-center">
            <span className="text-balance font-montserrat text-h4 text-navy-900">{cert.name}</span>
            {cert.issuer && <span className="text-small text-slate-700">{cert.issuer}</span>}
        </span>
    );

    return cert.has_document
        ? <PdfPagePreview url={localizedRoute('public.certifications.document', cert.id)} name={cert.name} fallback={fallback} />
        : fallback;
}

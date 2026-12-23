import { CertificateGallery } from '@/components/public/CertificateGallery';
import type { CertificationItemData } from '@/components/public/CertificationItem';
import { PageIntro } from '@/components/public/PageIntro';
import { SeoHead } from '@/components/public/SeoHead';
import { useLocale } from '@/hooks/use-locale';
import PublicLayout from '@/layouts/PublicLayout';
import { ResolvedSeo } from '@/types/cms';

export default function Index({ certifications, seo }: { certifications: CertificationItemData[]; seo: ResolvedSeo }) {
    const { t } = useLocale();

    return (
        <PublicLayout>
            <SeoHead seo={seo} />
            <PageIntro
                align="center"
                breadcrumb={[{ label: t('Home'), href: '/' }, { label: t('Certifications') }]}
                heading={t('Certifications')}
                description={t('Recognised, audited and maintained.')}
            />
            <CertificateGallery certifications={certifications} />
        </PublicLayout>
    );
}

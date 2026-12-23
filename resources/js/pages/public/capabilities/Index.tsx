import { CapabilityPanel } from '@/components/public/CapabilityPanel';
import type { CapabilityCardItem } from '@/components/public/CapabilityShowcase';
import { PageIntro } from '@/components/public/PageIntro';
import { Container } from '@/components/public/Section';
import { SeoHead } from '@/components/public/SeoHead';
import { useLocale } from '@/hooks/use-locale';
import PublicLayout from '@/layouts/PublicLayout';
import { ResolvedSeo } from '@/types/cms';

export default function Index({ capabilities, seo }: { capabilities: CapabilityCardItem[]; seo: ResolvedSeo }) {
    const { t } = useLocale();

    return (
        <PublicLayout>
            <SeoHead seo={seo} />

            <PageIntro
                breadcrumb={[{ label: t('Home'), href: '/' }, { label: t('Capabilities') }]}
                heading={t('Manufacturing Capabilities')}
                description={t('Integrated manufacturing capabilities supporting production, engineering, fabrication, and assembly processes with a strong focus on quality, precision, and efficiency.')}
            />

            {capabilities.length === 0 ? (
                <Container className="pb-12 md:pb-14 lg:pb-16">
                    <p className="text-small text-muted-foreground">{t('No capabilities published yet.')}</p>
                </Container>
            ) : (
                // The space below keeps the last navy panel off the navy footer.
                <ul className="pb-16 md:pb-24 lg:pb-28">
                    {capabilities.map((capability, index) => (
                        <li key={capability.id}>
                            <CapabilityPanel
                                name={capability.name}
                                summary={capability.summary}
                                image={capability.featured_image}
                                href={`/capabilities/${capability.slug}`}
                                priority={index === 0}
                            />
                        </li>
                    ))}
                </ul>
            )}
        </PublicLayout>
    );
}

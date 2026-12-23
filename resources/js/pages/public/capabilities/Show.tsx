import { Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';

import type { BreadcrumbItem } from '@/components/public/Breadcrumb';
import { CapabilityPanel } from '@/components/public/CapabilityPanel';
import { MachineFigures, type MachineFigure } from '@/components/public/MachineFigures';
import { Container, Section } from '@/components/public/Section';
import { SeoHead } from '@/components/public/SeoHead';
import { useLocale } from '@/hooks/use-locale';
import PublicLayout from '@/layouts/PublicLayout';
import { ResolvedSeo } from '@/types/cms';

interface Step {
    id: number; title: string; description: string | null;
}

interface Capability {
    id: number; name: string; summary: string | null; description: string | null;
    featured_image: string | null; steps: Step[]; machines: MachineFigure[];
}

export default function Show({
    capability, others, seo, breadcrumb, schema, preview,
}: {
    capability: Capability;
    others: { id: number; name: string; slug: string }[];
    seo: ResolvedSeo;
    breadcrumb: BreadcrumbItem[];
    schema?: Array<Record<string, unknown> | null>;
    preview: boolean;
}) {
    const { localize, t } = useLocale();

    return (
        // The photo runs under the header, except in the draft preview, whose warning band comes first.
        <PublicLayout heroVariant={preview ? 'solid' : 'transparent-dark'}>
            <SeoHead seo={seo} schema={schema} />

            {preview && (
                <div className="bg-warning/10 px-5 py-2 text-center text-small font-medium text-warning">
                    {t('Draft preview — this capability is not publicly visible.')}
                </div>
            )}

            <CapabilityPanel
                as="h1"
                name={capability.name}
                summary={capability.summary}
                image={capability.featured_image}
                breadcrumb={breadcrumb}
                priority
            />

            {capability.description && (
                <Container spacing="content">
                    <p data-reveal="up" className="max-w-[42rem] text-pretty text-body-lg text-navy-900 lg:text-[1.375rem]">{capability.description}</p>
                </Container>
            )}

            {capability.steps.length > 0 && (
                <Section spacing="content" className="border-t border-border">
                    <h2 className="text-h2 text-navy-900">{t('Process')}</h2>
                    <ol
                        data-reveal-group
                        className={`mt-8 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:mt-10 ${capability.steps.length === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4'}`}
                    >
                        {capability.steps.map((step, index) => (
                            <li key={step.id} className="border-t border-navy-900 pt-5">
                                <span className="font-montserrat text-h3 tabular-nums text-navy-900">{index + 1}</span>
                                <h3 className="mt-3 text-h4 text-navy-900">{step.title}</h3>
                                {step.description && <p className="mt-2 text-pretty text-body text-slate-700">{step.description}</p>}
                            </li>
                        ))}
                    </ol>
                </Section>
            )}

            {capability.machines.length > 0 && (
                <Section spacing="content" className="border-t border-border">
                    <h2 className="text-h2 text-navy-900">{t('Equipment')}</h2>
                    <MachineFigures machines={capability.machines} className="mt-8 sm:grid-cols-2 lg:mt-10 lg:grid-cols-3" />
                </Section>
            )}

            {others.length > 0 && (
                <Section spacing="content" className="border-t border-border">
                    <h2 className="text-h2 text-navy-900">{t('Other processes')}</h2>
                    <ul data-reveal-group className="mt-6 divide-y divide-border border-b border-border lg:mt-8">
                        {others.map((other) => (
                            <li key={other.id}>
                                <Link
                                    href={localize(`/capabilities/${other.slug}`)}
                                    className="group/other flex items-center justify-between gap-6 py-5 font-montserrat text-h4 text-navy-900 hover:text-navy-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-navy-700"
                                >
                                    {other.name}
                                    <ArrowRight aria-hidden="true" className="h-5 w-5 shrink-0 transition-transform duration-300 group-hover/other:translate-x-1 motion-reduce:transition-none" />
                                </Link>
                            </li>
                        ))}
                    </ul>
                </Section>
            )}
        </PublicLayout>
    );
}

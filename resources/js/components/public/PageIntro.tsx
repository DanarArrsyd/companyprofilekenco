import { Breadcrumb, type BreadcrumbItem } from '@/components/public/Breadcrumb';
import { Container } from '@/components/public/Section';

/**
 * The opening of every public menu without a hero photo: breadcrumb, one h1
 * and one sentence, always in the same place and size, so menus differ in
 * their content and not in how they start.
 */
export function PageIntro({
    breadcrumb,
    heading,
    description,
    align = 'left',
    headingId,
}: {
    breadcrumb: BreadcrumbItem[];
    heading: string;
    description?: string;
    align?: 'left' | 'center';
    headingId?: string;
}) {
    const centered = align === 'center';

    return (
        <Container className={`pb-8 pt-7 sm:pt-9 md:pb-10 ${centered ? 'flex flex-col items-center text-center' : ''}`}>
            <Breadcrumb items={breadcrumb} />
            <h1 id={headingId} className="mt-8 max-w-4xl text-balance text-h1 text-navy-900 md:mt-10">{heading}</h1>
            {description && <p className="mt-4 max-w-2xl text-pretty text-body-lg text-slate-700">{description}</p>}
        </Container>
    );
}

import { PageHero } from '@/components/sections/page-hero';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { PageData } from '@/types';

export default function Legal({ page }: { page: PageData }) {
    const t = useT();

    return (
        <>
            <PageHero eyebrow={t('nav.privacy')} title={page.title} lead={page.subtitle} />
            <section className="pb-[var(--spacing-section)]">
                <div className="container-site grid-12">
                    <div className="col-span-4 md:col-span-8 md:col-start-3">
                        <RichText html={page.body} />
                    </div>
                </div>
            </section>
        </>
    );
}

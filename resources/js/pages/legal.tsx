import { PageHero } from '@/components/sections/page-hero';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { PageData } from '@/types';

export default function Legal({ page }: { page: PageData }) {
    const t = useT();

    return (
        <>
            <PageHero eyebrow={t('nav.privacy')} title={page.title} lead={page.subtitle} size="md" overlap />
            <section data-section="legal" className="relative z-[3] -mt-[clamp(4.5rem,9vw,7.5rem)] pb-[var(--spacing-section)]">
                <div className="container-site">
                    <div className="mx-auto max-w-[56rem] rounded-[clamp(1.5rem,3vw,2.25rem)] bg-paper-50 px-6 py-10 shadow-[0_40px_100px_-40px_rgb(14_10_26/0.45)] ring-1 ring-ink-950/[0.06] sm:px-10 md:px-16 md:py-16">
                        <div className="mx-auto max-w-[var(--container-prose)]">
                            <RichText html={page.body} className="text-[1.0625rem]" />
                        </div>
                    </div>
                </div>
            </section>
        </>
    );
}

import { usePage } from '@inertiajs/react';
import { PageHero } from '@/components/sections/page-hero';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { PageData, SharedProps } from '@/types';

/** Dokumen legal sebagai lampiran laporan: subjudul bernomor § otomatis, kolom baca sempit, kolofon di kiri. */
export default function Legal({ page }: { page: PageData }) {
    const t = useT();
    const { site } = usePage<SharedProps>().props;

    return (
        <>
            <PageHero chapterLabel={t('editorial.appendix')} eyebrow={t('nav.privacy')} title={page.title} lead={page.subtitle} cover={false} />
            <section data-section="legal" className="pb-[var(--spacing-section)]">
                <div className="container-site grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                    <aside className="lg:col-span-3">
                        <dl className="border-t-[1.5px] border-ink-950 lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                            <div className="border-b hairline py-4">
                                <dt className="font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">{t('editorial.legal.issuer')}</dt>
                                <dd className="mt-1.5 font-medium">{site.company || site.name}</dd>
                            </div>
                            {site.email && (
                                <div className="border-b hairline py-4">
                                    <dt className="font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">{t('editorial.legal.contact')}</dt>
                                    <dd className="mt-1.5">
                                        <a href={`mailto:${site.email}`} className="link-underline [overflow-wrap:anywhere]">
                                            {site.email}
                                        </a>
                                    </dd>
                                </div>
                            )}
                        </dl>
                    </aside>
                    <div className="min-w-0 lg:col-span-7 lg:col-start-5">
                        <RichText html={page.body} className="prose-legal" />
                    </div>
                </div>
            </section>
        </>
    );
}

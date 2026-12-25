import { usePage } from '@inertiajs/react';
import { PageHero } from '@/components/sections/page-hero';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { PageData, SharedProps } from '@/types';

/** Dokumen legal sebagai lembar spesifikasi: kotak keterangan dokumen di kiri, pasal bernomor (§) di kanan. */
export default function Legal({ page }: { page: PageData }) {
    const t = useT();
    const { site, locale } = usePage<SharedProps>().props;
    const info = [
        { label: t('sheet.legal.document'), value: page.title },
        { label: t('sheet.legal.issuer'), value: site.company },
        { label: t('sheet.legal.language'), value: locale.toUpperCase() },
        { label: t('sheet.sheet'), value: 'LG—01' },
    ];

    return (
        <>
            <PageHero eyebrow={t('nav.privacy')} title={page.title} lead={page.subtitle} sheet="LG—01" />
            <section className="section section-first">
                <div className="container-site grid grid-cols-1 gap-x-10 gap-y-12 lg:grid-cols-12">
                    <aside className="lg:col-span-3">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+1.5rem)]">
                            <p className="border-b-[3px] border-ink-950 pb-3 font-mono text-[0.62rem] tracking-[0.16em] uppercase">{t('sheet.legal.info')}</p>
                            <dl>
                                {info.map((f) => (
                                    <div key={f.label} className="border-b border-ink-950/12 py-3 text-sm">
                                        <dt className="font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{f.label}</dt>
                                        <dd className="mt-1 font-medium">{f.value}</dd>
                                    </div>
                                ))}
                            </dl>
                            <span aria-hidden="true" className="hazard mt-6 block h-1.5 w-16" />
                        </div>
                    </aside>
                    <div className="lg:col-span-8 lg:col-start-5">
                        <RichText html={page.body} className="prose-sheet max-w-[46rem]" />
                    </div>
                </div>
            </section>
        </>
    );
}

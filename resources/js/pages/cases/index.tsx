import { useMemo, useState } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { CaseCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { pad } from '@/components/sections/editorial';
import { FeaturedSpread } from '@/components/sections/home/cases-showcase';
import { PageHero } from '@/components/sections/page-hero';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PageData } from '@/types';

export default function CasesIndex({ page, cases }: { page: PageData<{ intro_title: string; intro_text: string }>; cases: CaseCardType[] }) {
    const t = useT();
    const [filter, setFilter] = useState<string | null>(null);
    const services = useMemo(() => Array.from(new Set(cases.map((c) => c.service).filter(Boolean))) as string[], [cases]);
    const industries = useMemo(() => new Set(cases.map((c) => c.industry)).size, [cases]);
    const years = cases.map((c) => c.year).filter((y): y is number => !!y);
    const span = years.length ? (Math.min(...years) === Math.max(...years) ? String(years[0]) : `${Math.min(...years)}–${String(Math.max(...years)).slice(-2)}`) : null;
    const list = filter ? cases.filter((c) => c.service === filter) : cases;
    const [first, ...rest] = list;
    const showFeatured = !filter && !!first;
    const sheets = showFeatured ? rest : list;

    return (
        <>
            <PageHero
                chapter={2}
                eyebrow={t('cases.count', { n: cases.length })}
                title={page.title}
                lead={page.subtitle}
                meta={[
                    { label: t('editorial.meta.cases_total'), value: pad(cases.length) },
                    { label: t('editorial.meta.industries'), value: pad(industries) },
                    { label: t('editorial.meta.services_used'), value: pad(services.length) },
                    ...(span ? [{ label: t('editorial.meta.period'), value: span }] : []),
                ]}
            />

            <section data-section="cases_grid" className="pb-[var(--spacing-section)]">
                <div className="container-site">
                    <div className="mb-[clamp(3rem,6vw,5rem)] flex flex-col gap-2 border-b hairline md:flex-row md:items-end md:gap-10">
                        <p className="eyebrow shrink-0 pt-4 md:pb-3.5">{t('editorial.filter_service')}</p>
                        <div role="group" aria-label={t('common.service')} className="scrollbar-none -mx-[var(--spacing-gutter)] flex gap-7 overflow-x-auto px-[var(--spacing-gutter)] md:mx-0 md:px-0">
                            {[null, ...services].map((s) => {
                                const n = s ? cases.filter((c) => c.service === s).length : cases.length;

                                return (
                                    <button key={s ?? 'all'} type="button" aria-pressed={filter === s} onClick={() => setFilter(s)} className="index-tab">
                                        {s ?? t('common.all')}
                                        <span className="num text-[0.7rem] opacity-70">{pad(n)}</span>
                                    </button>
                                );
                            })}
                        </div>
                    </div>

                    {showFeatured && (
                        <div className="mb-[var(--spacing-section-sm)]">
                            <h2 className="sr-only">{t('home.featured_case')}</h2>
                            <Reveal>
                                <FeaturedSpread item={first} />
                            </Reveal>
                        </div>
                    )}

                    {sheets.length > 0 && (
                        <>
                            <div className="flex items-baseline justify-between gap-6 pb-8">
                                <h2 className="eyebrow text-ink-950">{t('home.register')}</h2>
                                <p className="eyebrow">{t('editorial.items', { n: sheets.length })}</p>
                            </div>
                            <div className="grid gap-x-[clamp(2rem,5vw,5rem)] gap-y-20 md:grid-cols-2">
                                {sheets.map((c, i) => (
                                    <Reveal key={c.id} delay={(i % 2) * 0.1} className={cn(i % 2 === 1 && 'md:mt-28')}>
                                        <CaseCard item={c} index={showFeatured ? i + 1 : i} sizes="(min-width:768px) 45vw, 92vw" />
                                    </Reveal>
                                ))}
                            </div>
                        </>
                    )}
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="cases_cta" />
        </>
    );
}

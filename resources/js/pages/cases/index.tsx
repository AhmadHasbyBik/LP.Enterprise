import { Link } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { useMemo, useState } from 'react';
import { Counter } from '@/components/motion/counter';
import { Reveal } from '@/components/motion/reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { FeaturedCase } from '@/components/sections/home/cases-showcase';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowBox, CornerTicks, SheetLabel, code, pad } from '@/components/sections/sheet';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PageData } from '@/types';

/** Satu baris register proyek: gambar, kode, judul, klien, industri, tahun, dan angka utama. */
function RegisterRow({ item, index }: { item: CaseCardType; index: number }) {
    const t = useT();

    return (
        <Link href={item.url} data-cursor={t('common.view')} className="group relative isolate grid grid-cols-1 gap-x-8 gap-y-5 border-b border-ink-950/15 py-7 md:grid-cols-12 md:items-center lg:py-8">
            <span aria-hidden="true" className="absolute inset-y-0 -right-[var(--spacing-gutter)] -left-[var(--spacing-gutter)] -z-[1] origin-left scale-x-0 bg-paper-50 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:scale-x-100" />
            <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-32" />

            <div className="relative overflow-hidden md:col-span-4 lg:col-span-3">
                <Picture
                    image={item.image}
                    seed={item.id + 3}
                    sizes="(min-width:1024px) 22vw, (min-width:768px) 32vw, 92vw"
                    className="aspect-[16/10]"
                    imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.06]"
                    alt={item.title}
                />
                <span className="absolute top-3 left-3 bg-ink-950/80 px-2 py-1 font-mono text-[0.62rem] tracking-[0.14em] text-paper-50 uppercase backdrop-blur">{code('SK', index + 1)}</span>
                <CornerTicks className="m-2.5 text-signal-400 opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
            </div>

            <div className="min-w-0 md:col-span-8 lg:col-span-4">
                <p className="font-mono text-[0.62rem] tracking-[0.14em] text-signal-600 uppercase">
                    {item.industry}
                    {item.year ? ` · ${item.year}` : ''}
                </p>
                <h2 className="mt-2.5 font-display text-[clamp(1.35rem,1rem+0.9vw,1.875rem)] leading-[1.08] font-semibold tracking-[-0.015em] text-balance [font-stretch:78%]">{item.title}</h2>
                <p className="mt-2 text-sm text-[var(--site-muted)]">{item.client}</p>
            </div>

            <dl className="grid grid-cols-2 border-t border-l border-ink-950/12 text-sm md:col-span-8 md:col-start-5 lg:col-span-4 lg:col-start-auto">
                <div className="border-r border-b border-ink-950/12 px-3.5 py-2.5">
                    <dt className="font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('common.service')}</dt>
                    <dd className="mt-1 truncate font-medium">{item.service ?? '—'}</dd>
                </div>
                <div className="border-r border-b border-ink-950/12 px-3.5 py-2.5">
                    <dt className="font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('common.year')}</dt>
                    <dd className="mt-1 font-medium">{item.year ?? '—'}</dd>
                </div>
                {item.headline && (
                    <div className="col-span-2 flex items-end justify-between gap-4 border-r border-b border-ink-950/12 bg-ink-950 px-3.5 py-3 text-paper-50">
                        <dt className="max-w-[22ch] text-[0.75rem] leading-snug text-paper-100/70">{item.headline.label}</dt>
                        <dd>
                            <Counter
                                className="font-display text-[2rem] leading-none font-semibold text-signal-400 [font-stretch:72%]"
                                value={item.headline.value}
                                decimals={item.headline.decimals}
                                prefix={item.headline.prefix}
                                suffix={item.headline.suffix}
                            />
                        </dd>
                    </div>
                )}
            </dl>

            <div className="flex items-center md:col-span-12 md:justify-end lg:col-span-1">
                <span className="mr-3 font-medium md:hidden">{t('common.read_more')}</span>
                <ArrowBox />
            </div>
        </Link>
    );
}

export default function CasesIndex({ page, cases }: { page: PageData<{ intro_title: string; intro_text: string }>; cases: CaseCardType[] }) {
    const t = useT();
    const [filter, setFilter] = useState<string | null>(null);
    const services = useMemo(() => Array.from(new Set(cases.map((c) => c.service).filter(Boolean))) as string[], [cases]);
    const industries = useMemo(() => new Set(cases.map((c) => c.industry)).size, [cases]);
    const years = cases.map((c) => c.year).filter(Boolean) as number[];
    const list = filter ? cases.filter((c) => c.service === filter) : cases;
    const [featured, ...rest] = list;
    const showFeatured = !filter && featured;
    const rows = showFeatured ? rest : list;

    return (
        <>
            <PageHero
                eyebrow={t('cases.count', { n: cases.length })}
                title={page.title}
                lead={page.subtitle}
                sheet="SK—00"
                art="truss"
                meta={[
                    { label: t('sheet.cases.projects'), value: pad(cases.length) },
                    { label: t('sheet.cases.industries'), value: pad(industries) },
                    { label: t('sheet.cases.services'), value: pad(services.length) },
                    { label: t('sheet.cases.period'), value: years.length ? `${Math.min(...years)}–${Math.max(...years)}` : '—' },
                ]}
            />

            <section data-section="cases_grid" className="section section-first">
                <div className="container-site">
                    <SheetLabel index={1} label={t('sheet.cases.register')} code="SK—01" />

                    {/* Filter layanan: tab bersudut tajam dengan jumlah proyek */}
                    <div role="group" aria-label={t('common.service')} className="scrollbar-none -mx-[var(--spacing-gutter)] mt-8 flex overflow-x-auto px-[var(--spacing-gutter)]">
                        <div className="flex border border-ink-950/15">
                            {[null, ...services].map((s) => {
                                const n = s ? cases.filter((c) => c.service === s).length : cases.length;

                                return (
                                    <button
                                        key={s ?? 'all'}
                                        type="button"
                                        aria-pressed={filter === s}
                                        onClick={() => setFilter(s)}
                                        className={cn('flex h-11 shrink-0 items-center gap-2.5 border-r border-ink-950/15 px-4 text-sm whitespace-nowrap transition-colors last:border-r-0', filter === s ? 'bg-ink-950 text-paper-100' : 'bg-paper-50/60 hover:bg-paper-50')}
                                    >
                                        {s ?? t('common.all')}
                                        <span className={cn('num text-[0.65rem]', filter === s ? 'text-signal-400' : 'text-stone-500')}>{pad(n)}</span>
                                    </button>
                                );
                            })}
                        </div>
                    </div>

                    <AnimatePresence mode="wait" initial={false}>
                        <m.div key={filter ?? 'all'} initial={{ opacity: 0, y: 12 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0 }} transition={{ duration: 0.45, ease: ease.out }}>
                            {showFeatured && (
                                <Reveal className="mt-10">
                                    <FeaturedCase item={featured} heading="h2" />
                                </Reveal>
                            )}
                            {rows.length > 0 && (
                                <div className="mt-12">
                                    <div className="flex items-end justify-between gap-4 border-b-[3px] border-ink-950 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">
                                        <p>{t('sheet.cases.list')}</p>
                                        <p aria-hidden="true" className="text-stone-600">
                                            {pad(list.length)} {t('sheet.items')}
                                        </p>
                                    </div>
                                    <div aria-hidden="true" className="hidden grid-cols-12 gap-x-8 border-b border-ink-950/15 py-3 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase lg:grid">
                                        <span className="col-span-3">{t('sheet.services.col_drawing')}</span>
                                        <span className="col-span-4">{t('sheet.cases.col_project')}</span>
                                        <span className="col-span-4">{t('sheet.cases.col_data')}</span>
                                        <span className="col-span-1 text-right">{t('sheet.services.col_sheet')}</span>
                                    </div>
                                    {rows.map((c) => (
                                        <Reveal key={c.id} y={18}>
                                            <RegisterRow item={c} index={cases.indexOf(c)} />
                                        </Reveal>
                                    ))}
                                </div>
                            )}
                        </m.div>
                    </AnimatePresence>
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="cases_cta" />
        </>
    );
}

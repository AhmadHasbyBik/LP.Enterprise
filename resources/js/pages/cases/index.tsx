import { m } from 'framer-motion';
import { useMemo, useState } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { ControlPanel, StatRibbon } from '@/components/sections/arus';
import { CaseCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PageData } from '@/types';

export default function CasesIndex({ page, cases }: { page: PageData<{ intro_title: string; intro_text: string }>; cases: CaseCardType[] }) {
    const t = useT();
    const { reduced } = useMotion();
    const [filter, setFilter] = useState<string | null>(null);
    const services = useMemo(() => Array.from(new Set(cases.map((c) => c.service).filter(Boolean))) as string[], [cases]);
    const list = filter ? cases.filter((c) => c.service === filter) : cases;
    const board = cases.filter((c) => c.headline).slice(0, 4);
    const [first, ...rest] = list;

    return (
        <>
            <PageHero
                eyebrow={t('cases.count', { n: cases.length })}
                title={page.title}
                lead={page.subtitle}
                panel={
                    board.length > 0 ? (
                        <ControlPanel label={t('cases.board')} right={t('cases.count', { n: cases.length })}>
                            <StatRibbon
                                items={board.map((c, i) => ({
                                    label: c.client,
                                    accent: i === 0,
                                    value: (
                                        <>
                                            <Counter value={c.headline!.value} decimals={c.headline!.decimals} prefix={c.headline!.prefix} suffix={c.headline!.suffix} className={cn('text-[clamp(1.6rem,2.8vw,2.6rem)] leading-none', i === 0 && 'text-cargo-400')} />
                                            <span className="mt-2 block text-xs text-paper-100/55">{c.headline!.label}</span>
                                        </>
                                    ),
                                }))}
                            />
                        </ControlPanel>
                    ) : undefined
                }
            />

            <section data-section="cases_grid" className="pb-[var(--spacing-section)]">
                <div className="container-site">
                    <div className="mb-10 flex flex-col gap-5 md:mb-14 md:flex-row md:items-end md:justify-between">
                        <div className="max-w-[40rem]">
                            <h2 className="display text-display-md text-balance">{page.content.intro_title}</h2>
                            {page.content.intro_text && <p className="mt-4 text-[var(--site-muted)]">{page.content.intro_text}</p>}
                        </div>
                        <p aria-live="polite" className="num shrink-0 text-xs text-[var(--site-muted)]">
                            {t('cases.count', { n: list.length })}
                        </p>
                    </div>

                    <div role="group" aria-label={t('common.service')} className="rail -mx-[var(--spacing-gutter)] mb-10 flex gap-2 overflow-x-auto px-[var(--spacing-gutter)] pb-1">
                        {[null, ...services].map((s) => {
                            const on = filter === s;
                            const n = s ? cases.filter((c) => c.service === s).length : cases.length;

                            return (
                                <button
                                    key={s ?? 'all'}
                                    type="button"
                                    aria-pressed={on}
                                    onClick={() => setFilter(s)}
                                    className={cn(
                                        'flex h-11 shrink-0 items-center gap-2.5 rounded-full pr-2 pl-5 text-sm ring-1 transition-[background-color,color,box-shadow] duration-300',
                                        on ? 'bg-ink-950 text-paper-100 shadow-[0_14px_30px_-14px_rgb(84_41_196/0.7)] ring-ink-950' : 'bg-paper-50 ring-ink-950/[0.08] hover:ring-ink-950/30',
                                    )}
                                >
                                    {s ?? t('common.all')}
                                    <span className={cn('num grid h-7 min-w-7 place-items-center rounded-full px-1.5 text-[0.62rem]', on ? 'bg-cargo-400 text-ink-950' : 'bg-ink-950/[0.06]')}>{n}</span>
                                </button>
                            );
                        })}
                    </div>

                    {first && (
                        <m.div key={`${filter}-${first.id}`} initial={reduced ? false : { opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6 }} className="mb-5">
                            <CaseCard item={first} featured />
                        </m.div>
                    )}
                    <div className={cn('grid gap-5 md:grid-cols-2', rest.length % 3 === 0 || rest.length % 2 === 1 ? 'lg:grid-cols-3' : '')}>
                        {rest.map((c, i) => (
                            <Reveal key={`${filter}-${c.id}`} delay={(i % 3) * 0.08}>
                                <CaseCard item={c} sizes="(min-width:1024px) 30vw, (min-width:768px) 45vw, 92vw" />
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="cases_cta" />
        </>
    );
}

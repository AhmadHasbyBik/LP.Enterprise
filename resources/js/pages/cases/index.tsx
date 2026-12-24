import { useMemo, useState } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { CaseCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PageData } from '@/types';

export default function CasesIndex({ page, cases }: { page: PageData<{ intro_title: string; intro_text: string }>; cases: CaseCardType[] }) {
    const t = useT();
    const [filter, setFilter] = useState<string | null>(null);
    const services = useMemo(() => Array.from(new Set(cases.map((c) => c.service).filter(Boolean))) as string[], [cases]);
    const list = filter ? cases.filter((c) => c.service === filter) : cases;

    return (
        <>
            <PageHero eyebrow={t('cases.count', { n: cases.length })} title={page.title} lead={page.subtitle} art={7} />

            <section data-section="cases_grid" className="pb-[var(--spacing-section)]">
                <div className="container-site">
                    <div role="group" aria-label={t('common.service')} className="scrollbar-none -mx-[var(--spacing-gutter)] mb-12 flex gap-2 overflow-x-auto px-[var(--spacing-gutter)]">
                        {[null, ...services].map((s) => (
                            <button
                                key={s ?? 'all'}
                                type="button"
                                aria-pressed={filter === s}
                                onClick={() => setFilter(s)}
                                className={cn('h-10 shrink-0 rounded-full border px-5 text-sm transition-colors', filter === s ? 'border-ink-950 bg-ink-950 text-paper-100' : 'hairline hover:border-ink-950')}
                            >
                                {s ?? t('common.all')}
                            </button>
                        ))}
                    </div>
                    <div className="grid gap-x-8 gap-y-16 md:grid-cols-2">
                        {list.map((c, i) => (
                            <Reveal key={c.id} delay={(i % 2) * 0.1} className={i % 2 === 1 ? 'md:mt-24' : ''}>
                                <CaseCard item={c} index={i} sizes="(min-width:768px) 45vw, 92vw" />
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="cases_cta" />
        </>
    );
}

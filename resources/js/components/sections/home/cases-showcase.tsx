import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CaseCard } from '@/components/sections/cards';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import type { CaseCard as CaseCardType, SharedProps } from '@/types';

/** Studi kasus unggulan berukuran besar: gambar + hasil utama + ringkasan. */
function FeaturedCase({ item }: { item: CaseCardType }) {
    const t = useT();

    return (
        <Link href={item.url} data-cursor={t('common.view')} className="spotlight group grid overflow-hidden rounded-[var(--radius-2xl)] bg-paper-50 shadow-e2 ring-1 ring-ink-950/[0.06] transition-shadow duration-500 hover:shadow-e4 lg:grid-cols-12">
            <div className="relative lg:col-span-7">
                <Picture image={item.image} seed={item.id + 3} sizes="(min-width:1024px) 55vw, 92vw" className="aspect-[16/10] h-full lg:aspect-auto lg:min-h-[30rem]" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]" alt={item.title} />
                <span className="absolute top-5 left-5 rounded-full bg-paper-50/95 px-3 py-1.5 font-mono text-[0.68rem] tracking-[0.12em] text-ink-950 uppercase shadow-e2 backdrop-blur">{t('home.featured_case')}</span>
            </div>
            <div className="flex flex-col p-7 md:p-10 lg:col-span-5">
                <p className="eyebrow">
                    {item.industry}
                    {item.year ? ` · ${item.year}` : ''}
                </p>
                <h3 className="display mt-4 text-display-md">{item.title}</h3>
                <p className="mt-5 text-[var(--site-muted)]">{item.summary}</p>
                {item.headline && (
                    <div className="mt-8 rounded-[var(--radius-xl)] bg-steel-800 p-6 text-paper-50">
                        <Counter className="text-[clamp(2.25rem,4vw,3.25rem)] leading-none" value={item.headline.value} decimals={item.headline.decimals} prefix={item.headline.prefix} suffix={item.headline.suffix} />
                        <p className="mt-2 text-sm text-steel-100">{item.headline.label}</p>
                    </div>
                )}
                <div className="mt-auto flex items-center justify-between gap-4 pt-8">
                    <span className="text-sm font-medium">{item.client}</span>
                    <span className="grid h-12 w-12 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-signal-400 group-hover:text-ink-950">
                        <ArrowUpRight className="h-5 w-5 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                    </span>
                </div>
            </div>
        </Link>
    );
}

export function CasesShowcase({ eyebrow, title, text, cases }: { eyebrow: string; title: string; text: string; cases: CaseCardType[] }) {
    const { nav } = usePage<SharedProps>().props;
    const t = useT();
    const [first, ...rest] = cases;

    return (
        <section data-section="cases" className="section relative">
            <div className="container-site">
                <div className="mb-14 grid gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                        <SplitReveal text={title} className="display text-display-lg" />
                    </div>
                    <div className="lg:col-span-4 lg:col-start-9">
                        <p className="text-[var(--site-muted)]">{text}</p>
                        <ArrowLink href={nav.routes['cases.index']} className="mt-5">
                            {t('cases.all')}
                        </ArrowLink>
                    </div>
                </div>

                {first && (
                    <Reveal>
                        <FeaturedCase item={first} />
                    </Reveal>
                )}

                {rest.length > 0 && (
                    <Stagger className="mt-12 grid gap-x-6 gap-y-12 md:grid-cols-2 lg:grid-cols-4" gap={0.07}>
                        {rest.slice(0, 4).map((c, i) => (
                            <m.div key={c.id} variants={staggerItem}>
                                <CaseCard item={c} index={i + 1} sizes="(min-width:1024px) 22vw, (min-width:768px) 45vw, 92vw" />
                            </m.div>
                        ))}
                    </Stagger>
                )}
            </div>
        </section>
    );
}

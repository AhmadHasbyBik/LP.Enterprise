import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { Chapter } from '@/components/sections/home/chapter';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import type { CaseCard as CaseCardType, SharedProps } from '@/types';

const pad = (n: number) => String(n).padStart(2, '0');

/** Halaman sorotan: angka hasil raksasa di kiri, pelat gambar berketerangan di kanan. */
export function FeaturedSpread({ item, as: H = 'h3', label }: { item: CaseCardType; as?: 'h2' | 'h3'; label?: string }) {
    const t = useT();

    return (
        <article className="group relative grid gap-x-16 gap-y-10 lg:grid-cols-12">
            <div className="flex flex-col lg:col-span-6">
                <p className="eyebrow flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span className="text-[var(--site-accent-text)]">{label ?? t('home.featured_case')}</span>
                    <span aria-hidden="true">·</span>
                    <span>
                        {item.industry}
                        {item.year ? ` · ${item.year}` : ''}
                    </span>
                </p>
                {item.headline && (
                    <div className="mt-8 border-b hairline pb-8">
                        <Counter value={item.headline.value} decimals={item.headline.decimals} prefix={item.headline.prefix} suffix={item.headline.suffix} className="figure text-[clamp(4rem,2rem+8vw,10.5rem)] leading-[0.85] text-ink-950" />
                        <p className="mt-5 max-w-[34ch] text-body-lg text-[var(--site-muted)]">{item.headline.label}</p>
                    </div>
                )}
                <H className="mt-8 text-heading-lg font-semibold tracking-[-0.025em] text-balance">
                    <Link href={item.url} className="after:absolute after:inset-0 focus-visible:outline-none [&:focus-visible]:after:outline-2 [&:focus-visible]:after:outline-offset-4 [&:focus-visible]:after:outline-saka-600">
                        <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                    </Link>
                </H>
                <p className="mt-4 max-w-[56ch] text-[var(--site-muted)]">{item.summary}</p>
                <div className="mt-auto flex items-center justify-between gap-4 pt-10">
                    <span className="font-mono text-[0.72rem] tracking-[0.1em] text-stone-600 uppercase">
                        {t('common.client')} — <span className="text-ink-950">{item.client}</span>
                    </span>
                    <span aria-hidden="true" className="inline-flex shrink-0 items-center gap-3 text-sm font-medium">
                        <span className="hidden sm:inline">{t('home.read_case')}</span>
                        <span className="grid h-11 w-11 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-lime-400 group-hover:text-ink-950">
                            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
                        </span>
                    </span>
                </div>
            </div>
            <figure className="lg:col-span-6">
                <Picture
                    image={item.image}
                    seed={item.id + 3}
                    sizes="(min-width:1024px) 45vw, 92vw"
                    className="aspect-[4/3] rounded-[6px] shadow-e3 ring-1 ring-ink-950/[0.06] lg:aspect-square"
                    imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-saka-out)] group-hover:scale-[1.04]"
                    alt={item.title}
                />
                <figcaption className="mt-4 flex items-baseline justify-between gap-4 border-t hairline pt-3 font-mono text-[0.7rem] tracking-[0.1em] text-stone-600 uppercase">
                    <span>
                        {t('home.figure')} 01 — {item.client}
                    </span>
                    {item.service && <span className="hidden text-right sm:inline">{item.service}</span>}
                </figcaption>
            </figure>
        </article>
    );
}

/** Register perkara: baris tabel berisi klien, perkara, dan hasil (angka rata kanan, tabular). */
export function RegisterRow({ item, index }: { item: CaseCardType; index: number }) {
    return (
        <Link href={item.url} className="group relative grid grid-cols-[2.25rem_1fr_auto] items-baseline gap-x-4 gap-y-2 border-b hairline py-6 focus-visible:outline-offset-[-2px] md:grid-cols-[3.5rem_minmax(0,3fr)_minmax(0,5fr)_minmax(0,3fr)_2.75rem] md:gap-x-6 md:py-7">
            <span aria-hidden="true" className="absolute inset-y-0 -right-4 -left-4 -z-10 origin-left scale-x-0 rounded-[4px] bg-paper-50 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-x-100 md:-right-6 md:-left-6" />
            <span className="num col-start-1 row-start-1 text-[0.8rem] text-stone-600">{pad(index)}</span>
            <span className="col-start-2 row-start-1 min-w-0">
                <span className="block truncate font-medium">{item.client}</span>
                <span className="mt-1 block font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">{item.industry}</span>
            </span>
            <span className="col-start-2 row-start-2 text-[var(--site-muted)] md:col-start-3 md:row-start-1 md:text-ink-950">
                <span className="line-clamp-2 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-1.5">{item.title}</span>
            </span>
            <span className="col-start-3 row-span-2 row-start-1 text-right md:col-start-4 md:row-span-1">
                {item.headline && (
                    <>
                        <Counter value={item.headline.value} decimals={item.headline.decimals} prefix={item.headline.prefix} suffix={item.headline.suffix} className="figure text-[clamp(1.6rem,1.2rem+1.2vw,2.4rem)] leading-none text-ink-950" />
                        <span className="mt-1.5 hidden text-[0.78rem] leading-snug text-stone-600 md:block">{item.headline.label}</span>
                    </>
                )}
            </span>
            <span aria-hidden="true" className="hidden h-11 w-11 place-items-center justify-self-end rounded-full md:col-start-5 md:row-start-1 border hairline transition-colors duration-500 group-hover:border-transparent group-hover:bg-ink-950 group-hover:text-paper-100 md:grid">
                <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
            </span>
        </Link>
    );
}

export function CasesShowcase({ chapter, eyebrow, title, text, cases }: { chapter?: number; eyebrow: string; title: string; text: string; cases: CaseCardType[] }) {
    const { nav } = usePage<SharedProps>().props;
    const t = useT();
    const [first, ...rest] = cases;

    return (
        <section data-section="cases" className="section relative">
            <div className="container-site">
                <Chapter number={chapter} label={eyebrow} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] mb-[clamp(3rem,6vw,5.5rem)] grid gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <SplitReveal text={title} className="serif-display text-[clamp(2.4rem,1.4rem+3.6vw,5.25rem)] leading-[1] tracking-[-0.04em]" />
                    </div>
                    <Reveal delay={0.1} className="lg:col-span-4 lg:col-start-9">
                        <p className="text-[var(--site-muted)]">{text}</p>
                        <ArrowLink href={nav.routes['cases.index']} className="mt-5">
                            {t('cases.all')}
                        </ArrowLink>
                    </Reveal>
                </div>

                {first && (
                    <Reveal>
                        <FeaturedSpread item={first} />
                    </Reveal>
                )}

                {rest.length > 0 && (
                    <div className="mt-[var(--spacing-section-sm)]">
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h3 className="eyebrow text-ink-950">{t('home.register')}</h3>
                            <p className="eyebrow hidden md:block">{t('cases.results')}</p>
                        </div>
                        <Stagger as="ol" className="isolate border-t-[1.5px] border-ink-950" gap={0.07}>
                            {rest.slice(0, 4).map((c, i) => (
                                <m.li key={c.id} variants={staggerItem}>
                                    <RegisterRow item={c} index={i + 2} />
                                </m.li>
                            ))}
                        </Stagger>
                        <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                    </div>
                )}
            </div>
        </section>
    );
}

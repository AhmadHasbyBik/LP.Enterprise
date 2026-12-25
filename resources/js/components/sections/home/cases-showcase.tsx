import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import type { ReactNode } from 'react';
import { Counter } from '@/components/motion/counter';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { sheetCode } from '@/lib/drawing';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, SharedProps } from '@/types';
import { CornerTicks, SheetLabel } from './sheet-label';

function Cell({ label, children, className }: { label: string; children: ReactNode; className?: string }) {
    return (
        <div className={cn('min-w-0 px-4 py-3.5 md:px-5 md:py-4', className)}>
            <dt className="font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase">{label}</dt>
            <dd className="mt-1.5 text-[0.9375rem] font-medium md:truncate">{children}</dd>
        </div>
    );
}

/** Panel proyek unggulan: gambar besar bertanda sudut, ringkasan, dan strip spesifikasi berisi angka utama. */
export function FeaturedCase({ item, sheet = 'SK—01', heading: Heading = 'h3' }: { item: CaseCardType; sheet?: string; heading?: 'h2' | 'h3' }) {
    const t = useT();

    return (
        <Link href={item.url} data-cursor={t('common.view')} className="group block bg-paper-50 ring-1 ring-ink-950/15 transition-shadow duration-500 hover:shadow-e4">
            <div className="grid lg:grid-cols-12">
                <div className="relative overflow-hidden lg:col-span-7">
                    <Picture
                        image={item.image}
                        seed={item.id + 3}
                        sizes="(min-width:1024px) 55vw, 92vw"
                        className="aspect-[16/10] lg:aspect-auto lg:h-full lg:min-h-[32rem]"
                        imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]"
                        alt={item.title}
                    />
                    <CornerTicks className="m-5 text-paper-50" size="h-5 w-5" />
                    <span className="absolute top-5 left-5 ml-8 bg-signal-400 px-2.5 py-1.5 font-mono text-[0.64rem] tracking-[0.14em] text-ink-950 uppercase">{t('home.featured_case')}</span>
                </div>
                <div className="flex flex-col border-t border-ink-950/15 p-7 md:p-10 lg:col-span-5 lg:border-t-0 lg:border-l">
                    <p className="font-mono text-[0.66rem] tracking-[0.16em] text-signal-600 uppercase">
                        {sheetCode(sheet)}
                        {item.year ? ` · ${item.year}` : ''}
                    </p>
                    <Heading className="display mt-4 text-[clamp(1.875rem,1.2rem+1.7vw,3rem)] leading-[1.02] tracking-[-0.02em]">{item.title}</Heading>
                    <p className="mt-5 text-[var(--site-muted)]">{item.summary}</p>
                    <span className="mt-auto flex items-center gap-3 pt-8 font-medium">
                        {t('common.read_more')}
                        <span className="grid h-11 w-11 place-items-center bg-ink-950 text-paper-50 transition-colors duration-500 group-hover:bg-signal-500 group-hover:text-ink-950">
                            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                        </span>
                    </span>
                </div>
            </div>
            <dl className="grid grid-cols-2 border-t border-ink-950 md:grid-cols-12 [&>*]:border-ink-950/15">
                <Cell label={t('common.client')} className="col-span-2 border-b md:col-span-3 md:border-r md:border-b-0">
                    {item.client}
                </Cell>
                <Cell label={t('common.industry')} className="border-r border-b md:col-span-2 md:border-b-0">
                    {item.industry}
                </Cell>
                <Cell label={t('common.year')} className="border-b md:col-span-2 md:border-r md:border-b-0">
                    {item.year ?? '—'}
                </Cell>
                <Cell label={t('common.service')} className={cn('col-span-2 md:col-span-2', item.headline && 'border-b md:border-r md:border-b-0')}>
                    {item.service ?? '—'}
                </Cell>
                {item.headline && (
                    <div className="col-span-2 flex items-end justify-between gap-4 bg-ink-950 px-5 py-4 text-paper-50 md:col-span-3">
                        <dt className="max-w-[18ch] text-[0.8rem] leading-snug text-paper-100/70">{item.headline.label}</dt>
                        <dd>
                            <Counter
                                className="font-display text-[clamp(2.25rem,1.5rem+1.8vw,3.25rem)] leading-none font-semibold text-signal-400 [font-stretch:72%]"
                                value={item.headline.value}
                                decimals={item.headline.decimals}
                                prefix={item.headline.prefix}
                                suffix={item.headline.suffix}
                            />
                        </dd>
                    </div>
                )}
            </dl>
        </Link>
    );
}

/** Panel proyek ringkas: gambar, kode, judul, dan strip angka utama. */
export function ProjectPanel({ item, index, sizes = '(min-width:1024px) 44vw, (min-width:768px) 46vw, 92vw' }: { item: CaseCardType; index: number; sizes?: string }) {
    return (
        <Link href={item.url} className="group flex h-full flex-col bg-paper-50 ring-1 ring-ink-950/15 transition-shadow duration-500 hover:shadow-e3">
            <div className="relative overflow-hidden">
                <Picture
                    image={item.image}
                    seed={item.id + 3}
                    sizes={sizes}
                    className="aspect-[16/9]"
                    imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]"
                    alt={item.title}
                />
                <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-full" />
            </div>
            <div className="flex items-center gap-3 border-y border-ink-950/15 px-5 py-2.5 font-mono text-[0.62rem] tracking-[0.14em] text-stone-600 uppercase">
                <span className="shrink-0 text-signal-600">{sheetCode(`SK—${String(index + 1).padStart(2, '0')}`)}</span>
                <span aria-hidden="true" className="h-3 w-px bg-ink-950/20" />
                <span className="truncate">{item.industry}</span>
                {item.year && <span className="ml-auto">{item.year}</span>}
            </div>
            <div className="flex flex-1 flex-col p-5 md:p-6">
                <h3 className="font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '80%' }}>
                    {item.title}
                </h3>
                <p className="mt-1.5 text-sm text-[var(--site-muted)]">{item.client}</p>
                <div className="mt-auto flex items-end justify-between gap-4 pt-6">
                    {item.headline ? (
                        <p>
                            <Counter
                                className="block font-display text-[2.25rem] leading-none font-semibold [font-stretch:72%]"
                                value={item.headline.value}
                                decimals={item.headline.decimals}
                                prefix={item.headline.prefix}
                                suffix={item.headline.suffix}
                            />
                            <span className="mt-1.5 block max-w-[26ch] text-xs leading-snug text-[var(--site-muted)]">{item.headline.label}</span>
                        </p>
                    ) : (
                        <span />
                    )}
                    <span className="grid h-10 w-10 shrink-0 place-items-center bg-ink-950 text-paper-50 transition-colors duration-500 group-hover:bg-signal-500 group-hover:text-ink-950">
                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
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
                <SheetLabel index={5} label={eyebrow} />
                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] mb-12 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <SplitReveal text={title} className="display text-display-lg" />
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
                        <FeaturedCase item={first} />
                    </Reveal>
                )}

                {rest.length > 0 && (
                    <Stagger className="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4" gap={0.07}>
                        {rest.slice(0, 4).map((c, i) => (
                            <m.div key={c.id} variants={staggerItem}>
                                <ProjectPanel item={c} index={i + 1} />
                            </m.div>
                        ))}
                    </Stagger>
                )}
            </div>
        </section>
    );
}

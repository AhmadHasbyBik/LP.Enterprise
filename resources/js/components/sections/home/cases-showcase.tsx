import { Link, usePage } from '@inertiajs/react';
import { m, useScroll } from 'framer-motion';
import { ArrowLeft, ArrowRight, ArrowUpRight, TrendingUp } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, SharedProps } from '@/types';

/* Jarak tepi rel = tepi kontainer situs, sehingga kartu pertama sejajar judul tetapi rel bisa memanjang sampai tepi layar. */
const EDGE = 'max(var(--spacing-gutter), calc((100vw - var(--container-site)) / 2 + var(--spacing-gutter)))';

/** Panel hasil utama: angka besar di atas kaca, dengan label "sebelum → sesudah" dari admin. */
function Result({ item, large }: { item: CaseCardType; large?: boolean }) {
    const t = useT();

    if (!item.headline) {
        return null;
    }

    return (
        <div className={cn('rounded-[var(--radius-xl)] bg-ink-950/55 text-paper-50 ring-1 ring-paper-100/15 backdrop-blur-xl', large ? 'px-4 py-3.5 lg:p-7' : 'px-4 py-3.5')}>
            <p className="flex items-center gap-2 font-mono text-[0.6rem] tracking-[0.14em] text-paper-100/60 uppercase">
                <TrendingUp className="h-3.5 w-3.5 text-cargo-400" aria-hidden="true" />
                {t('home.before_after')}
            </p>
            <Counter
                className={cn('mt-2 block leading-none text-cargo-400', large ? 'text-[1.9rem] lg:text-[clamp(2.75rem,5vw,4.25rem)]' : 'text-[1.9rem]')}
                value={item.headline.value}
                decimals={item.headline.decimals}
                prefix={item.headline.prefix}
                suffix={item.headline.suffix}
            />
            <p className={cn('mt-2 text-paper-100/80', large ? 'text-xs lg:text-sm' : 'text-xs')}>{item.headline.label}</p>
        </div>
    );
}

function CaseSlide({ item, featured }: { item: CaseCardType; featured: boolean }) {
    const t = useT();

    return (
        <Link
            href={item.url}
            data-cursor={t('common.view')}
            className={cn(
                'spotlight group relative flex h-full flex-col overflow-hidden rounded-[var(--radius-2xl)] bg-paper-50 shadow-e2 ring-1 ring-ink-950/[0.06] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1.5 hover:shadow-e4',
                featured && 'lg:flex-row',
            )}
        >
            <div className={cn('relative overflow-hidden', featured ? 'lg:w-[56%]' : '')}>
                <Picture
                    image={item.image}
                    seed={item.id + 3}
                    sizes={featured ? '(min-width:1024px) 34rem, 85vw' : '(min-width:1024px) 24rem, 85vw'}
                    className={cn('aspect-[4/3]', featured && 'lg:aspect-auto lg:h-full')}
                    imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]"
                    alt={item.title}
                />
                <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/70 via-ink-950/5 to-transparent" />
                {featured && <span className="absolute top-4 left-4 rounded-full bg-paper-50/90 px-3 py-1.5 font-mono text-[0.62rem] tracking-[0.12em] text-ink-950 uppercase shadow-e2 backdrop-blur">{t('home.featured_case')}</span>}
                <div className={cn('absolute right-4 bottom-4 left-4', featured && 'lg:right-6 lg:bottom-6 lg:left-6')}>
                    <Result item={item} large={featured} />
                </div>
            </div>
            <div className={cn('flex flex-1 flex-col p-6 md:p-7', featured && 'lg:p-9')}>
                <p className="eyebrow text-[0.68rem]">
                    {item.industry}
                    {item.year ? ` · ${item.year}` : ''}
                </p>
                <h3 className={cn('mt-4 font-display font-semibold tracking-tight text-balance', featured ? 'text-[clamp(1.75rem,1.1rem+1.6vw,2.6rem)] leading-[1.04]' : 'line-clamp-4 text-heading-md')} style={{ fontStretch: '92%' }}>
                    {item.title}
                </h3>
                {featured && <p className="mt-5 line-clamp-4 text-[var(--site-muted)]">{item.summary}</p>}
                <div className="mt-auto flex items-center justify-between gap-4 pt-7">
                    <span className="text-sm font-medium">{item.client}</span>
                    <span className="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-cargo-400 group-hover:text-ink-950">
                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                    </span>
                </div>
            </div>
        </Link>
    );
}

/**
 * Studi kasus dalam rel geser horizontal (snap): kartu unggulan lebar di depan, kartu lain
 * di belakangnya. Digeser dengan jari/trackpad atau tombol; gulir vertikal halaman tidak dibajak.
 */
export function CasesShowcase({ eyebrow, title, text, cases }: { eyebrow: string; title: string; text: string; cases: CaseCardType[] }) {
    const { nav } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const t = useT();
    const rail = useRef<HTMLUListElement>(null);
    const { scrollXProgress } = useScroll({ container: rail });
    const [edges, setEdges] = useState({ start: true, end: false });

    useEffect(() => {
        const el = rail.current;

        if (!el) {
            return;
        }

        const update = () =>
            setEdges({
                start: el.scrollLeft < 8,
                end: el.scrollLeft + el.clientWidth >= el.scrollWidth - 8,
            });
        update();
        el.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);

        return () => {
            el.removeEventListener('scroll', update);
            window.removeEventListener('resize', update);
        };
    }, []);

    const go = (dir: number) => {
        const el = rail.current;
        const card = el?.querySelector<HTMLElement>('li:nth-child(2)');

        if (!el) {
            return;
        }

        el.scrollBy({
            left: dir * ((card?.offsetWidth ?? 360) + 20),
            behavior: reduced ? 'auto' : 'smooth',
        });
    };

    return (
        <section data-section="cases" className="section relative overflow-hidden bg-gradient-to-b from-paper-100 via-paper-200/70 to-paper-100">
            <div className="container-site">
                <div className="mb-12 grid gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                        <SplitReveal text={title} className="display text-display-lg" />
                    </div>
                    <div className="lg:col-span-5 lg:pl-8">
                        <p className="text-[var(--site-muted)]">{text}</p>
                        <div className="mt-6 flex flex-wrap items-center justify-between gap-4">
                            <ArrowLink href={nav.routes['cases.index']}>{t('cases.all')}</ArrowLink>
                            {cases.length > 1 && (
                                <div className="flex items-center gap-2">
                                    <button
                                        type="button"
                                        onClick={() => go(-1)}
                                        disabled={edges.start}
                                        aria-label={t('common.prev')}
                                        className="grid h-12 w-12 place-items-center rounded-full bg-paper-50 shadow-e1 ring-1 ring-ink-950/[0.08] transition-colors duration-300 hover:bg-ink-950 hover:text-paper-100 disabled:pointer-events-none disabled:opacity-40"
                                    >
                                        <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => go(1)}
                                        disabled={edges.end}
                                        aria-label={t('common.next')}
                                        className="grid h-12 w-12 place-items-center rounded-full bg-ink-950 text-paper-100 shadow-e2 transition-colors duration-300 hover:bg-cargo-400 hover:text-ink-950 disabled:pointer-events-none disabled:opacity-40"
                                    >
                                        <ArrowRight className="h-4 w-4" aria-hidden="true" />
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>

            <m.ul
                ref={rail}
                initial={reduced ? false : 'hidden'}
                whileInView="show"
                viewport={{ once: true, amount: 0.15 }}
                variants={{
                    hidden: {},
                    show: { transition: { staggerChildren: 0.07 } },
                }}
                className="rail flex snap-x snap-mandatory items-stretch gap-5 overflow-x-auto pt-2 pb-10"
                style={{ paddingInline: EDGE, scrollPaddingInline: EDGE }}
            >
                {cases.map((c, i) => (
                    <m.li key={c.id} variants={reduced ? undefined : staggerItem} className={cn('shrink-0 snap-start', i === 0 ? 'w-[min(85vw,24rem)] lg:w-[min(80vw,58rem)]' : 'w-[min(85vw,24rem)]')}>
                        <CaseSlide item={c} featured={i === 0} />
                    </m.li>
                ))}
            </m.ul>

            {cases.length > 1 && (
                <div className="container-site" aria-hidden="true">
                    <div className="h-1 w-full max-w-xs overflow-hidden rounded-full bg-ink-950/[0.08]">
                        <m.div className="h-full origin-left rounded-full bg-gradient-to-r from-violet-500 to-cargo-400" style={{ scaleX: scrollXProgress }} />
                    </div>
                </div>
            )}
        </section>
    );
}

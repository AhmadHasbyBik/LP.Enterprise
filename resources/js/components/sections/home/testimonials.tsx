import { m } from 'framer-motion';
import { ArrowLeft, ArrowRight } from 'lucide-react';
import { useEffect, useId, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Testimonial } from '@/types';
import { CornerTicks, SheetLabel } from './sheet-label';

const INTERVAL = 7000;

const initials = (name: string) =>
    name
        .split(' ')
        .slice(0, 2)
        .map((p) => p[0])
        .join('');

/**
 * Testimoni bergaya tabel revisi gambar kerja: kutipan besar dalam bingkai bertanda sudut,
 * dan deretan tab (satu per klien) di bawahnya dengan garis progres auto-advance.
 * Semua kutipan ditumpuk di sel grid yang sama, sehingga tinggi bingkai tidak melompat.
 */
export function Testimonials({ eyebrow, title, items }: { eyebrow: string; title: string; items: Testimonial[] }) {
    const [index, setIndex] = useState(0);
    const [paused, setPaused] = useState(false);
    const { reduced } = useMotion();
    const t = useT();
    const uid = useId();
    const auto = !paused && !reduced && items.length > 1;

    useEffect(() => {
        if (!auto) {
            return;
        }

        const id = window.setTimeout(() => setIndex((i) => (i + 1) % items.length), INTERVAL);

        return () => window.clearTimeout(id);
    }, [auto, index, items.length]);

    if (items.length === 0) {
        return null;
    }

    const go = (d: number) => setIndex((i) => (i + d + items.length) % items.length);
    const btn = 'grid h-12 w-12 place-items-center border border-paper-100/25 transition-colors duration-300 hover:border-signal-400 hover:bg-signal-400 hover:text-ink-950';

    return (
        <section data-tone="dark" data-section="testimonials" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem] [mask-image:radial-gradient(ellipse_at_70%_40%,#000,transparent_75%)]" />
            </div>
            <div className="container-site section relative z-[2]" onPointerEnter={() => setPaused(true)} onPointerLeave={() => setPaused(false)} onFocus={() => setPaused(true)} onBlur={() => setPaused(false)}>
                <SheetLabel index={6} label={eyebrow} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-x-10">
                    <div className="flex flex-col lg:col-span-4">
                        <h2 className="display text-display-md text-balance">{title}</h2>
                        <div className="mt-8 flex items-center gap-2 lg:mt-auto">
                            <button type="button" onClick={() => go(-1)} className={btn} aria-label={t('common.prev')}>
                                <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                            </button>
                            <button type="button" onClick={() => go(1)} className={btn} aria-label={t('common.next')}>
                                <ArrowRight className="h-4 w-4" aria-hidden="true" />
                            </button>
                            <span className="num ml-3 text-sm text-paper-100/60">
                                {String(index + 1).padStart(2, '0')} / {String(items.length).padStart(2, '0')}
                            </span>
                        </div>
                    </div>

                    <Reveal className="lg:col-span-8">
                        <div className="relative border border-paper-100/15 bg-ink-900/60 p-7 md:p-12 lg:p-14">
                            <CornerTicks className="-m-px text-signal-400" size="h-4 w-4" />
                            <span aria-hidden="true" className="display absolute top-6 right-7 text-[5.5rem] leading-[0.7] text-signal-400 md:top-10 md:right-12">
                                ”
                            </span>
                            <div className="grid" aria-live={auto ? 'off' : 'polite'}>
                                {items.map((item, i) => {
                                    const on = i === index;

                                    return (
                                        <m.figure
                                            key={item.id}
                                            id={`${uid}-panel-${i}`}
                                            role={items.length > 1 ? 'tabpanel' : undefined}
                                            aria-labelledby={items.length > 1 ? `${uid}-tab-${i}` : undefined}
                                            aria-hidden={!on}
                                            className={cn('[grid-area:1/1]', !on && 'pointer-events-none')}
                                            initial={false}
                                            animate={{
                                                opacity: on ? 1 : 0,
                                                y: on ? 0 : 12,
                                            }}
                                            transition={{
                                                duration: reduced ? 0 : 0.7,
                                                ease: ease.out,
                                            }}
                                        >
                                            <p aria-hidden="true" className="font-mono text-[0.64rem] tracking-[0.16em] text-paper-100/50 uppercase">
                                                {t('home.quote')} {String(i + 1).padStart(2, '0')}
                                            </p>
                                            <blockquote className="display mt-6 pr-10 text-[clamp(1.5rem,1.05rem+1.7vw,2.6rem)] leading-[1.14] text-balance" style={{ fontWeight: 520 }}>
                                                {item.quote}
                                            </blockquote>
                                            <figcaption className="mt-10 flex items-center gap-4 border-t border-paper-100/15 pt-6">
                                                {item.photo ? (
                                                    <img src={item.photo.src} alt="" className="h-12 w-12 shrink-0 object-cover grayscale" loading="lazy" />
                                                ) : (
                                                    <span aria-hidden="true" className="grid h-12 w-12 shrink-0 place-items-center bg-signal-400 font-mono text-sm font-medium text-ink-950">
                                                        {initials(item.name)}
                                                    </span>
                                                )}
                                                <span>
                                                    <span className="block font-medium">{item.name}</span>
                                                    <span className="block text-sm text-paper-100/60">
                                                        {item.role}
                                                        {item.company && !item.role.includes(item.company) ? `, ${item.company}` : ''}
                                                    </span>
                                                </span>
                                            </figcaption>
                                        </m.figure>
                                    );
                                })}
                            </div>
                        </div>
                    </Reveal>
                </div>

                {/* Tabel revisi: satu tab per klien, garis atas = progres auto-advance */}
                {items.length > 1 && (
                    <div
                        role="tablist"
                        aria-label={eyebrow}
                        className="-mx-[var(--spacing-gutter)] mt-10 flex snap-x snap-mandatory overflow-x-auto px-[var(--spacing-gutter)] [scrollbar-width:none] lg:mx-0 lg:grid lg:grid-cols-[repeat(var(--n),minmax(0,1fr))] lg:overflow-visible lg:px-0"
                        style={{ ['--n' as string]: items.length }}
                    >
                        {items.map((item, i) => {
                            const on = i === index;

                            return (
                                <button
                                    key={item.id}
                                    id={`${uid}-tab-${i}`}
                                    type="button"
                                    role="tab"
                                    aria-selected={on}
                                    aria-controls={`${uid}-panel-${i}`}
                                    tabIndex={on ? 0 : -1}
                                    onClick={() => setIndex(i)}
                                    onKeyDown={(e) => {
                                        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                                            e.preventDefault();
                                            const n = (i + (e.key === 'ArrowRight' ? 1 : -1) + items.length) % items.length;
                                            setIndex(n);
                                            document.getElementById(`${uid}-tab-${n}`)?.focus();
                                        }
                                    }}
                                    className={cn(
                                        'relative min-w-[13.5rem] shrink-0 snap-start border-t border-r border-b border-paper-100/15 px-4 pt-5 pb-4 text-left transition-colors duration-300 first:border-l lg:min-w-0',
                                        on ? 'bg-paper-100/[0.06] text-paper-50' : 'text-paper-100/55 hover:bg-paper-100/[0.03] hover:text-paper-100/85',
                                    )}
                                >
                                    <span aria-hidden="true" className="absolute inset-x-0 -top-px h-[3px] overflow-hidden bg-transparent">
                                        <span
                                            key={on ? `on-${index}-${auto}` : 'off'}
                                            className={cn('block h-full origin-left bg-signal-400', on ? (auto ? 'animate-[testimonial-progress_linear_forwards]' : 'scale-x-100') : 'scale-x-0')}
                                            style={
                                                on && auto
                                                    ? {
                                                          animationDuration: `${INTERVAL}ms`,
                                                      }
                                                    : undefined
                                            }
                                        />
                                    </span>
                                    <span className="num block text-[0.68rem] text-signal-300">{String(i + 1).padStart(2, '0')}</span>
                                    <span className="mt-2 block truncate text-sm font-medium">{item.name}</span>
                                    <span className="block truncate text-xs opacity-75">{item.company ?? item.role}</span>
                                </button>
                            );
                        })}
                    </div>
                )}
            </div>
        </section>
    );
}

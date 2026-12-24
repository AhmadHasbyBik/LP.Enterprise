import { m } from 'framer-motion';
import { ArrowLeft, ArrowRight } from 'lucide-react';
import { useEffect, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Testimonial } from '@/types';

const INTERVAL = 7000;

function Controls({ index, total, go, prev, next }: { index: number; total: number; go: (d: number) => void; prev: string; next: string }) {
    return (
        <div className="flex items-center gap-3">
            <button type="button" onClick={() => go(-1)} className="grid h-12 w-12 place-items-center rounded-full bg-paper-100/10 transition-colors hover:bg-paper-50 hover:text-ink-950" aria-label={prev}>
                <ArrowLeft className="h-4 w-4" aria-hidden="true" />
            </button>
            <button type="button" onClick={() => go(1)} className="grid h-12 w-12 place-items-center rounded-full bg-paper-100/10 transition-colors hover:bg-paper-50 hover:text-ink-950" aria-label={next}>
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </button>
            <span className="num ml-2 text-sm text-ocean-100">
                {String(index + 1).padStart(2, '0')} / {String(total).padStart(2, '0')}
            </span>
        </div>
    );
}

/**
 * Testimoni dalam kartu samudra. Semua kutipan ditumpuk di sel grid yang sama, sehingga tinggi kartu
 * = kutipan terpanjang dan tidak pernah melompat saat berganti (auto-advance, berhenti saat hover/fokus).
 */
export function Testimonials({ eyebrow, title, items }: { eyebrow: string; title: string; items: Testimonial[] }) {
    const [index, setIndex] = useState(0);
    const [paused, setPaused] = useState(false);
    const { reduced } = useMotion();
    const t = useT();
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

    return (
        <section data-section="testimonials" className="pt-[var(--spacing-section)] pb-[var(--spacing-section-sm)]">
            <div className="container-site">
                <Reveal>
                    <div
                        data-tone="ocean"
                        className="grain relative overflow-hidden rounded-[var(--radius-2xl)] bg-ocean-700 text-paper-50 md:rounded-[2.5rem]"
                        onPointerEnter={() => setPaused(true)}
                        onPointerLeave={() => setPaused(false)}
                        onFocus={() => setPaused(true)}
                        onBlur={() => setPaused(false)}
                    >
                        <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                            <div className="aurora absolute -top-1/2 -right-1/4 h-[120%] w-[70%] rounded-full bg-ocean-500/40 blur-[100px]" />
                            <span className="display absolute -top-[0.18em] right-[4%] text-[clamp(12rem,24vw,22rem)] leading-none text-cargo-400/90">”</span>
                        </div>
                        <div className="relative z-[2] grid gap-12 p-7 md:p-12 lg:grid-cols-12 lg:p-16">
                            <div className="flex flex-col lg:col-span-4">
                                <p className="eyebrow eyebrow-dot mb-5">{eyebrow}</p>
                                <h2 className="font-display text-heading-lg font-semibold tracking-tight text-balance" style={{ fontStretch: '92%' }}>
                                    {title}
                                </h2>
                                <div className="mt-auto hidden pt-10 lg:block">
                                    <Controls index={index} total={items.length} go={go} prev={t('common.prev')} next={t('common.next')} />
                                </div>
                            </div>
                            <div className="grid lg:col-span-8" aria-live="polite">
                                {items.map((item, i) => {
                                    const on = i === index;

                                    return (
                                        <m.figure
                                            key={item.id}
                                            aria-hidden={!on}
                                            className={cn('[grid-area:1/1]', !on && 'pointer-events-none')}
                                            initial={false}
                                            animate={{ opacity: on ? 1 : 0, y: on ? 0 : 14 }}
                                            transition={{ duration: reduced ? 0 : 0.7, ease: ease.out }}
                                        >
                                            <blockquote className="display text-[clamp(1.6rem,1.1rem+1.9vw,2.9rem)] leading-[1.12] text-balance" style={{ fontWeight: 520 }}>
                                                {item.quote}
                                            </blockquote>
                                            <figcaption className="mt-10 flex items-center gap-4">
                                                <span className="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-cargo-400 font-mono text-sm font-medium text-ink-950">
                                                    {item.name
                                                        .split(' ')
                                                        .slice(0, 2)
                                                        .map((p) => p[0])
                                                        .join('')}
                                                </span>
                                                <span>
                                                    <span className="block font-medium">{item.name}</span>
                                                    <span className="block text-sm text-ocean-100">
                                                        {item.role}
                                                        {item.company ? `, ${item.company}` : ''}
                                                    </span>
                                                </span>
                                            </figcaption>
                                        </m.figure>
                                    );
                                })}
                            </div>
                            <div className="lg:hidden">
                                <Controls index={index} total={items.length} go={go} prev={t('common.prev')} next={t('common.next')} />
                            </div>
                        </div>
                        {/* Progres auto-advance */}
                        <div className="relative z-[2] flex gap-1.5 px-7 pb-7 md:px-12 md:pb-10 lg:px-16" aria-hidden="true">
                            {items.map((item, i) => (
                                <button key={item.id} type="button" tabIndex={-1} onClick={() => setIndex(i)} className="h-1 flex-1 overflow-hidden rounded-full bg-paper-100/15">
                                    <span
                                        key={i === index ? `on-${index}` : 'off'}
                                        className={cn('block h-full origin-left rounded-full bg-paper-50', i < index ? 'scale-x-100' : i === index ? (auto ? 'animate-[testimonial-progress_linear_forwards]' : 'scale-x-100 opacity-60') : 'scale-x-0')}
                                        style={i === index && auto ? { animationDuration: `${INTERVAL}ms` } : undefined}
                                    />
                                </button>
                            ))}
                        </div>
                    </div>
                </Reveal>
            </div>
        </section>
    );
}

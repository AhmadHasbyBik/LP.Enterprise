import { m } from 'framer-motion';
import { ArrowLeft, ArrowRight, Quote } from 'lucide-react';
import { useEffect, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Testimonial } from '@/types';

const INTERVAL = 7000;

const initials = (name: string) =>
    name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((p) => p[0])
        .join('');

function Avatar({ item, className }: { item: Testimonial; className?: string }) {
    return item.photo ? (
        <Picture image={item.photo} sizes="64px" className={cn('overflow-hidden rounded-full', className)} alt="" />
    ) : (
        <span aria-hidden="true" className={cn('grid place-items-center rounded-full bg-gradient-to-br from-cargo-300 to-cargo-500 font-mono text-sm font-medium text-ink-950', className)}>
            {initials(item.name)}
        </span>
    );
}

/** Posisi kartu dalam tumpukan: 0 = depan, 1–2 mengintip di belakang, sisanya tersembunyi. */
function deckStyle(offset: number) {
    if (offset === 0) {
        return { y: 0, scale: 1, opacity: 1, zIndex: 30 };
    }

    if (offset <= 2) {
        return {
            y: `${-offset * 1.35}rem`,
            scale: 1 - offset * 0.05,
            opacity: 1,
            zIndex: 30 - offset * 10,
        };
    }

    return { y: '-3rem', scale: 0.85, opacity: 0, zIndex: 0 };
}

/**
 * Testimoni sebagai tumpukan kartu kaca: kartu depan berisi kutipan, dua kartu berikutnya
 * mengintip di belakang. Pilih lewat tombol, avatar, atau biarkan berganti sendiri
 * (berhenti saat hover/fokus dan saat gerak dikurangi).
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
        <section
            data-section="testimonials"
            className="relative overflow-hidden pt-[var(--spacing-section-sm)] pb-[var(--spacing-section)]"
            onPointerEnter={() => setPaused(true)}
            onPointerLeave={() => setPaused(false)}
            onFocus={() => setPaused(true)}
            onBlur={() => setPaused(false)}
        >
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute top-1/4 right-[-10%] h-[70%] w-[55%] rounded-full bg-violet-500/[0.1] blur-[120px]" />
                <div className="absolute bottom-0 left-[-10%] h-[50%] w-[40%] rounded-full bg-cargo-400/[0.08] blur-[120px]" />
            </div>

            <div className="container-site relative grid gap-14 lg:grid-cols-12 lg:items-center lg:gap-10">
                <div className="lg:col-span-5">
                    <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                    <SplitReveal text={title} className="display text-display-lg max-w-[16ch]" />

                    {/* Pemilih klien: avatar sebagai tombol */}
                    {items.length > 1 && (
                        <div className="mt-10 flex flex-wrap items-center gap-6">
                            <ul className="flex items-center -space-x-2">
                                {items.map((item, i) => (
                                    <li key={item.id}>
                                        <button
                                            type="button"
                                            onClick={() => setIndex(i)}
                                            aria-label={`${item.name}${item.company ? `, ${item.company}` : ''}`}
                                            aria-current={i === index ? 'true' : undefined}
                                            className={cn(
                                                'relative block rounded-full ring-[3px] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:z-10 hover:-translate-y-1',
                                                i === index ? 'z-10 -translate-y-1 ring-violet-600 shadow-e3' : 'ring-paper-100',
                                            )}
                                        >
                                            <Avatar item={item} className="h-12 w-12" />
                                        </button>
                                    </li>
                                ))}
                            </ul>
                            <div className="flex items-center gap-2">
                                <button
                                    type="button"
                                    onClick={() => go(-1)}
                                    className="grid h-12 w-12 place-items-center rounded-full bg-paper-50 shadow-e1 ring-1 ring-ink-950/[0.08] transition-colors duration-300 hover:bg-ink-950 hover:text-paper-100"
                                    aria-label={t('common.prev')}
                                >
                                    <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                </button>
                                <button
                                    type="button"
                                    onClick={() => go(1)}
                                    className="grid h-12 w-12 place-items-center rounded-full bg-ink-950 text-paper-100 shadow-e2 transition-colors duration-300 hover:bg-cargo-400 hover:text-ink-950"
                                    aria-label={t('common.next')}
                                >
                                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    )}
                </div>

                <Reveal className="lg:col-span-7">
                    <div className="grid pt-10" aria-live={auto ? 'off' : 'polite'}>
                        {items.map((item, i) => {
                            const offset = (i - index + items.length) % items.length;
                            const on = offset === 0;
                            const s = deckStyle(offset);

                            return (
                                <m.figure
                                    key={item.id}
                                    aria-hidden={!on}
                                    aria-label={
                                        on
                                            ? t('home.quote_of', {
                                                  current: index + 1,
                                                  total: items.length,
                                              })
                                            : undefined
                                    }
                                    className={cn('relative [grid-area:1/1] origin-top', !on && 'pointer-events-none')}
                                    initial={false}
                                    animate={{
                                        y: s.y,
                                        scale: s.scale,
                                        opacity: s.opacity,
                                    }}
                                    style={{ zIndex: s.zIndex }}
                                    transition={{
                                        duration: reduced ? 0 : 0.8,
                                        ease: ease.out,
                                    }}
                                >
                                    <div
                                        data-tone="dark"
                                        className={cn(
                                            'grain relative flex h-full flex-col overflow-hidden rounded-[clamp(1.75rem,3vw,2.5rem)] p-7 text-paper-100 ring-1 transition-colors duration-700 sm:p-10 md:p-12',
                                            on ? 'bg-ink-950 shadow-[0_50px_100px_-40px_rgb(14_10_26/0.7)] ring-paper-100/10' : offset === 1 ? 'bg-violet-700 ring-paper-100/10' : 'bg-violet-500 ring-paper-100/10',
                                        )}
                                    >
                                        <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                                            <div className="absolute -top-1/3 -right-1/4 h-[90%] w-[70%] rounded-full bg-violet-600/40 blur-[90px]" />
                                        </div>
                                        <m.div
                                            className="relative flex h-full flex-col"
                                            animate={{ opacity: on ? 1 : 0 }}
                                            transition={{
                                                duration: reduced ? 0 : 0.5,
                                                delay: on && !reduced ? 0.15 : 0,
                                            }}
                                        >
                                            <div className="flex items-center justify-between gap-4">
                                                <span className="grid h-12 w-12 place-items-center rounded-2xl bg-cargo-400 text-ink-950">
                                                    <Quote className="h-5 w-5 fill-current" aria-hidden="true" />
                                                </span>
                                                {item.rating > 0 && (
                                                    <span className="flex items-center gap-1 text-cargo-400" role="img" aria-label={`${item.rating}/5`}>
                                                        {Array.from({ length: 5 }, (_, k) => (
                                                            <svg key={k} viewBox="0 0 20 20" className={cn('h-4 w-4', k < item.rating ? 'fill-current' : 'fill-paper-100/15')} aria-hidden="true">
                                                                <path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z" />
                                                            </svg>
                                                        ))}
                                                    </span>
                                                )}
                                            </div>
                                            <blockquote
                                                className="mt-8 font-display text-[clamp(1.35rem,0.95rem+1.5vw,2.25rem)] leading-[1.18] tracking-[-0.01em] text-balance text-paper-50"
                                                style={{
                                                    fontWeight: 520,
                                                    fontStretch: '94%',
                                                }}
                                            >
                                                “{item.quote}”
                                            </blockquote>
                                            <figcaption className="mt-auto flex items-center gap-4 border-t border-paper-100/10 pt-7">
                                                <Avatar item={item} className="h-14 w-14 shrink-0" />
                                                <span>
                                                    <span className="block font-medium text-paper-50">{item.name}</span>
                                                    <span className="block text-sm text-paper-100/60">
                                                        {item.role}
                                                        {item.company && !item.role.includes(item.company) ? `, ${item.company}` : ''}
                                                    </span>
                                                </span>
                                            </figcaption>
                                        </m.div>
                                    </div>
                                </m.figure>
                            );
                        })}
                    </div>

                    {/* Progres auto-advance */}
                    {items.length > 1 && (
                        <div className="mt-6 flex gap-1.5 px-2" aria-hidden="true">
                            {items.map((item, i) => (
                                <span key={item.id} className="h-1 flex-1 overflow-hidden rounded-full bg-ink-950/10">
                                    <span
                                        key={i === index ? `on-${index}` : 'off'}
                                        className={cn(
                                            'block h-full origin-left rounded-full bg-gradient-to-r from-violet-500 to-violet-700',
                                            i < index ? 'scale-x-100' : i === index ? (auto ? 'animate-[testimonial-progress_linear_forwards]' : 'scale-x-100') : 'scale-x-0',
                                        )}
                                        style={
                                            i === index && auto
                                                ? {
                                                      animationDuration: `${INTERVAL}ms`,
                                                  }
                                                : undefined
                                        }
                                    />
                                </span>
                            ))}
                        </div>
                    )}
                </Reveal>
            </div>
        </section>
    );
}

import { m } from 'framer-motion';
import { useEffect, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { Chapter } from '@/components/sections/home/chapter';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Testimonial } from '@/types';

const INTERVAL = 8000;
const pad = (n: number) => String(n).padStart(2, '0');

/**
 * Testimoni sebagai halaman kutipan laporan di bidang lime penuh: kutipan serif miring berukuran besar dengan tanda kutip
 * menggantung, dan indeks narasumber bernomor di kiri (klik/keyboard untuk berganti). Semua kutipan
 * ditumpuk di sel grid yang sama sehingga tinggi tidak melompat. Berganti otomatis, berhenti saat
 * hover/fokus, dan mati untuk reduced motion.
 */
export function Testimonials({ chapter, eyebrow, title, items }: { chapter?: number; eyebrow: string; title: string; items: Testimonial[] }) {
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

    return (
        <section
            data-section="testimonials"
            className="grain relative overflow-hidden bg-lime-300 text-ink-950 [--site-accent-text:var(--color-ink-950)] [--site-line:rgb(10_11_8/0.18)] [--site-muted:rgb(10_11_8/0.68)] [&_:focus-visible]:outline-ink-950"
            onPointerEnter={() => setPaused(true)}
            onPointerLeave={() => setPaused(false)}
            onFocus={() => setPaused(true)}
            onBlur={() => setPaused(false)}
        >
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute -top-1/3 -left-[10%] h-[70vh] w-[50vw] rounded-full bg-paper-50/45 blur-[140px]" />
                <div className="absolute -right-[15%] -bottom-1/3 h-[80vh] w-[60vw] rounded-full bg-lime-500/40 blur-[140px]" />
            </div>

            <div className="container-site section relative z-[2]">
                <Chapter number={chapter} label={eyebrow} aside={`${pad(index + 1)} / ${pad(items.length)}`} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid gap-x-16 gap-y-12 lg:grid-cols-12">
                    <Reveal className="lg:col-span-4">
                        <h2 className="serif-display text-[clamp(2rem,1.4rem+2vw,3.25rem)] leading-[1.05] tracking-[-0.03em] text-balance">{title}</h2>
                    </Reveal>

                    <div className="relative grid lg:col-span-8" aria-live="polite">
                        <span aria-hidden="true" className="serif-italic pointer-events-none absolute -top-[0.32em] -left-[0.06em] text-[clamp(7rem,12vw,13rem)] leading-none text-ink-950 lg:-left-[0.45em]">
                            “
                        </span>
                        {items.map((item, i) => {
                            const on = i === index;

                            return (
                                <m.figure
                                    key={item.id}
                                    aria-hidden={!on}
                                    className={cn('relative pt-[clamp(4rem,8vw,6rem)] [grid-area:1/1] lg:pt-2', !on && 'pointer-events-none')}
                                    initial={false}
                                    animate={{ opacity: on ? 1 : 0, y: on ? 0 : 12 }}
                                    transition={{ duration: reduced ? 0 : 0.8, ease: ease.out }}
                                >
                                    <blockquote className="serif-italic text-[clamp(1.65rem,1.1rem+1.9vw,3.1rem)] leading-[1.18] tracking-[-0.02em] text-balance">{item.quote}</blockquote>
                                    <figcaption className="mt-10 flex items-center gap-5">
                                        <span aria-hidden="true" className="h-px w-12 shrink-0 bg-ink-950" />
                                        <span>
                                            <span className="block font-medium">{item.name}</span>
                                            <span className="mt-0.5 block font-mono text-[0.72rem] tracking-[0.08em] text-ink-950/70 uppercase">
                                                {item.role}
                                                {item.company && !item.role.includes(item.company) ? ` · ${item.company}` : ''}
                                            </span>
                                        </span>
                                    </figcaption>
                                </m.figure>
                            );
                        })}
                    </div>

                    {items.length > 1 && (
                        <div className="lg:col-span-12 lg:mt-[clamp(1rem,3vw,3rem)]">
                            {/* Ponsel: deret nomor ringkas */}
                            <ol className="flex flex-wrap gap-2 lg:hidden" aria-label={t('home.quote_index')}>
                                {items.map((item, i) => (
                                    <li key={item.id}>
                                        <button
                                            type="button"
                                            onClick={() => setIndex(i)}
                                            aria-pressed={i === index}
                                            aria-label={item.name}
                                            className={cn('num grid h-11 w-11 place-items-center rounded-full text-[0.8rem] ring-1 transition-colors duration-300', i === index ? 'bg-ink-950 text-lime-300 ring-ink-950' : 'text-ink-950 ring-ink-950/30 hover:ring-ink-950')}
                                        >
                                            {pad(i + 1)}
                                        </button>
                                    </li>
                                ))}
                            </ol>
                            {/* Desktop: indeks narasumber sebagai baris catatan kaki */}
                            <ol className="hidden border-t border-ink-950/20 lg:grid" style={{ gridTemplateColumns: `repeat(${Math.min(items.length, 6)}, minmax(0, 1fr))` }} aria-label={t('home.quote_index')}>
                                {items.map((item, i) => {
                                    const on = i === index;

                                    return (
                                        <li key={item.id} className="min-w-0">
                                            <button
                                                type="button"
                                                onClick={() => setIndex(i)}
                                                aria-pressed={on}
                                                className={cn('group relative flex h-full w-full flex-col gap-3 py-5 pr-6 text-left transition-colors duration-500 focus-visible:outline-offset-[-2px]', on ? 'text-ink-950' : 'text-ink-950/75 hover:text-ink-950')}
                                            >
                                                <span className={cn('num text-[0.75rem]', on ? 'text-ink-950' : undefined)}>{pad(i + 1)}</span>
                                                <span className="min-w-0">
                                                    <span className="block truncate font-medium">{item.name}</span>
                                                    {item.company && <span className="mt-0.5 block truncate text-[0.8rem]">{item.company}</span>}
                                                </span>
                                                {/* Progres auto-advance di atas kolom aktif */}
                                                <span aria-hidden="true" className="absolute inset-x-0 -top-px h-[2px] overflow-hidden">
                                                    <span
                                                        key={on ? `on-${index}-${auto}` : 'off'}
                                                        className={cn('block h-full origin-left bg-ink-950', on ? (auto ? 'animate-[testimonial-progress_linear_forwards]' : 'scale-x-100') : 'scale-x-0')}
                                                        style={on && auto ? { animationDuration: `${INTERVAL}ms` } : undefined}
                                                    />
                                                </span>
                                            </button>
                                        </li>
                                    );
                                })}
                            </ol>
                        </div>
                    )}
                </div>
            </div>
        </section>
    );
}

import { m, useScroll, useTransform } from 'framer-motion';
import type { MotionValue } from 'framer-motion';
import { FileCheck2, Plane, Ship, Truck, Warehouse } from 'lucide-react';
import { useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { useTRaw } from '@/lib/i18n';
import { cn } from '@/lib/utils';

interface WhyProps {
    eyebrow: string;
    title: string;
    text: string;
    props: { title: string; text: string }[];
}

function Word({ word, progress, range }: { word: string; progress: MotionValue<number>; range: [number, number] }) {
    const opacity = useTransform(progress, range, [0.16, 1]);

    return (
        <m.span style={{ opacity }} className="inline">
            {word}{' '}
        </m.span>
    );
}

/** Kalimat besar yang "menyala" kata demi kata mengikuti posisi gulir (hanya opacity: murah & halus). */
function ScrollText({ text, className }: { text: string; className?: string }) {
    const { reduced } = useMotion();
    const ref = useRef<HTMLParagraphElement>(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start 85%', 'end 45%'] });
    const words = text.split(' ');

    if (reduced) {
        return <p className={className}>{text}</p>;
    }

    return (
        <p ref={ref} className={className}>
            <span className="sr-only">{text}</span>
            <span aria-hidden="true">
                {words.map((w, i) => (
                    <Word key={i} word={w} progress={scrollYProgress} range={[i / words.length, Math.min(1, (i + 1.5) / words.length)]} />
                ))}
            </span>
        </p>
    );
}

/* Visual kecil di setiap kartu (dekoratif). */
function ModesVisual() {
    const icons = [Truck, Ship, Plane, Warehouse, FileCheck2];

    return (
        <div className="relative flex h-32 items-center justify-center">
            <svg viewBox="0 0 300 120" className="absolute inset-0 h-full w-full" fill="none" aria-hidden="true">
                {[30, 90, 150, 210, 270].map((x) => (
                    <path key={x} d={`M${x} 28 C${x} 70 150 60 150 96`} stroke="currentColor" strokeOpacity={0.18} strokeDasharray="3 5" />
                ))}
            </svg>
            <div className="absolute inset-x-0 top-2 flex justify-between px-[3%]">
                {icons.map((Icon, i) => (
                    <span key={i} className="grid h-10 w-10 place-items-center rounded-full bg-paper-50 text-ocean-700 shadow-e1 ring-1 ring-ink-950/[0.06]">
                        <Icon className="h-[1.1rem] w-[1.1rem]" />
                    </span>
                ))}
            </div>
            <span className="absolute bottom-0 grid h-11 min-w-11 place-items-center rounded-full bg-ink-950 px-4 font-mono text-xs tracking-[0.1em] text-cargo-400 shadow-e3">1×</span>
        </div>
    );
}

function TrackVisual() {
    const steps = useTRaw<string[]>('home.track') ?? [];

    return (
        <ol className="relative flex h-32 flex-col justify-center gap-2.5 pl-6">
            <span className="absolute top-[18%] bottom-[18%] left-[0.4375rem] w-px bg-paper-100/25" />
            {steps.map((s, i) => {
                // Dua tahap selesai, tahap ketiga sedang berjalan, tahap terakhir menunggu.
                const state = i < steps.length - 2 ? 'done' : i === steps.length - 2 ? 'active' : 'todo';

                return (
                    <li key={s} className="relative flex items-center gap-3 text-[0.8rem]">
                        <span
                            className={cn(
                                'absolute -left-6 grid h-[0.9375rem] w-[0.9375rem] place-items-center rounded-full',
                                state === 'done' && 'bg-cargo-400',
                                state === 'active' && 'bg-ocean-700 ring-2 ring-cargo-400',
                                state === 'todo' && 'bg-ocean-700 ring-1 ring-paper-100/35',
                            )}
                        >
                            {state === 'active' && <span className="h-1.5 w-1.5 animate-pulse rounded-full bg-cargo-400" />}
                        </span>
                        <span className={cn(state === 'done' && 'text-paper-100/70', state === 'active' && 'font-medium text-paper-50', state === 'todo' && 'text-paper-100/45')}>{s}</span>
                    </li>
                );
            })}
        </ol>
    );
}

function SlaVisual() {
    const bars = [97.6, 98.1, 97.9, 98.4, 98.2, 98.7, 98.5, 98.9];

    return (
        <div className="flex h-32 items-end gap-2">
            {bars.map((v, i) => (
                <div key={i} className="flex flex-1 flex-col items-center gap-1.5">
                    {i === bars.length - 1 && <span className="num text-[0.65rem] text-ocean-700">{v.toFixed(1).replace('.', ',')}%</span>}
                    <span className={cn('w-full rounded-t-[4px]', i === bars.length - 1 ? 'bg-cargo-400' : 'bg-ocean-600/20')} style={{ height: `${(v - 96.5) * 32}px` }} />
                </div>
            ))}
        </div>
    );
}

export function Why({ eyebrow, title, text, props }: WhyProps) {
    const visuals = [ModesVisual, TrackVisual, SlaVisual];

    return (
        <section id="intro" data-section="intro" className="section relative">
            <div className="container-site">
                <div className="grid gap-y-10 lg:grid-cols-12">
                    <div className="lg:col-span-3">
                        <p className="eyebrow eyebrow-dot">{eyebrow}</p>
                    </div>
                    <div className="lg:col-span-9">
                        <ScrollText text={title} className="display text-display-lg" />
                        <Reveal delay={0.1}>
                            <p className="mt-10 max-w-[60ch] text-body-lg text-[var(--site-muted)]">{text}</p>
                        </Reveal>
                    </div>
                </div>

                <Stagger className="mt-[var(--spacing-section-sm)] grid gap-4 md:grid-cols-3 md:gap-5">
                    {props.map((v, i) => {
                        const Visual = visuals[i % visuals.length];
                        const ocean = i === 1;

                        return (
                            <m.article
                                key={v.title}
                                variants={staggerItem}
                                data-tone={ocean ? 'ocean' : undefined}
                                className={cn(
                                    'spotlight group relative flex flex-col overflow-hidden rounded-[var(--radius-2xl)] p-7 transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1 md:p-8',
                                    ocean ? 'bg-ocean-700 text-paper-50 shadow-[0_30px_60px_-30px_rgb(38_48_166/0.7)]' : 'bg-paper-50 shadow-e1 ring-1 ring-ink-950/[0.06] hover:shadow-e3',
                                )}
                            >
                                <div className={cn('rounded-[var(--radius-xl)] p-5', ocean ? 'bg-ocean-800/60 ring-1 ring-paper-100/10' : 'bg-paper-100 text-ink-950')}>
                                    <Visual />
                                </div>
                                <span className={cn('num mt-8 text-xs', ocean ? 'text-cargo-300' : 'text-ocean-600')}>
                                    {String(i + 1).padStart(2, '0')} / {String(props.length).padStart(2, '0')}
                                </span>
                                <h3 className="mt-3 font-display text-heading-lg font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                    {v.title}
                                </h3>
                                <p className={cn('mt-3', ocean ? 'text-ocean-100' : 'text-[var(--site-muted)]')}>{v.text}</p>
                            </m.article>
                        );
                    })}
                </Stagger>
            </div>
        </section>
    );
}

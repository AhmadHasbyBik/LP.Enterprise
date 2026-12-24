import { m, useScroll, useTransform } from 'framer-motion';
import type { MotionValue } from 'framer-motion';
import { HardHat, Lock, ShieldCheck } from 'lucide-react';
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
function LockedCostVisual() {
    const rows = [
        ['A.01', 78],
        ['A.02', 54],
        ['B.01', 66],
        ['B.02', 40],
    ] as const;

    return (
        <div className="flex h-32 flex-col justify-center gap-2">
            {rows.map(([code, w]) => (
                <div key={code} className="flex items-center gap-3">
                    <span className="num w-9 text-[0.65rem] text-stone-500">{code}</span>
                    <span className="h-1.5 flex-1 rounded-full bg-ink-950/[0.07]">
                        <span className="block h-full rounded-full bg-steel-600/35" style={{ width: `${w}%` }} />
                    </span>
                </div>
            ))}
            <div className="mt-1 flex items-center gap-3 border-t border-ink-950/10 pt-2.5">
                <span className="grid h-6 w-9 place-items-center rounded-[var(--radius-sm)] bg-signal-400 text-ink-950">
                    <Lock className="h-3.5 w-3.5" />
                </span>
                <span className="h-2 flex-1 rounded-full bg-ink-950" />
            </div>
        </div>
    );
}

function SCurveVisual() {
    const legend = useTRaw<string[]>('home.scurve') ?? [];

    return (
        <div className="relative h-32">
            <svg viewBox="0 0 240 110" className="absolute inset-0 h-full w-full" fill="none" preserveAspectRatio="none">
                {[22, 44, 66, 88].map((y) => (
                    <path key={y} d={`M0 ${y}H240`} stroke="currentColor" strokeOpacity={0.12} strokeWidth={1} vectorEffect="non-scaling-stroke" />
                ))}
                <path d="M4 104 C 70 102, 100 70, 130 50 S 200 8, 236 6" stroke="currentColor" strokeOpacity={0.55} strokeWidth={1.5} strokeDasharray="4 5" vectorEffect="non-scaling-stroke" />
                <path d="M4 104 C 70 101, 98 74, 126 54 S 160 34, 168 30" stroke="#ff7f3a" strokeWidth={2.5} vectorEffect="non-scaling-stroke" />
            </svg>
            <span className="absolute top-[24%] left-[68%] h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full bg-signal-400 ring-4 ring-signal-400/25" />
            <div className="absolute right-0 bottom-0 flex gap-3 font-mono text-[0.6rem] tracking-[0.08em] text-paper-100/70 uppercase">
                <span className="flex items-center gap-1.5">
                    <span className="h-px w-3 border-t border-dashed border-paper-100/70" />
                    {legend[0]}
                </span>
                <span className="flex items-center gap-1.5">
                    <span className="h-0.5 w-3 bg-signal-400" />
                    {legend[1]}
                </span>
            </div>
        </div>
    );
}

function SafetyVisual() {
    return (
        <div className="flex h-32 flex-col justify-between">
            <span className="hazard block h-2 w-full rounded-full" />
            <div className="grid grid-cols-14 gap-1">
                {Array.from({ length: 28 }, (_, i) => (
                    <span key={i} className={cn('aspect-square rounded-[2px]', i === 27 ? 'bg-signal-400' : 'bg-steel-600/25')} />
                ))}
            </div>
            <div className="flex items-center justify-between">
                <span className="flex items-center gap-2 text-ink-950">
                    <HardHat className="h-5 w-5 text-steel-700" />
                    <span className="num text-sm font-medium">0 LTI</span>
                </span>
                <ShieldCheck className="h-5 w-5 text-steel-600" />
            </div>
        </div>
    );
}

export function Why({ eyebrow, title, text, props }: WhyProps) {
    const visuals = [LockedCostVisual, SCurveVisual, SafetyVisual];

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
                        const steel = i === 1;

                        return (
                            <m.article
                                key={v.title}
                                variants={staggerItem}
                                data-tone={steel ? 'steel' : undefined}
                                className={cn(
                                    'spotlight group relative flex flex-col overflow-hidden rounded-[var(--radius-2xl)] p-7 transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1 md:p-8',
                                    steel ? 'bg-steel-800 text-paper-50 shadow-[0_30px_60px_-30px_rgb(18_28_56/0.7)]' : 'bg-paper-50 shadow-e1 ring-1 ring-ink-950/[0.06] hover:shadow-e3',
                                )}
                            >
                                <div className={cn('rounded-[var(--radius-xl)] p-5', steel ? 'bg-steel-900/60 ring-1 ring-paper-100/10' : 'bg-paper-100 text-ink-950')}>
                                    <Visual />
                                </div>
                                <span className={cn('num mt-8 text-xs', steel ? 'text-signal-300' : 'text-steel-600')}>
                                    {String(i + 1).padStart(2, '0')} / {String(props.length).padStart(2, '0')}
                                </span>
                                <h3 className="mt-3 font-display text-heading-lg font-semibold tracking-tight" style={{ fontStretch: '82%' }}>
                                    {v.title}
                                </h3>
                                <p className={cn('mt-3', steel ? 'text-steel-100' : 'text-[var(--site-muted)]')}>{v.text}</p>
                            </m.article>
                        );
                    })}
                </Stagger>
            </div>
        </section>
    );
}

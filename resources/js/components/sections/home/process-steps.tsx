import { m, useMotionValueEvent, useScroll, useSpring, useTransform } from 'framer-motion';
import { ChartLine, Compass, Map as MapIcon, Truck } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';

interface Step {
    title: string;
    text: string;
}

const ICONS = [MapIcon, Compass, Truck, ChartLine];

/* Rute desktop (viewBox 1200×240): titik henti di tengah setiap kolom, naik-turun bergantian. */
const ROW_H = 240;
const HIGH = 56;
const LOW = 184;
const nodeY = (i: number) => (i % 2 === 0 ? HIGH : LOW);
const nodeX = (i: number, n: number) => ((i + 0.5) / n) * 1200;

function buildPath(n: number): string {
    let d = `M0 ${nodeY(0)} L${nodeX(0, n)} ${nodeY(0)}`;

    for (let i = 1; i < n; i++) {
        const x1 = nodeX(i - 1, n);
        const x2 = nodeX(i, n);
        const k = (x2 - x1) / 2;
        d += ` C${x1 + k} ${nodeY(i - 1)} ${x2 - k} ${nodeY(i)} ${x2} ${nodeY(i)}`;
    }

    return `${d} L1200 ${nodeY(n - 1)}`;
}

/**
 * Cara kerja sebagai rute pengiriman: empat titik henti dihubungkan jalur yang bergelombang,
 * dan sebuah kiriman bergerak di sepanjang jalur mengikuti posisi gulir (tanpa pin, tanpa
 * membajak gulir). Di ponsel jalurnya menjadi rel vertikal. Gerak dikurangi → rute utuh, semua tahap aktif.
 */
export function ProcessSteps({ eyebrow, title, steps }: { eyebrow: string; title: string; steps: Step[] }) {
    const { reduced } = useMotion();
    const t = useT();
    const n = Math.max(1, steps.length);
    const area = useRef<HTMLDivElement>(null);
    const pathRef = useRef<SVGPathElement>(null);
    const samples = useRef<{ x: number; y: number }[]>([]);
    const [stops, setStops] = useState<number[]>([]);
    const [reached, setReached] = useState(reduced ? n : 0);

    const { scrollYProgress } = useScroll({
        target: area,
        offset: ['start 75%', 'end 55%'],
    });
    const progress = useSpring(scrollYProgress, {
        stiffness: 120,
        damping: 30,
        restDelta: 0.0005,
    });
    const d = buildPath(n);

    // Tabel titik sepanjang jalur (sekali per bentuk jalur) untuk posisi kiriman & ambang tiap tahap.
    useEffect(() => {
        const path = pathRef.current;

        if (!path) {
            return;
        }

        const len = path.getTotalLength();
        const pts = Array.from({ length: 201 }, (_, k) => {
            const p = path.getPointAtLength((k / 200) * len);

            return { x: p.x, y: p.y };
        });
        samples.current = pts;
        setStops(
            Array.from({ length: n }, (_, i) => {
                const x = nodeX(i, n);
                let best = 0;

                pts.forEach((p, k) => {
                    if (Math.abs(p.x - x) + Math.abs(p.y - nodeY(i)) < Math.abs(pts[best].x - x) + Math.abs(pts[best].y - nodeY(i))) {
                        best = k;
                    }
                });

                return best / 200;
            }),
        );
    }, [d, n]);

    const at = (v: number) => {
        const pts = samples.current;

        if (pts.length === 0) {
            return { x: 0, y: nodeY(0) };
        }

        return pts[Math.round(Math.max(0, Math.min(1, v)) * 200)];
    };

    const markerLeft = useTransform(progress, (v) => `${(at(v).x / 1200) * 100}%`);
    const markerTop = useTransform(progress, (v) => at(v).y);
    const routeOpacity = useTransform(progress, [0, 0.02], [0, 1]);
    const railTop = useTransform(progress, (v) => `${Math.max(0, Math.min(1, v)) * 100}%`);

    useMotionValueEvent(progress, 'change', (v) => {
        if (reduced) {
            return;
        }

        // Rel ponsel memakai ambang merata; rute desktop memakai ambang hasil pengukuran jalur.
        const thresholds = stops.length === n ? stops : steps.map((_, i) => i / n);
        const count = thresholds.filter((s) => v >= s - 0.015).length;
        setReached((r) => (r === count ? r : count));
    });

    const done = (i: number) => reduced || i < reached;
    const current = reduced ? -1 : Math.max(0, reached - 1);

    return (
        <section data-section="process" className="relative overflow-hidden pt-[var(--spacing-section-sm)] pb-[var(--spacing-section)]">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute top-1/3 left-1/2 h-[70%] w-[80%] -translate-x-1/2 rounded-full bg-violet-500/[0.08] blur-[120px]" />
                <div className="absolute inset-0 opacity-70 [background-image:radial-gradient(circle_at_1px_1px,rgb(14_10_26/0.07)_1px,transparent_1.4px)] [background-size:1.75rem_1.75rem] [mask-image:radial-gradient(ellipse_at_center,#000_30%,transparent_75%)]" />
            </div>

            <div className="container-site relative">
                <div className="mb-14 flex flex-col justify-between gap-8 lg:mb-20 lg:flex-row lg:items-end">
                    <div className="max-w-3xl">
                        <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                        <SplitReveal text={title} className="display text-display-lg" />
                    </div>
                    {/* Status kiriman yang mengikuti tahap aktif (dekoratif; urutan tahap terbaca dari daftar). */}
                    <Reveal className="hidden lg:block">
                        <div aria-hidden="true" className="flex items-center gap-3 rounded-full bg-paper-50 py-2 pr-5 pl-2 shadow-e2 ring-1 ring-ink-950/[0.06]">
                            <span className="grid h-10 w-10 place-items-center rounded-full bg-ink-950 text-cargo-400">
                                <Truck className="h-4 w-4" />
                            </span>
                            <span className="num text-xs text-stone-600">
                                {t('home.stop')} {String(reduced ? n : Math.max(1, reached)).padStart(2, '0')} / {String(n).padStart(2, '0')}
                            </span>
                            <span className="h-1 w-24 overflow-hidden rounded-full bg-paper-200">
                                <m.span className="block h-full origin-left rounded-full bg-gradient-to-r from-violet-500 to-cargo-400" style={{ scaleX: reduced ? 1 : progress }} />
                            </span>
                        </div>
                    </Reveal>
                </div>

                <div ref={area} className="relative">
                    {/* Rel vertikal (ponsel & tablet) */}
                    <div aria-hidden="true" className="absolute top-2 bottom-2 left-[1.375rem] w-[3px] rounded-full bg-ink-950/[0.08] lg:hidden">
                        <m.span className="absolute inset-x-0 top-0 h-full origin-top rounded-full bg-gradient-to-b from-violet-500 to-cargo-400" style={{ scaleY: reduced ? 1 : progress }} />
                        {!reduced && (
                            <m.span
                                className="absolute left-1/2 grid h-9 w-9 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full bg-cargo-400 text-ink-950 shadow-[0_8px_24px_-6px_rgb(245_180_0/0.8)] ring-4 ring-paper-100"
                                style={{ top: railTop }}
                            >
                                <Truck className="h-4 w-4" />
                            </m.span>
                        )}
                    </div>

                    <ol className="grid gap-5 pl-14 lg:grid-cols-[repeat(var(--n),minmax(0,1fr))] lg:gap-0 lg:pl-0" style={{ ['--n' as string]: n }}>
                        {steps.map((s, i) => {
                            const Icon = ICONS[i % ICONS.length];
                            const top = i % 2 === 0;
                            const on = done(i);

                            return (
                                <li
                                    key={s.title}
                                    aria-current={i === current ? 'step' : undefined}
                                    className={cn('relative lg:col-start-[var(--col)] lg:px-2.5', top ? 'lg:row-start-1 lg:self-end lg:pb-[4.5rem]' : 'lg:row-start-3 lg:self-start lg:pt-[4.5rem]')}
                                    style={{ ['--col' as string]: i + 1 }}
                                >
                                    {/* Titik henti di rel ponsel */}
                                    <span
                                        aria-hidden="true"
                                        className={cn(
                                            'absolute top-7 -left-14 grid h-11 w-11 place-items-center rounded-full ring-4 ring-paper-100 transition-colors duration-500 lg:hidden',
                                            on ? 'bg-ink-950 text-cargo-400' : 'bg-paper-50 text-stone-500 shadow-e1',
                                        )}
                                    >
                                        <span className="num text-[0.7rem]">{String(i + 1).padStart(2, '0')}</span>
                                    </span>
                                    {/* Penghubung kartu → titik henti (desktop) */}
                                    <span
                                        aria-hidden="true"
                                        className={cn(
                                            'absolute left-1/2 hidden h-[6.5rem] w-px -translate-x-1/2 border-l-2 border-dashed transition-colors duration-500 lg:block',
                                            top ? '-bottom-8' : '-top-8',
                                            on ? 'border-violet-500/60' : 'border-ink-950/15',
                                        )}
                                    />

                                    <article
                                        className={cn(
                                            'spotlight relative overflow-hidden rounded-[var(--radius-2xl)] bg-paper-50 p-6 ring-1 transition-[box-shadow,transform] duration-700 ease-[var(--ease-brand-out)] md:p-7',
                                            on ? 'shadow-[0_30px_60px_-30px_rgb(84_41_196/0.45)] ring-violet-500/25' : 'shadow-e1 ring-ink-950/[0.06]',
                                            on && !reduced && 'lg:-translate-y-1',
                                        )}
                                    >
                                        <span
                                            aria-hidden="true"
                                            className={cn('absolute inset-x-0 top-0 h-1 origin-left bg-gradient-to-r from-violet-500 to-cargo-400 transition-transform duration-700 ease-[var(--ease-brand-out)]', on ? 'scale-x-100' : 'scale-x-0')}
                                        />
                                        <div className="flex items-center justify-between gap-4">
                                            <span className={cn('grid h-11 w-11 place-items-center rounded-2xl transition-colors duration-500', on ? 'bg-violet-600 text-paper-50' : 'bg-paper-200 text-violet-700')}>
                                                <Icon className="h-5 w-5" aria-hidden="true" />
                                            </span>
                                            <span className="num text-xs text-stone-600">
                                                {t('home.step')} {String(i + 1).padStart(2, '0')}
                                            </span>
                                        </div>
                                        <h3 className="mt-6 font-display text-heading-lg font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                            {s.title}
                                        </h3>
                                        <p className="mt-3 text-[0.95rem] leading-relaxed text-[var(--site-muted)]">{s.text}</p>
                                    </article>
                                </li>
                            );
                        })}

                        {/* Jalur rute (desktop) di baris tengah grid */}
                        <li aria-hidden="true" className="relative col-[1/-1] row-start-2 hidden lg:block" style={{ height: ROW_H }}>
                            <svg viewBox={`0 0 1200 ${ROW_H}`} preserveAspectRatio="none" className="absolute inset-0 h-full w-full overflow-visible" fill="none">
                                <defs>
                                    <linearGradient id="process-route" x1="0" x2="1">
                                        <stop offset="0" stopColor="#7246e8" />
                                        <stop offset="1" stopColor="#ffca1f" />
                                    </linearGradient>
                                </defs>
                                <path d={d} stroke="rgb(14 10 26 / 0.07)" strokeWidth={14} strokeLinecap="round" vectorEffect="non-scaling-stroke" />
                                <path ref={pathRef} d={d} stroke="rgb(14 10 26 / 0.22)" strokeWidth={2} strokeDasharray="2 9" strokeLinecap="round" vectorEffect="non-scaling-stroke" />
                                <m.path
                                    d={d}
                                    stroke="url(#process-route)"
                                    strokeWidth={4}
                                    strokeLinecap="butt"
                                    style={{
                                        pathLength: reduced ? 1 : progress,
                                        opacity: reduced ? 1 : routeOpacity,
                                    }}
                                />
                            </svg>
                            {steps.map((s, i) => (
                                <span
                                    key={s.title}
                                    className={cn(
                                        'absolute grid h-12 w-12 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full ring-[6px] ring-paper-100 transition-[background-color,color,box-shadow] duration-500',
                                        done(i) ? 'bg-ink-950 text-cargo-400 shadow-[0_10px_30px_-8px_rgb(14_10_26/0.6)]' : 'bg-paper-50 text-stone-500 shadow-e2',
                                    )}
                                    style={{
                                        left: `${((i + 0.5) / n) * 100}%`,
                                        top: nodeY(i),
                                    }}
                                >
                                    <span className="num text-xs">{String(i + 1).padStart(2, '0')}</span>
                                </span>
                            ))}
                            {!reduced && (
                                <m.span className="absolute z-[2] -translate-x-1/2 -translate-y-1/2" style={{ left: markerLeft, top: markerTop }}>
                                    <span className="absolute inset-0 -m-2 animate-ping rounded-full bg-cargo-400/40" />
                                    <span className="relative grid h-11 w-11 place-items-center rounded-full bg-cargo-400 text-ink-950 shadow-[0_12px_30px_-6px_rgb(245_180_0/0.9)] ring-4 ring-paper-50">
                                        <Truck className="h-[1.1rem] w-[1.1rem]" />
                                    </span>
                                </m.span>
                            )}
                        </li>
                    </ol>
                </div>
            </div>
        </section>
    );
}

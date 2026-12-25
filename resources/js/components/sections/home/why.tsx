import { m } from 'framer-motion';
import { HardHat, Lock } from 'lucide-react';
import { Reveal, Stagger } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { useT, useTRaw } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import { SheetLabel } from './sheet-label';

interface WhyProps {
    eyebrow: string;
    title: string;
    text: string;
    props: { title: string; text: string }[];
}

/* Diagram kecil di kolom "indikator" setiap baris spesifikasi (dekoratif). */
function LockedCostVisual() {
    const rows = [
        ['A.01', 82],
        ['A.02', 56],
        ['B.01', 68],
        ['B.02', 44],
    ] as const;

    return (
        <div className="flex h-full flex-col justify-center gap-2">
            {rows.map(([code, w]) => (
                <div key={code} className="flex items-center gap-3">
                    <span className="num w-9 text-[0.65rem] text-stone-500">{code}</span>
                    <span className="h-2 flex-1 bg-ink-950/[0.06]">
                        <span className="block h-full bg-steel-600/40 transition-[width] duration-700 group-hover:bg-steel-600/60" style={{ width: `${w}%` }} />
                    </span>
                </div>
            ))}
            <div className="mt-1 flex items-center gap-3 border-t border-ink-950/15 pt-2.5">
                <span className="grid h-6 w-9 place-items-center bg-signal-400 text-ink-950">
                    <Lock className="h-3.5 w-3.5" />
                </span>
                <span className="h-2 flex-1 bg-ink-950" />
            </div>
        </div>
    );
}

function SCurveVisual() {
    const legend = useTRaw<string[]>('home.scurve') ?? [];

    return (
        <div className="relative h-full">
            <svg viewBox="0 0 240 110" className="absolute inset-0 h-full w-full" fill="none" preserveAspectRatio="none">
                {[22, 44, 66, 88].map((y) => (
                    <path key={y} d={`M0 ${y}H240`} stroke="currentColor" strokeOpacity={0.1} strokeWidth={1} vectorEffect="non-scaling-stroke" />
                ))}
                <path d="M4 104 C 70 102, 100 70, 130 50 S 200 8, 236 6" stroke="currentColor" strokeOpacity={0.5} strokeWidth={1.5} strokeDasharray="4 5" vectorEffect="non-scaling-stroke" />
                <path d="M4 104 C 70 101, 98 74, 126 54 S 160 34, 168 30" stroke="#2753d8" strokeWidth={2.5} vectorEffect="non-scaling-stroke" />
            </svg>
            <span className="absolute top-[27%] left-[70%] h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rotate-45 bg-signal-500" />
            <div className="absolute right-0 bottom-0 flex gap-3 font-mono text-[0.6rem] tracking-[0.08em] text-stone-600 uppercase">
                <span className="flex items-center gap-1.5">
                    <span className="h-px w-3 border-t border-dashed border-stone-600" />
                    {legend[0]}
                </span>
                <span className="flex items-center gap-1.5">
                    <span className="h-0.5 w-3 bg-steel-600" />
                    {legend[1]}
                </span>
            </div>
        </div>
    );
}

function SafetyVisual() {
    return (
        <div className="flex h-full flex-col justify-between">
            <span className="hazard block h-2 w-full" />
            <div className="grid grid-cols-14 gap-[3px]">
                {Array.from({ length: 28 }, (_, i) => (
                    <span key={i} className={cn('aspect-square', i === 27 ? 'bg-signal-500' : 'bg-steel-600/25')} />
                ))}
            </div>
            <div className="flex items-center gap-2 text-ink-950">
                <HardHat className="h-4 w-4 text-steel-700" />
                <span className="num text-sm font-medium">0 LTI</span>
            </div>
        </div>
    );
}

const VISUALS = [LockedCostVisual, SCurveVisual, SafetyVisual];

/**
 * Mengapa Rangka: pernyataan besar lalu "lembar spesifikasi", tabel bergaris tegas
 * dengan nomor raksasa bergaris luar, ketentuan, uraian, dan indikator visual per baris.
 */
export function Why({ eyebrow, title, text, props }: WhyProps) {
    const t = useT();
    const cols = useTRaw<string[]>('home.spec.columns') ?? [];

    return (
        <section id="intro" data-section="intro" className="section relative">
            <div className="container-site relative">
                <SheetLabel index={2} label={eyebrow} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid grid-cols-1 gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                    <SplitReveal text={title} className="display text-display-lg lg:col-span-8" />
                    <Reveal delay={0.15} className="lg:col-span-4 lg:pt-3">
                        <p className="border-l-2 border-signal-500 pl-5 text-[var(--site-muted)]">{text}</p>
                    </Reveal>
                </div>

                <div className="mt-[var(--spacing-section-sm)]">
                    <div className="flex items-end justify-between gap-4 border-b-[3px] border-ink-950 pb-3">
                        <p className="font-mono text-[0.68rem] tracking-[0.16em] text-ink-950 uppercase">{t('home.spec.title')}</p>
                        <p aria-hidden="true" className="font-mono text-[0.68rem] tracking-[0.16em] text-stone-600 uppercase">
                            {String(props.length).padStart(2, '0')} {t('home.spec.items')}
                        </p>
                    </div>
                    {cols.length >= 4 && (
                        <div aria-hidden="true" className="hidden grid-cols-12 gap-x-8 border-b border-ink-950/15 py-3 font-mono text-[0.62rem] tracking-[0.16em] text-stone-600 uppercase lg:grid">
                            <span className="col-span-2">{cols[0]}</span>
                            <span className="col-span-3">{cols[1]}</span>
                            <span className="col-span-4">{cols[2]}</span>
                            <span className="col-span-3">{cols[3]}</span>
                        </div>
                    )}
                    <Stagger as="ol" className="relative">
                        {props.map((v, i) => {
                            const Visual = VISUALS[i % VISUALS.length];

                            return (
                                <m.li
                                    key={v.title}
                                    variants={{
                                        hidden: { opacity: 0, y: 24 },
                                        show: {
                                            opacity: 1,
                                            y: 0,
                                            transition: {
                                                duration: 0.9,
                                                ease: ease.out,
                                            },
                                        },
                                    }}
                                    className="group relative grid grid-cols-[auto_1fr] gap-x-6 gap-y-5 border-b border-ink-950/15 py-8 md:gap-x-8 lg:grid-cols-12 lg:py-10"
                                >
                                    {/* latar baris yang menyapu dari kiri saat hover */}
                                    <span
                                        aria-hidden="true"
                                        className="absolute inset-y-0 -right-[var(--spacing-gutter)] -left-[var(--spacing-gutter)] origin-left scale-x-0 bg-paper-50 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:scale-x-100"
                                    />
                                    <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-24" />

                                    <span
                                        aria-hidden="true"
                                        className="display relative text-[clamp(4rem,2.5rem+5vw,8.5rem)] leading-[0.78] text-transparent transition-colors duration-500 [-webkit-text-stroke:1.5px_var(--color-ink-950)] group-hover:text-signal-500 group-hover:[-webkit-text-stroke-color:var(--color-signal-500)] sm:row-span-2 lg:col-span-2 lg:row-span-1"
                                    >
                                        {String(i + 1).padStart(2, '0')}
                                    </span>
                                    <h3 className="relative self-end font-display text-heading-lg font-semibold tracking-tight lg:col-span-3 lg:self-start" style={{ fontStretch: '80%' }}>
                                        {v.title}
                                    </h3>
                                    <p className="relative col-span-2 text-[var(--site-muted)] sm:col-span-1 sm:col-start-2 lg:col-span-4">{v.text}</p>
                                    <div className="relative col-span-2 h-36 border border-ink-950/15 bg-paper-100 p-4 transition-colors duration-500 group-hover:border-ink-950/30 sm:col-start-2 sm:max-w-sm lg:col-span-3 lg:max-w-none [background-image:linear-gradient(to_bottom,rgb(10_12_16/0.05)_1px,transparent_1px),linear-gradient(to_right,rgb(10_12_16/0.05)_1px,transparent_1px)] [background-size:0.75rem_0.75rem]">
                                        <Visual />
                                    </div>
                                </m.li>
                            );
                        })}
                    </Stagger>
                </div>
            </div>
        </section>
    );
}

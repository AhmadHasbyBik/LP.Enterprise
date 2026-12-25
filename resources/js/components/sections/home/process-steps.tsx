import { m, useScroll, useSpring, useTransform } from 'framer-motion';
import type { MotionValue } from 'framer-motion';
import { useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { SheetLabel } from './sheet-label';

interface Step {
    title: string;
    text: string;
}

const MONTHS = 12;

/** Rentang bulan (mulai, selesai) per tahap. Empat tahap memakai jadwal induk contoh; jumlah lain dibagi rata dan saling tumpang. */
function spans(n: number): [number, number][] {
    if (n === 4) {
        return [
            [0, 1.5],
            [1, 4],
            [3.5, 10.5],
            [10, 12],
        ];
    }

    const seg = MONTHS / Math.max(n, 1);

    return Array.from({ length: n }, (_, i) => [Math.max(0, i * seg - seg * 0.2), Math.min(MONTHS, (i + 1) * seg + (i === n - 1 ? 0 : seg * 0.1))]);
}

const pct = (v: number) => `${(v / MONTHS) * 100}%`;
const month = (v: number) => String(Math.floor(v) + 1).padStart(2, '0');

/** Batang jadwal: kerangka rencana (garis) dan isi realisasi yang terisi mengikuti gulir. */
function Bar({ start, end, progress, still, index, label }: { start: number; end: number; progress: MotionValue<number>; still: boolean; index: number; label: string }) {
    const fill = useTransform(progress, [start / MONTHS, end / MONTHS], [0, 1]);
    const done = useTransform(fill, (v) => (v >= 1 ? 1 : 0));
    const pin = useTransform(done, (v) => 0.35 + v * 0.65);

    return (
        <div className="absolute inset-y-0 flex items-center" style={{ left: pct(start), width: pct(end - start) }}>
            <m.div
                className="relative h-8 w-full origin-left overflow-hidden border border-paper-100/35 bg-paper-100/[0.04] md:h-10"
                initial={still ? false : { scaleX: 0 }}
                whileInView={{ scaleX: 1 }}
                viewport={{ once: true, amount: 0.6 }}
                transition={{
                    duration: 0.9,
                    ease: ease.out,
                    delay: 0.1 + index * 0.12,
                }}
            >
                <m.span className="absolute inset-0 origin-left bg-gradient-to-r from-steel-600 to-steel-500" style={{ scaleX: still ? 1 : fill }} />
                <m.span className="hazard absolute inset-y-0 right-0 w-3 opacity-80" style={{ opacity: still ? 0.8 : done }} />
                <span className="absolute inset-y-0 left-2.5 hidden items-center font-mono md:flex text-[0.6rem] tracking-[0.1em] whitespace-nowrap text-paper-50 uppercase md:text-[0.64rem]">{label}</span>
            </m.div>
            <m.span aria-hidden="true" className="absolute -right-[7px] h-3.5 w-3.5 rotate-45 border-2 border-ink-950 bg-signal-400" style={{ opacity: still ? 1 : pin }} />
        </div>
    );
}

/**
 * Cara kerja sebagai jadwal induk (Gantt): setiap tahap satu baris dengan batang bulan.
 * Garis "progres" oranye bergerak dan batang terisi mengikuti posisi gulir. Murni transform:
 * tidak ada section yang dipin, halaman tetap bergulir normal.
 */
export function ProcessSteps({ eyebrow, title, steps }: { eyebrow: string; title: string; steps: Step[] }) {
    const { reduced, lowEnd } = useMotion();
    const t = useT();
    const still = reduced || lowEnd;
    const chart = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({
        target: chart,
        offset: ['start 70%', 'end 55%'],
    });
    const progress = useSpring(scrollYProgress, {
        stiffness: 140,
        damping: 32,
        restDelta: 0.001,
    });
    const markerX = useTransform(progress, (v) => `${v * 100}%`);
    const markerLabel = useTransform(progress, (v) => `${t('home.schedule.month')} ${String(Math.min(MONTHS, Math.max(1, Math.ceil(v * MONTHS)))).padStart(2, '0')}`);
    const ranges = spans(steps.length);

    return (
        <section data-tone="dark" data-section="process" className="grain relative overflow-clip bg-ink-950 text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem] [mask-image:linear-gradient(to_bottom,#000,transparent_70%)]" />
                <div className="absolute -top-1/4 left-1/3 h-[60vh] w-[60vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.28),transparent)]" />
            </div>
            <div className="container-site section relative z-[2]">
                <SheetLabel index={4} label={eyebrow} />
                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end">
                    <SplitReveal text={title} className="display text-display-lg lg:col-span-7" />
                    <Reveal delay={0.1} className="lg:col-span-4 lg:col-start-9">
                        <dl className="grid grid-cols-2 border border-paper-100/15 font-mono text-[0.64rem] tracking-[0.12em] uppercase">
                            <div className="border-r border-paper-100/15 p-3.5">
                                <dt className="text-paper-100/50">{t('home.schedule.title')}</dt>
                                <dd className="mt-1.5 text-paper-50">{t('home.schedule.span', { n: MONTHS })}</dd>
                            </div>
                            <div className="space-y-1.5 p-3.5" aria-hidden="true">
                                <span className="flex items-center gap-2 text-paper-100/70">
                                    <span className="h-2.5 w-5 border border-paper-100/40" />
                                    {t('home.schedule.planned')}
                                </span>
                                <span className="flex items-center gap-2 text-paper-100/70">
                                    <span className="h-2.5 w-5 bg-steel-500" />
                                    {t('home.schedule.actual')}
                                </span>
                            </div>
                        </dl>
                    </Reveal>
                </div>

                <div ref={chart} className="mt-[var(--spacing-section-sm)] border-t-[3px] border-paper-100">
                    {/* kepala kolom bulan */}
                    <div aria-hidden="true" className="grid grid-cols-1 border-b border-paper-100/15 lg:grid-cols-12 lg:gap-x-10">
                        <span className="hidden py-3 font-mono text-[0.62rem] tracking-[0.16em] text-paper-100/50 uppercase lg:col-span-4 lg:block">{t('home.schedule.stage')}</span>
                        <div className="grid grid-cols-12 py-3 lg:col-span-8">
                            {Array.from({ length: MONTHS }, (_, i) => (
                                <span key={i} className="num border-l border-paper-100/15 pl-1.5 text-[0.62rem] text-paper-100/50 first:border-l-0 first:pl-0 sm:text-[0.68rem]">
                                    {String(i + 1).padStart(2, '0')}
                                </span>
                            ))}
                        </div>
                    </div>

                    <div className="relative">
                        <ol>
                            {steps.map((s, i) => {
                                const [start, end] = ranges[i];

                                return (
                                    <li key={s.title} className="group grid grid-cols-1 gap-y-5 border-b border-paper-100/15 py-7 transition-colors duration-500 hover:bg-paper-100/[0.03] lg:grid-cols-12 lg:gap-x-10 lg:py-9">
                                        <div className="lg:col-span-4">
                                            <div className="flex items-baseline gap-4">
                                                <span className="num text-sm text-signal-400">{String(i + 1).padStart(2, '0')}</span>
                                                <h3 className="display text-heading-lg uppercase [font-stretch:70%]">{s.title}</h3>
                                                <span aria-hidden="true" className="num ml-auto text-[0.68rem] text-paper-100/50 md:hidden">
                                                    {t('home.schedule.month')} {month(start)}–{String(Math.ceil(end)).padStart(2, '0')}
                                                </span>
                                            </div>
                                            <p className="mt-3 max-w-[48ch] pl-9 text-[0.9375rem] leading-relaxed text-paper-100/65">{s.text}</p>
                                        </div>
                                        <div className="relative min-h-14 lg:col-span-8">
                                            <div aria-hidden="true" className="absolute inset-0 grid grid-cols-12">
                                                {Array.from({ length: MONTHS }, (_, k) => (
                                                    <span key={k} className="border-l border-dashed border-paper-100/10 first:border-l-0" />
                                                ))}
                                            </div>
                                            <Bar start={start} end={end} progress={progress} still={still} index={i} label={`${t('home.schedule.month')} ${month(start)}–${String(Math.ceil(end)).padStart(2, '0')}`} />
                                        </div>
                                    </li>
                                );
                            })}
                        </ol>

                        {/* garis progres yang ikut bergulir (hanya area jadwal) */}
                        {!still && (
                            <div aria-hidden="true" className="pointer-events-none absolute inset-0 hidden lg:grid lg:grid-cols-12 lg:gap-x-10">
                                <div className="relative lg:col-span-8 lg:col-start-5">
                                    <m.div className="absolute inset-y-0 left-0 w-full" style={{ x: markerX }}>
                                        <span className="absolute inset-y-0 left-0 w-0.5 -translate-x-1/2 bg-signal-400 shadow-[0_0_12px_rgb(255_127_58/0.6)]" />
                                        <m.span className="absolute -top-3 left-0 -translate-x-1/2 bg-signal-400 px-1.5 py-0.5 font-mono text-[0.6rem] whitespace-nowrap text-ink-950">{markerLabel}</m.span>
                                    </m.div>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </section>
    );
}

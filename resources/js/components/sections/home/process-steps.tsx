import { AnimatePresence, m, useInView, useScroll, useSpring } from 'framer-motion';
import { DraftingCompass, HardHat, KeyRound, Ruler } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

interface Step {
    title: string;
    text: string;
}

const ICONS = [Ruler, DraftingCompass, HardHat, KeyRound];

function StepCard({ step, index, total, active, onActive }: { step: Step; index: number; total: number; active: boolean; onActive: (i: number) => void }) {
    const t = useT();
    const ref = useRef<HTMLLIElement>(null);
    // Aktif saat kartu melintasi pita tengah layar.
    const inView = useInView(ref, { margin: '-45% 0px -45% 0px' });
    const Icon = ICONS[index % ICONS.length];

    useEffect(() => {
        if (inView) {
            onActive(index);
        }
    }, [inView, index, onActive]);

    return (
        <li
            ref={ref}
            aria-current={active ? 'step' : undefined}
            className={cn(
                'relative rounded-[var(--radius-2xl)] p-7 ring-1 transition-[background-color,opacity,box-shadow] duration-700 ease-[var(--ease-brand-out)] md:p-9',
                active ? 'beam bg-paper-100/[0.07] opacity-100 shadow-[0_30px_80px_-40px_rgb(58_108_245/0.6)] ring-paper-100/15' : 'bg-paper-100/[0.025] opacity-85 ring-paper-100/[0.07] lg:opacity-40',
            )}
        >
            <div className="flex items-center justify-between gap-4">
                <span className={cn('grid h-12 w-12 place-items-center rounded-[var(--radius-lg)] transition-colors duration-700', active ? 'bg-signal-400 text-ink-950' : 'bg-paper-100/[0.08] text-paper-100/70')}>
                    <Icon className="h-5 w-5" aria-hidden="true" />
                </span>
                <span className="num text-xs text-paper-100/50">
                    {t('home.step')} {String(index + 1).padStart(2, '0')} / {String(total).padStart(2, '0')}
                </span>
            </div>
            <h3 className="display mt-8 text-display-md">{step.title}</h3>
            <p className="mt-4 max-w-[52ch] text-body-lg text-paper-100/70">{step.text}</p>
        </li>
    );
}

/**
 * Cara kerja: kolom kiri sticky (judul, nomor tahap besar, progres), kolom kanan kartu tahap.
 * Murni CSS sticky + IntersectionObserver: tanpa pin GSAP, sehingga tidak ada pin-spacer
 * yang bisa salah hitung dan menimpa section lain.
 */
export function ProcessSteps({ eyebrow, title, steps }: { eyebrow: string; title: string; steps: Step[] }) {
    const { reduced } = useMotion();
    const [active, setActive] = useState(0);
    const list = useRef<HTMLOListElement>(null);
    const { scrollYProgress } = useScroll({ target: list, offset: ['start 55%', 'end 55%'] });
    const progress = useSpring(scrollYProgress, { stiffness: 200, damping: 40, restDelta: 0.001 });

    return (
        <section data-tone="dark" data-section="process" className="grain relative overflow-clip bg-ink-950 text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0 overflow-hidden">
                <div className="absolute top-1/4 -left-[20%] h-[60vh] w-[50vw] rounded-full bg-steel-600/30 blur-[120px] aurora" />
            </div>
            <div className="container-site section relative z-[2]">
                <div className="grid gap-x-16 gap-y-12 lg:grid-cols-12">
                    <div className="lg:col-span-5">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+3rem)]">
                            <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                            <SplitReveal text={title} className="display text-display-lg" />
                            <div className="mt-12 hidden items-end gap-5 lg:flex">
                                <span className="num relative block h-[clamp(5rem,10vw,9rem)] overflow-hidden text-[clamp(5rem,10vw,9rem)] leading-none text-signal-400">
                                    <AnimatePresence mode="popLayout" initial={false}>
                                        <m.span
                                            key={active}
                                            className="block"
                                            initial={reduced ? false : { y: '100%' }}
                                            animate={{ y: 0 }}
                                            exit={reduced ? undefined : { y: '-100%' }}
                                            transition={{ duration: 0.6, ease: ease.out }}
                                        >
                                            {String(active + 1).padStart(2, '0')}
                                        </m.span>
                                    </AnimatePresence>
                                </span>
                                <span className="num pb-3 text-sm text-paper-100/50">/ {String(steps.length).padStart(2, '0')}</span>
                            </div>
                            <div className="mt-8 hidden h-1 w-full max-w-sm overflow-hidden rounded-full bg-paper-100/10 lg:block">
                                <m.div className="h-full origin-left rounded-full bg-gradient-to-r from-steel-400 to-signal-400" style={{ scaleX: reduced ? 1 : progress }} />
                            </div>
                            <ol className="mt-6 hidden gap-2 lg:flex" aria-hidden="true">
                                {steps.map((s, i) => (
                                    <li key={s.title} className={cn('rounded-full px-3 py-1 font-mono text-[0.68rem] tracking-[0.08em] uppercase transition-colors duration-500', i === active ? 'bg-paper-100 text-ink-950' : 'bg-paper-100/[0.06] text-paper-100/55')}>
                                        {s.title}
                                    </li>
                                ))}
                            </ol>
                        </div>
                    </div>
                    <ol ref={list} className="space-y-5 lg:col-span-7 lg:space-y-6">
                        {steps.map((s, i) => (
                            <StepCard key={s.title} step={s} index={i} total={steps.length} active={reduced || i === active} onActive={setActive} />
                        ))}
                    </ol>
                </div>
            </div>
        </section>
    );
}

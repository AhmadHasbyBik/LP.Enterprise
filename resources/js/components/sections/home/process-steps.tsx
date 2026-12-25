import { m } from 'framer-motion';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { Chapter } from '@/components/sections/home/chapter';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

interface Step {
    title: string;
    text: string;
}

const ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI'];

/**
 * Cara kerja sebagai tabel buku besar: garis tebal di atas, kolom tahap dipisah garis rambut,
 * dan garis ganda penutup seperti baris total laporan keuangan. Kolom muncul berurutan dari
 * kiri ke kanan saat masuk layar; tanpa sticky, tanpa scroll yang dibajak.
 */
export function ProcessSteps({ chapter, eyebrow, title, steps, section = 'process', id }: { chapter?: number; eyebrow: string; title: string; steps: Step[]; section?: string; id?: string }) {
    const { reduced } = useMotion();
    const t = useT();
    const cols = steps.length >= 4 ? 'lg:grid-cols-4' : steps.length === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-2';

    return (
        <section id={id} data-tone="dark" data-section={section} className="grain relative scroll-mt-24 overflow-hidden bg-ink-950 text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute -top-1/3 left-1/2 h-[70vh] w-[80vw] -translate-x-1/2 rounded-full bg-saka-500/20 blur-[140px]" />
                <div className="ledger-lines absolute inset-0 opacity-20 [mask-image:linear-gradient(to_bottom,transparent,#000_30%,#000_70%,transparent)]" />
            </div>

            <div className="container-site section relative z-[2]">
                <Chapter number={chapter} label={eyebrow} aside={t('home.ledger')} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] mb-[clamp(3rem,6vw,5.5rem)] grid gap-8 lg:grid-cols-12 lg:items-end">
                    <SplitReveal text={title} className="serif-display text-[clamp(2.4rem,1.4rem+3.6vw,5.25rem)] leading-[1] tracking-[-0.04em] lg:col-span-8" />
                </div>

                <div className="relative">
                    <m.span
                        aria-hidden="true"
                        className="block h-[1.5px] origin-left bg-paper-100"
                        initial={reduced ? false : { scaleX: 0 }}
                        whileInView={{ scaleX: 1 }}
                        viewport={{ once: true, amount: 1 }}
                        transition={{ duration: 1.6, ease: ease.out }}
                    />
                    <ol className={cn('grid', cols)}>
                        {steps.map((s, i) => (
                            <m.li
                                key={s.title}
                                initial={reduced ? false : { opacity: 0, y: 24 }}
                                whileInView={{ opacity: 1, y: 0 }}
                                viewport={{ once: true, amount: 0.3 }}
                                transition={{ duration: 0.9, ease: ease.out, delay: 0.15 + i * 0.14 }}
                                className={cn(
                                    'group relative grid grid-cols-[4.5rem_1fr] gap-x-5 border-paper-100/[0.14] py-9 sm:grid-cols-[6rem_1fr] lg:flex lg:flex-col lg:px-8 lg:py-12',
                                    i > 0 && 'border-t lg:border-t-0 lg:border-l',
                                    i === 0 && 'lg:pl-0',
                                    i === steps.length - 1 && 'lg:pr-0',
                                )}
                            >
                                {/* Sorotan kolom saat hover (desktop) */}
                                <span aria-hidden="true" className="pointer-events-none absolute inset-x-0 top-0 hidden h-full origin-top scale-y-0 bg-gradient-to-b from-saka-500/15 to-transparent transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-y-100 lg:block" />
                                <div className="relative flex flex-col gap-3 lg:flex-row lg:items-baseline lg:justify-between">
                                    <span aria-hidden="true" className="serif-italic text-[clamp(3rem,4.4vw,4.75rem)] leading-none text-lime-300">
                                        {ROMAN[i] ?? i + 1}
                                    </span>
                                    <span className="num text-[0.7rem] tracking-[0.04em] text-paper-100/60 uppercase">
                                        {t('home.step')} {String(i + 1).padStart(2, '0')}
                                    </span>
                                </div>
                                <div className="relative lg:mt-14">
                                    <h3 className="serif-display text-[clamp(1.75rem,1.3rem+1.3vw,2.5rem)] leading-[1.05] tracking-[-0.03em]">{s.title}</h3>
                                    <p className="mt-4 text-[0.98rem] leading-[1.7] text-paper-100/70">{s.text}</p>
                                </div>
                            </m.li>
                        ))}
                    </ol>
                    <Reveal y={0} delay={0.4}>
                        <span aria-hidden="true" className="rule-double block text-paper-100/50" />
                    </Reveal>
                </div>
            </div>
        </section>
    );
}

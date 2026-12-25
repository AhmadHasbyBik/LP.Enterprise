import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

/*
 * Blok bangunan bersama halaman dalam Arus: kepala section, panel gelap membulat, panel kaca
 * "pusat kendali", pita angka, dan rute titik henti. Semua mengikuti bahasa visual beranda.
 */

/** Kepala section: eyebrow + judul split-reveal di kiri, teks & aksi di kanan (desktop). */
export function SectionHead({ eyebrow, title, text, action, className, center = false, id }: { eyebrow?: string | null; title: string; text?: ReactNode; action?: ReactNode; className?: string; center?: boolean; id?: string }) {
    if (center) {
        return (
            <div className={cn('mx-auto mb-12 flex max-w-[48rem] flex-col items-center text-center md:mb-16', className)}>
                {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                <SplitReveal id={id} text={title} className="display text-display-lg text-balance" />
                {text && (
                    <Reveal delay={0.15} y={14}>
                        <div className="mt-6 max-w-[52ch] text-[var(--site-muted)]">{text}</div>
                    </Reveal>
                )}
                {action && <div className="mt-6">{action}</div>}
            </div>
        );
    }

    return (
        <div className={cn('mb-12 grid gap-8 md:mb-16 lg:grid-cols-12 lg:items-end', className)}>
            <div className="lg:col-span-7">
                {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                <SplitReveal id={id} text={title} className="display text-display-lg text-balance" />
            </div>
            {(text || action) && (
                <div className="lg:col-span-4 lg:col-start-9">
                    {text && <div className="text-[var(--site-muted)]">{text}</div>}
                    {action && <div className={cn(text && 'mt-5')}>{action}</div>}
                </div>
            )}
        </div>
    );
}

/** Section dengan panel tinta malam membulat (aurora + grid titik), seperti section layanan beranda. */
export function DarkPanel({ children, className, innerClassName, section, id, labelledBy }: { children: ReactNode; className?: string; innerClassName?: string; section?: string; id?: string; labelledBy?: string }) {
    return (
        <section id={id} data-section={section} aria-labelledby={labelledBy} className={cn('relative scroll-mt-24 py-[var(--spacing-section-sm)]', className)}>
            <div className="container-site">
                <div data-tone="dark" className={cn('grain relative overflow-hidden rounded-[clamp(1.75rem,3.5vw,3rem)] bg-ink-950 px-5 py-14 text-paper-100 sm:px-8 md:px-12 md:py-20 lg:px-14 lg:py-24', innerClassName)}>
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="aurora absolute -top-1/4 -left-[10%] h-[70%] w-[55%] rounded-full bg-violet-600/30 blur-[120px]" />
                        <div className="aurora-slow absolute -right-[10%] -bottom-1/4 h-[60%] w-[45%] rounded-full bg-violet-800/50 blur-[120px]" />
                        <div className="absolute inset-0 opacity-40 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.09)_1px,transparent_1.4px)] [background-size:2rem_2rem] [mask-image:linear-gradient(to_bottom,#000,transparent_60%)]" />
                    </div>
                    <div className="relative z-[2]">{children}</div>
                </div>
            </div>
        </section>
    );
}

/** Panel kaca gelap "pusat kendali": bilah atas dengan lampu status, lalu isi. */
export function ControlPanel({ label, right, children, className, beam = true }: { label: ReactNode; right?: ReactNode; children: ReactNode; className?: string; beam?: boolean }) {
    const { reduced, lowEnd } = useMotion();

    return (
        <div className={cn('overflow-hidden rounded-[clamp(1.5rem,3vw,2.5rem)] bg-[linear-gradient(180deg,#1a1430,#0e0a1a)] text-paper-100 shadow-[0_60px_140px_-50px_rgb(84_41_196/0.75)] ring-1 ring-paper-100/10', beam && 'beam', className)}>
            <div className="flex items-center justify-between gap-4 border-b border-paper-100/[0.07] px-5 py-3.5 md:px-7">
                <span className="flex min-w-0 items-center gap-2 font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/60 uppercase">
                    <span aria-hidden="true" className="relative flex h-2 w-2 shrink-0">
                        {!reduced && !lowEnd && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />}
                        <span className="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                    </span>
                    <span className="truncate">{label}</span>
                </span>
                {right && <div className="shrink-0 font-mono text-[0.6rem] tracking-[0.12em] text-paper-100/50 uppercase">{right}</div>}
            </div>
            {children}
        </div>
    );
}

/** Pita angka/fakta di kaki panel: 2 kolom di ponsel, hingga 5 di desktop. */
export function StatRibbon({ items, className }: { items: { label: string; value: ReactNode; accent?: boolean }[]; className?: string }) {
    const cols = items.length === 6 ? 'md:grid-cols-3 lg:grid-cols-6' : items.length >= 5 ? 'md:grid-cols-5' : items.length === 4 ? 'md:grid-cols-4' : items.length === 3 ? 'md:grid-cols-3' : 'md:grid-cols-2';

    return (
        <dl className={cn('grid grid-cols-2 gap-px bg-paper-100/[0.07]', cols, className)}>
            {items.map((s, i) => (
                <div key={s.label + i} className={cn('relative bg-[#120d22] px-5 py-6 md:px-7 md:py-7', items.length % 2 === 1 && i === items.length - 1 && 'col-span-2 md:col-span-1')}>
                    <dt className="flex items-center gap-2 text-[0.8rem] leading-snug text-paper-100/55">
                        <span aria-hidden="true" className={cn('h-1.5 w-1.5 shrink-0 rounded-full', s.accent ? 'bg-cargo-400' : 'bg-violet-400')} />
                        <span className="line-clamp-2">{s.label}</span>
                    </dt>
                    <dd className="mt-3 text-paper-50">{s.value}</dd>
                </div>
            ))}
        </dl>
    );
}

/**
 * Proses sebagai rute titik henti: jalur bergradasi yang tergambar saat terlihat, titik henti
 * bernomor, kartu kaca. Horizontal di desktop, rel vertikal di ponsel. Mengikuti nada section.
 */
export function RouteStops({ steps, className }: { steps: { title: string; text: string }[]; className?: string }) {
    const { reduced } = useMotion();
    const n = steps.length;
    const cols = n >= 4 ? 'lg:grid-cols-4' : n === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-2';

    return (
        <m.div
            className={cn('relative', className)}
            initial={reduced ? false : 'hidden'}
            whileInView="show"
            viewport={{ once: true, amount: 0.25 }}
            variants={{ hidden: {}, show: { transition: { staggerChildren: 0.12 } } }}
        >
            {/* Jalur horizontal (desktop) */}
            <span aria-hidden="true" className="absolute top-[1.375rem] right-[calc(50%/var(--n))] left-[calc(50%/var(--n))] hidden h-[3px] rounded-full bg-[var(--site-line)] lg:block" style={{ ['--n' as string]: Math.min(n, 4) }}>
                <m.span className="block h-full origin-left rounded-full bg-gradient-to-r from-violet-500 to-cargo-400" variants={{ hidden: { scaleX: 0 }, show: { scaleX: 1, transition: { duration: 1.6, ease: ease.out } } }} />
            </span>
            {/* Rel vertikal (ponsel) */}
            <span aria-hidden="true" className="absolute top-4 bottom-4 left-[1.375rem] w-[3px] rounded-full bg-[var(--site-line)] lg:hidden">
                <m.span className="block h-full origin-top rounded-full bg-gradient-to-b from-violet-500 to-cargo-400" variants={{ hidden: { scaleY: 0 }, show: { scaleY: 1, transition: { duration: 1.6, ease: ease.out } } }} />
            </span>
            <ol className={cn('relative grid gap-4 lg:gap-6', cols)}>
                {steps.map((s, i) => (
                    <m.li
                        key={s.title + i}
                        variants={{ hidden: { opacity: 0, y: 24 }, show: { opacity: 1, y: 0, transition: { duration: 0.8, ease: ease.out } } }}
                        className="relative grid grid-cols-[2.75rem_1fr] gap-4 lg:grid-cols-1 lg:grid-rows-[auto_1fr] lg:justify-items-center lg:gap-6"
                    >
                        <span
                            aria-hidden="true"
                            className={cn(
                                'relative z-[1] grid h-11 w-11 place-items-center rounded-full font-mono text-[0.7rem] ring-4 ring-[var(--site-bg)]',
                                i === n - 1 ? 'bg-cargo-400 text-ink-950 shadow-[0_0_0_6px_rgb(255_202_31/0.15),0_10px_30px_-8px_rgb(255_202_31/0.6)]' : 'bg-violet-600 text-paper-50 shadow-[0_10px_30px_-10px_rgb(114_70_232/0.8)]',
                            )}
                        >
                            {String(i + 1).padStart(2, '0')}
                        </span>
                        <div className="h-full w-full rounded-[var(--radius-xl)] bg-paper-50 p-6 shadow-e1 ring-1 ring-ink-950/[0.06] transition-colors duration-500 on-dark:bg-paper-100/[0.04] on-dark:shadow-none on-dark:ring-paper-100/10 on-dark:backdrop-blur-md on-dark:hover:bg-paper-100/[0.08] lg:p-7">
                            <h3 className="font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                {s.title}
                            </h3>
                            <p className="mt-3 text-[0.95rem] leading-relaxed text-[var(--site-muted)]">{s.text}</p>
                        </div>
                    </m.li>
                ))}
            </ol>
        </m.div>
    );
}

/** Chip status kecil bergaya label pelacakan. */
export function StatusChip({ children, tone = 'cargo', className }: { children: ReactNode; tone?: 'cargo' | 'violet' | 'emerald' | 'glass'; className?: string }) {
    const tones = {
        cargo: 'bg-cargo-400 text-ink-950',
        violet: 'bg-violet-500/25 text-violet-100 ring-1 ring-violet-300/35',
        emerald: 'bg-emerald-400/15 text-emerald-300 ring-1 ring-emerald-400/35',
        glass: 'bg-paper-100/[0.07] text-paper-100/80 ring-1 ring-paper-100/12',
    };

    return <span className={cn('inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-mono text-[0.6rem] tracking-[0.12em] whitespace-nowrap uppercase', tones[tone], className)}>{children}</span>;
}

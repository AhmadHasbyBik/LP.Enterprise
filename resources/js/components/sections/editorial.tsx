import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { Chapter } from '@/components/sections/home/chapter';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

/* Kepingan editorial bersama untuk halaman dalam Saka ("laporan tahunan"). */

export const ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
export const roman = (n: number) => ROMAN[n - 1] ?? String(n);
export const pad = (n: number) => String(n).padStart(2, '0');

/** Kata terakhir sebuah judul (tanpa tanda baca) untuk diberi sapuan stabilo lime. */
export const lastWord = (text: string) =>
    text
        .trim()
        .split(/\s+/)
        .pop()
        ?.replace(/[.,:;!?]/g, '') ?? '';

/** Garis rambut yang tergambar dari kiri. `intro` = menunggu preloader (hero), selain itu saat masuk layar. */
export function Rule({ className, delay = 0, strong = false, intro = false }: { className?: string; delay?: number; strong?: boolean; intro?: boolean }) {
    const { reduced, introReady } = useMotion();
    const anim = intro ? { animate: introReady ? { scaleX: 1 } : undefined } : { whileInView: { scaleX: 1 }, viewport: { once: true, amount: 1 } };

    return (
        <m.span
            aria-hidden="true"
            className={cn('block origin-left bg-current', strong ? 'h-[1.5px]' : 'h-px opacity-20', className)}
            initial={reduced ? false : { scaleX: 0 }}
            {...anim}
            transition={{ duration: 1.6, ease: ease.out, delay }}
        />
    );
}

/** Kepala section halaman dalam: kepala bab § + judul serif besar + catatan di kanan (pola yang sama dengan beranda). */
export function SectionHead({ chapter, label, aside, title, children, className, titleClassName }: { chapter?: number; label: string; aside?: ReactNode; title?: string; children?: ReactNode; className?: string; titleClassName?: string }) {
    return (
        <div className={className}>
            <Chapter number={chapter} label={label} aside={aside} />
            {(title || children) && (
                <div className="mt-[clamp(2.25rem,4.5vw,4rem)] mb-[clamp(2.5rem,5vw,4.5rem)] grid gap-8 lg:grid-cols-12 lg:items-end">
                    {title && (
                        <div className="lg:col-span-7">
                            <SplitReveal text={title} className={cn('serif-display text-[clamp(2.25rem,1.3rem+3.2vw,4.75rem)] leading-[1.02] tracking-[-0.04em]', titleClassName)} />
                        </div>
                    )}
                    {children && (
                        <Reveal delay={0.1} className="text-[var(--site-muted)] lg:col-span-4 lg:col-start-9">
                            {children}
                        </Reveal>
                    )}
                </div>
            )}
        </div>
    );
}

/** Pelat gambar berketerangan "Gb. 0X — …" (sudut kecil, bayangan dalam, garis rambut di atas keterangan). */
export function PlateCaption({ index, children, aside, className }: { index: number; children: ReactNode; aside?: ReactNode; className?: string }) {
    const t = useT();

    return (
        <figcaption className={cn('mt-4 flex items-baseline justify-between gap-4 border-t hairline pt-3 font-mono text-[0.7rem] tracking-[0.1em] text-[var(--site-muted)] uppercase', className)}>
            <span>
                {t('home.figure')} {pad(index)} — <span className="text-[var(--site-fg)]">{children}</span>
            </span>
            {aside && <span className="hidden text-right sm:inline">{aside}</span>}
        </figcaption>
    );
}

/**
 * Sampul bab: panel hitam tinta berbingkai foil lime (keluarga visual sampul laporan di beranda),
 * angka Romawi serif miring raksasa, garis ledger, dan judul bab. Dua lembar kertas di belakangnya.
 */
export function SectionCover({ numeral, kicker, label }: { numeral: string; kicker: string; label: string }) {
    const { site } = usePage<SharedProps>().props;
    const { reduced, lowEnd, introReady } = useMotion();
    const still = reduced || lowEnd;

    return (
        <div aria-hidden="true" className="relative mx-auto w-full max-w-[22rem]">
            <span className={cn('absolute inset-0 rounded-[6px] bg-paper-50 shadow-e2 ring-1 ring-ink-950/[0.08] transition-transform delay-500 duration-[1400ms] ease-[var(--ease-saka-out)]', introReady || still ? 'translate-x-3 translate-y-1 rotate-[4deg]' : '')} />
            <span className={cn('absolute inset-0 rounded-[6px] bg-paper-200 shadow-e1 ring-1 ring-ink-950/[0.08] transition-transform delay-[400ms] duration-[1400ms] ease-[var(--ease-saka-out)]', introReady || still ? 'translate-x-1.5 translate-y-0.5 rotate-[1.8deg]' : '')} />
            <m.div
                data-tone="dark"
                initial={still ? false : { opacity: 0, y: 30 }}
                animate={introReady ? { opacity: 1, y: 0 } : undefined}
                transition={{ duration: 1.2, ease: ease.out, delay: 0.25 }}
                className="grain relative flex aspect-[4/5] flex-col overflow-hidden rounded-[6px] bg-[linear-gradient(165deg,var(--color-ink-800)_0%,var(--color-ink-950)_55%,var(--color-saka-950)_100%)] text-paper-100 shadow-[0_50px_90px_-40px_rgb(10_11_8/0.55)]"
            >
                <span className="pointer-events-none absolute inset-3 rounded-[3px] border border-lime-300/25" />
                <span className="pointer-events-none absolute inset-y-3 left-7 w-px bg-lime-300/15" />
                <div className="relative z-[2] flex items-start justify-between gap-4 px-10 pt-8">
                    <span className="font-mono text-[0.6rem] tracking-[0.22em] text-lime-300 uppercase">{site.name}</span>
                    <span className="font-mono text-[0.6rem] tracking-[0.18em] text-paper-100/55 uppercase">{label}</span>
                </div>
                <div className="relative z-[2] flex flex-1 flex-col justify-center px-10">
                    <span className="serif-italic block text-[clamp(5.5rem,9vw,8.5rem)] leading-[0.8] tracking-[-0.04em] text-lime-300">{numeral}</span>
                    <span className="mt-6 block space-y-2.5">
                        {[0.92, 0.7, 0.82, 0.46].map((w, i) => (
                            <m.span
                                key={i}
                                className="block h-px origin-left bg-paper-100/20"
                                style={{ width: `${w * 100}%` }}
                                initial={still ? false : { scaleX: 0 }}
                                animate={introReady ? { scaleX: 1 } : undefined}
                                transition={{ duration: 1.4, ease: ease.out, delay: 0.8 + i * 0.12 }}
                            />
                        ))}
                    </span>
                </div>
                <div className="relative z-[2] px-10 pb-8">
                    <span className="mb-4 block h-px w-full bg-paper-100/15" />
                    <p className="serif-display max-w-[13ch] text-[clamp(1.5rem,1.1rem+1vw,2.1rem)] leading-[1.02] tracking-[-0.03em] text-paper-50">{kicker}</p>
                </div>
            </m.div>
        </div>
    );
}

/** Baris ledger dalam <dl>: label (dt) di kiri, titik penuntun, nilai (dd) rata kanan. */
export function LedgerLine({ label, children, className }: { label: ReactNode; children: ReactNode; className?: string }) {
    return (
        <div className={cn('flex items-baseline border-b hairline py-3.5', className)}>
            <dt className="shrink-0 font-mono text-[0.7rem] tracking-[0.1em] text-[var(--site-muted)] uppercase">{label}</dt>
            <dd className="flex min-w-0 flex-1 items-baseline">
                <span className="leader" aria-hidden="true" />
                <span className="min-w-0 text-right">{children}</span>
            </dd>
        </div>
    );
}

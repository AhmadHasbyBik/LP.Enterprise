import type { ReactNode } from 'react';
import { Breadcrumbs } from '@/components/layout/breadcrumbs';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { cn } from '@/lib/utils';

interface PageHeroProps {
    eyebrow?: string | null;
    /** Pengganti chip eyebrow (mis. meta artikel). */
    kicker?: ReactNode;
    title: string;
    lead?: string | null;
    /** Slot di bawah lead (tombol, chip, pencarian). */
    children?: ReactNode;
    /** Panel kaca gelap yang menjembatani hero gelap ke section terang di bawahnya. */
    panel?: ReactNode;
    /** Beri ruang di bawah agar section berikutnya bisa naik menumpang di tepi hero (margin negatif). */
    overlap?: boolean;
    size?: 'lg' | 'md';
    /** Kelas posisi tepi bawah latar gelap saat ada panel (default: sepertiga bawah panel). */
    bridge?: string;
    className?: string;
}

/**
 * Pembuka halaman dalam bergaya "pusat kendali": latar tinta malam dengan aurora, grid titik,
 * orbit tipis, dan satu jalur rute dengan kiriman yang mengalir; remah roti berupa titik henti,
 * judul di tengah. Opsional: panel kaca yang menjembatani ke section terang (seperti beranda).
 */
export function PageHero({ eyebrow, kicker, title, lead, children, panel, overlap = false, size = 'lg', bridge, className }: PageHeroProps) {
    const { reduced, lowEnd } = useMotion();
    const still = reduced || lowEnd;

    return (
        <section data-tone="dark" className={cn('relative overflow-x-clip text-paper-100', panel && 'pb-[var(--spacing-section-sm)]', className)}>
            <div aria-hidden="true" className={cn('grain pointer-events-none absolute inset-x-0 top-0 overflow-hidden rounded-b-[clamp(2rem,4vw,3.5rem)] bg-ink-950', panel ? (bridge ?? 'bottom-[clamp(7rem,13vw,12rem)]') : 'bottom-0')}>
                <div className="aurora absolute -top-[40%] left-1/2 h-[90%] w-[80vw] -translate-x-1/2 rounded-full bg-violet-600/35 blur-[130px]" />
                <div className="aurora-slow absolute top-[30%] -left-[15%] h-[60%] w-[40vw] rounded-full bg-violet-800/45 blur-[120px]" />
                <div className="aurora-slow absolute top-[10%] -right-[12%] h-[50%] w-[32vw] rounded-full bg-cargo-400/[0.06] blur-[120px]" />
                <div className="absolute inset-0 opacity-60 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.08)_1px,transparent_1.4px)] [background-size:2rem_2rem] [mask-image:radial-gradient(ellipse_at_50%_25%,#000_15%,transparent_75%)]" />
                <svg className="absolute top-[12%] left-1/2 h-[130%] w-[150%] -translate-x-1/2 opacity-[0.1]" viewBox="0 0 1000 600" fill="none" preserveAspectRatio="xMidYMin slice">
                    <ellipse cx="500" cy="420" rx="480" ry="260" stroke="#d0c1ff" />
                    <ellipse cx="500" cy="420" rx="340" ry="180" stroke="#d0c1ff" strokeDasharray="2 8" />
                </svg>
                {/* Satu jalur rute melintang dengan kiriman bercahaya */}
                <svg className="absolute inset-x-0 bottom-[6%] h-[38%] w-full" viewBox="0 0 1440 200" preserveAspectRatio="none" fill="none">
                    <defs>
                        <linearGradient id="hero-strip" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0" stopColor="#8f6cf8" stopOpacity="0" />
                            <stop offset="0.3" stopColor="#8f6cf8" stopOpacity="0.5" />
                            <stop offset="0.75" stopColor="#ffca1f" stopOpacity="0.45" />
                            <stop offset="1" stopColor="#ffca1f" stopOpacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M-20 150 C 220 150, 300 60, 520 70 S 860 170, 1060 120 S 1340 40, 1460 60" stroke="url(#hero-strip)" strokeWidth="1.5" vectorEffect="non-scaling-stroke" />
                    <path d="M-20 185 C 260 180, 420 120, 700 140 S 1200 190, 1460 150" stroke="#d0c1ff" strokeOpacity="0.16" strokeWidth="1" strokeDasharray="2 7" vectorEffect="non-scaling-stroke" />
                    {!still && <path d="M-20 150 C 220 150, 300 60, 520 70 S 860 170, 1060 120 S 1340 40, 1460 60" pathLength={100} stroke="#ffca1f" strokeWidth="2.5" strokeLinecap="round" vectorEffect="non-scaling-stroke" className="route-comet" style={{ animationDuration: '7s' }} />}
                </svg>
            </div>

            <div className={cn('container-site relative z-[2] pt-[calc(var(--header-h)+clamp(2rem,4.5vw,4rem))]', !panel && (overlap ? 'pb-[clamp(7rem,12vw,10rem)]' : 'pb-[clamp(4.5rem,9vw,8rem)]'))}>
                <div className="mx-auto flex max-w-[62rem] flex-col items-center text-center">
                    <Breadcrumbs className="mb-8 md:mb-10" />
                    {kicker ??
                        (eyebrow && (
                            <p className="mb-7 inline-flex items-center gap-2.5 rounded-full bg-paper-100/[0.06] py-1.5 pr-4 pl-1.5 font-mono text-[0.66rem] tracking-[0.14em] text-paper-100/80 uppercase ring-1 ring-paper-100/12 backdrop-blur">
                                <span aria-hidden="true" className="grid h-5 w-5 place-items-center rounded-full bg-cargo-400">
                                    <span className="h-1.5 w-1.5 rounded-full bg-ink-950" />
                                </span>
                                {eyebrow}
                            </p>
                        ))}
                    <SplitReveal
                        text={title}
                        as="h1"
                        trigger="intro"
                        className={cn('display text-balance', size === 'lg' ? 'text-[clamp(2.6rem,1rem+5vw,6.25rem)] leading-[0.95] tracking-[-0.03em]' : 'text-[clamp(2.2rem,1rem+3.4vw,4.5rem)] leading-[1] tracking-[-0.025em]')}
                    />
                    {lead && (
                        <Reveal delay={0.3} y={14}>
                            <p className="mx-auto mt-7 max-w-[54ch] text-body-lg text-paper-100/70">{lead}</p>
                        </Reveal>
                    )}
                    {children && (
                        <Reveal delay={0.4} y={14} className="mt-9 w-full">
                            {children}
                        </Reveal>
                    )}
                </div>

                {panel && (
                    <Reveal delay={0.35} y={36} className="relative mt-[clamp(2.75rem,5vw,4.5rem)]">
                        <div aria-hidden="true" className="aurora pointer-events-none absolute -inset-x-10 -top-12 bottom-1/3 -z-10 rounded-full bg-violet-500/20 blur-3xl" />
                        {panel}
                    </Reveal>
                )}
            </div>
        </section>
    );
}

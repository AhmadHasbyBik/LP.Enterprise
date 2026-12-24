import { usePage } from '@inertiajs/react';
import { m, useScroll, useTransform } from 'framer-motion';
import { useEffect, useRef, useState } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ButtonLink } from '@/components/ui/button';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Metric, SharedProps } from '@/types';

interface HeroContent {
    eyebrow: string;
    headline: string[];
    lead: string;
    primary_cta: string;
    secondary_cta: string;
}

/* Hub jaringan (kode bandara/kota) diposisikan kira-kira seperti peta Nusantara, viewBox 480×300. */
const HUBS: Record<string, [number, number]> = {
    MES: [44, 58],
    JKT: [138, 196],
    SUB: [222, 222],
    DPS: [268, 256],
    BPN: [286, 112],
    UPG: [346, 188],
    SOQ: [446, 120],
};
const ROUTES: [string, string][] = [
    ['MES', 'JKT'],
    ['JKT', 'SUB'],
    ['SUB', 'DPS'],
    ['JKT', 'BPN'],
    ['BPN', 'UPG'],
    ['SUB', 'UPG'],
    ['UPG', 'SOQ'],
];

/** Kurva lembut antar-hub: titik kendali di tengah, digeser tegak lurus 18% panjang rute. */
function routePath([from, to]: [string, string]): string {
    const [x1, y1] = HUBS[from];
    const [x2, y2] = HUBS[to];
    const mx = (x1 + x2) / 2;
    const my = (y1 + y2) / 2;
    const cx = mx + (y1 - y2) * 0.18;
    const cy = my - (x2 - x1) * 0.18;

    return `M${x1} ${y1} Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2} ${y2}`;
}

const SHIPMENTS = [
    { id: 'ARS-2612-0481', from: 'JKT', to: 'SUB', status: 'in_transit', progress: 68 },
    { id: 'ARS-2612-0476', from: 'SUB', to: 'UPG', status: 'at_hub', progress: 42 },
    { id: 'ARS-2612-0459', from: 'MES', to: 'JKT', status: 'delivered', progress: 100 },
] as const;

/** Panel "pusat kendali": peta rute bergerak + daftar kiriman langsung (dekoratif, aria-hidden). */
function ControlTower({ metric }: { metric?: Metric }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const still = reduced || lowEnd;
    // "Langsung": kiriman yang belum tiba bergerak pelan agar panel terasa hidup.
    const [tick, setTick] = useState(0);

    useEffect(() => {
        if (still || !introReady) {
            return;
        }

        const id = window.setInterval(() => setTick((v) => (v + 1) % 8), 2600);

        return () => window.clearInterval(id);
    }, [still, introReady]);

    const live = (p: number) => (p >= 100 ? 100 : Math.min(96, p + tick * 2));

    const statusCls: Record<string, string> = {
        in_transit: 'bg-cargo-400 text-ink-950',
        at_hub: 'bg-ocean-500/25 text-ocean-100 ring-1 ring-ocean-400/40',
        delivered: 'bg-emerald-400/15 text-emerald-300 ring-1 ring-emerald-400/30',
    };

    return (
        <div className="relative" aria-hidden="true">
            {/* Cahaya di belakang panel */}
            <div className="aurora absolute -inset-10 -z-10 rounded-full bg-ocean-500/25 blur-3xl" />

            <m.div
                initial={still ? false : { opacity: 0, y: 28 }}
                animate={introReady ? { opacity: 1, y: 0 } : undefined}
                transition={{ duration: 1, ease: ease.out, delay: 0.35 }}
                className="beam overflow-hidden rounded-[var(--radius-2xl)] bg-ink-900/80 shadow-[0_40px_120px_-40px_rgb(47_59_204/0.65)] ring-1 ring-paper-100/10 backdrop-blur"
            >
                <div className="flex items-center justify-between border-b border-paper-100/[0.08] px-5 py-3.5">
                    <div className="flex items-center gap-2">
                        <span className="h-2.5 w-2.5 rounded-full bg-paper-100/15" />
                        <span className="h-2.5 w-2.5 rounded-full bg-paper-100/15" />
                        <span className="h-2.5 w-2.5 rounded-full bg-paper-100/15" />
                    </div>
                    <span className="hidden font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/55 uppercase sm:inline">{t('home.control_tower')}</span>
                    <span className="flex items-center gap-1.5 font-mono text-[0.65rem] tracking-[0.14em] text-emerald-300 uppercase">
                        <span className="relative flex h-2 w-2">
                            {!still && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />}
                            <span className="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                        </span>
                        {t('home.live')}
                    </span>
                </div>

                {/* Peta rute */}
                <div className="relative aspect-[16/10] bg-[radial-gradient(ellipse_at_60%_40%,rgb(47_59_204/0.35),transparent_65%)]">
                    <div className="absolute inset-0 opacity-60 [background-image:radial-gradient(circle_at_1px_1px,rgb(239_241_246/0.16)_1px,transparent_1.4px)] [background-size:1.25rem_1.25rem]" />
                    <svg viewBox="0 0 480 300" className="absolute inset-0 h-full w-full" fill="none">
                        {ROUTES.map((r, i) => (
                            <m.path
                                key={`r${i}`}
                                id={`hero-route-${i}`}
                                d={routePath(r)}
                                stroke="rgb(194 201 255)"
                                strokeOpacity={0.45}
                                strokeWidth={1.4}
                                strokeDasharray="4 6"
                                initial={still ? false : { pathLength: 0, opacity: 0 }}
                                animate={introReady ? { pathLength: 1, opacity: 1 } : undefined}
                                transition={{ duration: 1.4, ease: ease.out, delay: 0.6 + i * 0.1 }}
                            />
                        ))}
                        {!still &&
                            ROUTES.map((_, i) => (
                                <circle key={`s${i}`} r={3.5} fill="#ffca1f">
                                    <animateMotion dur={`${4.5 + (i % 3) * 1.2}s`} begin={`${1.6 + i * 0.25}s`} repeatCount="indefinite" rotate="auto">
                                        <mpath href={`#hero-route-${i}`} />
                                    </animateMotion>
                                </circle>
                            ))}
                        {Object.entries(HUBS).map(([name, [x, y]], i) => (
                            <m.g
                                key={name}
                                initial={still ? false : { opacity: 0, scale: 0.4 }}
                                animate={introReady ? { opacity: 1, scale: 1 } : undefined}
                                transition={{ duration: 0.5, delay: 1 + i * 0.06 }}
                                style={{ transformOrigin: `${x}px ${y}px` }}
                            >
                                <circle cx={x} cy={y} r={11} fill="#4652e6" fillOpacity={0.35} />
                                <circle cx={x} cy={y} r={4.5} fill="#f9fafc" stroke="#1a2063" strokeWidth={2} />
                                <text x={x + 9} y={y - 9} fill="#eff1f6" fillOpacity={0.7} className="font-mono text-[10px] tracking-[0.08em]">
                                    {name}
                                </text>
                            </m.g>
                        ))}
                    </svg>
                </div>

                {/* Daftar kiriman */}
                <ul className="divide-y divide-paper-100/[0.07] border-t border-paper-100/[0.08]">
                    {SHIPMENTS.map((s, i) => (
                        <m.li
                            key={s.id}
                            initial={still ? false : { opacity: 0, x: 16 }}
                            animate={introReady ? { opacity: 1, x: 0 } : undefined}
                            transition={{ duration: 0.7, ease: ease.out, delay: 1.2 + i * 0.12 }}
                            className="grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-2 px-5 py-3.5"
                        >
                            <div className="flex min-w-0 items-center gap-3">
                                <span className="num hidden text-[0.7rem] text-paper-100/45 sm:inline">{s.id}</span>
                                <span className="font-display text-[0.95rem] font-semibold tracking-tight text-paper-50">
                                    {s.from} <span className="text-paper-100/35">→</span> {s.to}
                                </span>
                            </div>
                            <span className={cn('rounded-full px-2.5 py-1 font-mono text-[0.6rem] tracking-[0.1em] uppercase', statusCls[s.status])}>{t(`home.status.${s.status}`)}</span>
                            <div className="col-span-2 h-1 overflow-hidden rounded-full bg-paper-100/[0.08]">
                                <m.div
                                    className={cn('h-full rounded-full', s.progress === 100 ? 'bg-emerald-400' : 'bg-gradient-to-r from-ocean-400 to-cargo-400')}
                                    initial={still ? false : { width: '6%' }}
                                    animate={introReady ? { width: `${live(s.progress)}%` } : undefined}
                                    transition={{ duration: tick ? 1.6 : 2, ease: ease.out, delay: tick ? 0 : 1.4 + i * 0.15 }}
                                    style={{ width: still ? `${s.progress}%` : undefined }}
                                />
                            </div>
                        </m.li>
                    ))}
                </ul>
            </m.div>

            {metric && (
                <m.div
                    initial={still ? false : { opacity: 0, y: 20, rotate: -2 }}
                    animate={introReady ? { opacity: 1, y: 0, rotate: -3 } : undefined}
                    transition={{ duration: 0.9, ease: ease.out, delay: 1.1 }}
                    className="float-y absolute -top-8 -left-2 rounded-[var(--radius-lg)] bg-cargo-400 px-4 py-3 text-ink-950 shadow-e4 sm:-top-6 sm:-left-4 sm:px-5 sm:py-4 md:-left-10"
                >
                    <Counter value={metric.value} decimals={metric.decimals} prefix={metric.prefix} suffix={metric.suffix} className="text-3xl font-medium" />
                    <p className="mt-1 max-w-[16ch] text-xs leading-snug text-ink-800">{metric.label}</p>
                </m.div>
            )}
        </div>
    );
}

export function Hero({ content, stats }: { content: HeroContent; stats: Metric[] }) {
    const { nav, site } = usePage<SharedProps>().props;
    const { reduced, lowEnd, introReady } = useMotion();
    const video = site.appearance?.hero_video;
    const poster = site.appearance?.hero_poster;
    const section = useRef<HTMLElement>(null);
    const { scrollYProgress } = useScroll({ target: section, offset: ['start start', 'end start'] });
    const panelY = useTransform(scrollYProgress, [0, 1], [0, reduced || lowEnd ? 0 : -90]);
    const copyY = useTransform(scrollYProgress, [0, 1], [0, reduced || lowEnd ? 0 : 50]);
    const lastWord = content.headline[content.headline.length - 1]?.replace(/[.,]/g, '').split(' ').pop() ?? '';

    return (
        <section ref={section} data-tone="dark" data-section="hero" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
            {/* Latar: cahaya samudra, grid titik, dan garis lintang yang memudar ke bawah */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute -top-1/3 right-[-10%] h-[85vh] w-[70vw] rounded-full bg-ocean-600/35 blur-[120px] aurora" />
                <div className="absolute bottom-[-30%] left-[-15%] h-[60vh] w-[50vw] rounded-full bg-ocean-800/40 aurora-slow blur-[120px]" />
                <div className="absolute inset-0 opacity-50 [background-image:radial-gradient(circle_at_1px_1px,rgb(239_241_246/0.09)_1px,transparent_1.4px)] [background-size:2rem_2rem] [mask-image:linear-gradient(to_bottom,#000_30%,transparent_95%)]" />
            </div>

            <div className="container-site relative z-[2] pt-[calc(var(--header-h)+clamp(2.5rem,6vw,5rem))]">
                <div className="grid items-center gap-x-10 gap-y-16 lg:grid-cols-12">
                    <m.div style={{ y: copyY }} className="lg:col-span-7">
                        {/* Eyebrow & lead tidak diberi opacity 0: tampil sejak render pertama agar LCP tidak menunggu animasi. */}
                        <m.p
                            className="mb-8 inline-flex items-center gap-2.5 rounded-full bg-paper-100/[0.06] py-2 pr-4 pl-3 font-mono text-[0.7rem] tracking-[0.12em] text-paper-100/80 uppercase ring-1 ring-paper-100/10"
                            initial={reduced ? false : { y: 10 }}
                            animate={introReady ? { y: 0 } : undefined}
                            transition={{ duration: 0.8, ease: ease.out }}
                        >
                            <span className="relative ml-1 flex h-2 w-2">
                                {!reduced && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-cargo-400 opacity-70" />}
                                <span className="relative inline-flex h-2 w-2 rounded-full bg-cargo-400" />
                            </span>
                            {content.eyebrow}
                        </m.p>
                        <SplitReveal lines={content.headline} as="h1" trigger="intro" delay={0.1} className="display text-[clamp(2.75rem,1.1rem+4.6vw,6rem)] leading-[0.95] tracking-[-0.025em]" emphasis={[lastWord]} />
                        <m.div initial={reduced ? false : { y: 16 }} animate={introReady ? { y: 0 } : undefined} transition={{ duration: 0.9, ease: ease.out, delay: 0.5 }} className="mt-10">
                            <p className="max-w-[46ch] text-body-lg text-paper-100/70">{content.lead}</p>
                            <div className="mt-10 flex flex-wrap gap-3">
                                <ButtonLink href={nav.routes.contact} size="lg" variant="accent" cta="hero">
                                    {content.primary_cta}
                                </ButtonLink>
                                <ButtonLink href={nav.routes['cases.index']} size="lg" variant="outline" icon={false} magnetic={false} cta="hero_secondary" className="text-paper-100">
                                    {content.secondary_cta}
                                </ButtonLink>
                            </div>
                        </m.div>
                    </m.div>
                    <m.div style={{ y: panelY }} className="lg:col-span-5">
                        {video && !reduced && !lowEnd ? (
                            <video className="aspect-[4/5] w-full rounded-[var(--radius-2xl)] object-cover ring-1 ring-paper-100/10" src={video} poster={poster ?? undefined} autoPlay muted loop playsInline preload="none" aria-hidden="true" />
                        ) : poster ? (
                            <img src={poster} alt="" className="aspect-[4/5] w-full rounded-[var(--radius-2xl)] object-cover ring-1 ring-paper-100/10" />
                        ) : (
                            <ControlTower metric={stats[1]} />
                        )}
                    </m.div>
                </div>

                {/* Angka pencapaian menempel di kaki hero */}
                {stats.length > 0 && (
                    <dl className="mt-[clamp(3.5rem,7vw,6rem)] grid grid-cols-2 border-t border-paper-100/10 md:grid-cols-4">
                        {stats.map((s, i) => (
                            <m.div
                                key={s.label}
                                initial={reduced ? false : { opacity: 0, y: 16 }}
                                animate={introReady ? { opacity: 1, y: 0 } : undefined}
                                transition={{ duration: 0.8, ease: ease.out, delay: 0.7 + i * 0.08 }}
                                className={cn('py-8 pr-4 md:py-10', i % 2 === 1 && 'pl-5 md:pl-0', 'md:border-l md:border-paper-100/10 md:pl-8 md:first:border-l-0 md:first:pl-0', i >= 2 && 'border-t border-paper-100/10 md:border-t-0')}
                            >
                                <dt className="sr-only">{s.label}</dt>
                                <dd>
                                    <span aria-hidden="true" className="grow-x mb-5 block h-[2px] w-10 rounded-full bg-gradient-to-r from-cargo-400 to-ocean-400" style={{ animationDelay: `${0.9 + i * 0.12}s` }} />
                                    <Counter value={s.value} decimals={s.decimals} prefix={s.prefix} suffix={s.suffix} className="text-[clamp(1.75rem,3.4vw,3rem)] leading-none text-paper-50" />
                                    <p aria-hidden="true" className="mt-3 max-w-[22ch] text-sm text-paper-100/55">
                                        {s.label}
                                    </p>
                                </dd>
                            </m.div>
                        ))}
                    </dl>
                )}
            </div>
        </section>
    );
}

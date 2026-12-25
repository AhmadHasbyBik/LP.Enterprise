import { usePage } from '@inertiajs/react';
import { m, useScroll, useTransform } from 'framer-motion';
import { useEffect, useState } from 'react';
import { useRef } from 'react';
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

/*
 * Peta jaringan Nusantara versi lebar (viewBox 1200×440). Posisi hub kira-kira mengikuti
 * bujur–lintang kota sebenarnya, sehingga bentuk kepulauan terbaca tanpa menggambar pulau.
 */
const W = 1200;
const H = 440;
const HUBS: Record<string, [number, number, 'major' | 'minor']> = {
    MES: [130, 98, 'major'],
    PDG: [171, 207, 'minor'],
    PLM: [279, 256, 'minor'],
    PNK: [388, 184, 'minor'],
    JKT: [327, 333, 'major'],
    SRG: [415, 352, 'minor'],
    SUB: [471, 359, 'major'],
    DPS: [532, 393, 'minor'],
    BPN: [573, 215, 'major'],
    UPG: [634, 306, 'major'],
    KOE: [736, 412, 'minor'],
    MDC: [766, 146, 'minor'],
    AMQ: [848, 273, 'minor'],
    SOQ: [924, 206, 'major'],
    DJJ: [1120, 244, 'minor'],
};

type Mode = 'road' | 'sea' | 'air';
const ROUTES: { from: string; to: string; mode: Mode; bend?: number }[] = [
    { from: 'JKT', to: 'SRG', mode: 'road', bend: 0.12 },
    { from: 'SRG', to: 'SUB', mode: 'road', bend: 0.12 },
    { from: 'SUB', to: 'DPS', mode: 'road', bend: 0.2 },
    { from: 'PLM', to: 'JKT', mode: 'road', bend: 0.14 },
    { from: 'MES', to: 'PDG', mode: 'road', bend: -0.16 },
    { from: 'PDG', to: 'PLM', mode: 'road', bend: -0.14 },
    { from: 'JKT', to: 'PNK', mode: 'sea', bend: 0.18 },
    { from: 'SUB', to: 'BPN', mode: 'sea', bend: -0.18 },
    { from: 'SUB', to: 'UPG', mode: 'sea', bend: 0.16 },
    { from: 'UPG', to: 'AMQ', mode: 'sea', bend: 0.18 },
    { from: 'AMQ', to: 'SOQ', mode: 'sea', bend: -0.2 },
    { from: 'UPG', to: 'KOE', mode: 'sea', bend: -0.16 },
    { from: 'JKT', to: 'MES', mode: 'air', bend: -0.32 },
    { from: 'JKT', to: 'UPG', mode: 'air', bend: -0.3 },
    { from: 'BPN', to: 'MDC', mode: 'air', bend: -0.28 },
    { from: 'UPG', to: 'DJJ', mode: 'air', bend: -0.3 },
];

function routePath(from: string, to: string, bend = 0.18): string {
    const [x1, y1] = HUBS[from];
    const [x2, y2] = HUBS[to];
    const mx = (x1 + x2) / 2;
    const my = (y1 + y2) / 2;
    const cx = mx + (y1 - y2) * bend;
    const cy = my - (x2 - x1) * bend;

    return `M${x1} ${y1} Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2} ${y2}`;
}

const MODE_STYLE: Record<Mode, { stroke: string; dash?: string; width: number; comet: string; dur: number }> = {
    road: { stroke: 'url(#hero-road)', width: 2, comet: '#ffca1f', dur: 4.2 },
    sea: {
        stroke: 'rgb(177 152 255 / 0.55)',
        dash: '1 7',
        width: 2.2,
        comet: '#d0c1ff',
        dur: 6.5,
    },
    air: {
        stroke: 'rgb(255 202 31 / 0.38)',
        dash: '6 6',
        width: 1.2,
        comet: '#ffe27a',
        dur: 5.2,
    },
};

/* Kartu status yang melayang di atas peta; posisi dalam persen dari kanvas peta. */
const CHIPS = [
    { id: 'ARS-2612-0481', from: 'JKT', to: 'SUB', status: 'in_transit', progress: 68, x: 5, y: 62, align: 'left', delay: 1.4, mx: 25, my: 5, mAlign: 'left' },
    { id: 'ARS-2612-0476', from: 'SUB', to: 'UPG', status: 'at_hub', progress: 42, x: 34, y: 7, align: 'center', delay: 1.6, mx: 50, my: 5, mAlign: 'center' },
    { id: 'ARS-2612-0459', from: 'UPG', to: 'SOQ', status: 'delivered', progress: 100, x: 97, y: 71, align: 'right', delay: 1.8, mx: 75, my: 58, mAlign: 'right' },
] as const;

/** Panorama jaringan langsung: rute tergambar, kiriman mengalir, kartu status melayang (dekoratif). */
function NetworkPanorama() {
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const still = reduced || lowEnd;
    const [tick, setTick] = useState(0);

    useEffect(() => {
        if (still || !introReady) {
            return;
        }

        const id = window.setInterval(() => setTick((v) => (v + 1) % 10), 2400);

        return () => window.clearInterval(id);
    }, [still, introReady]);

    const live = (p: number) => (p >= 100 ? 100 : Math.min(97, p + tick * 2));

    const statusCls: Record<string, string> = {
        in_transit: 'bg-cargo-400 text-ink-950',
        at_hub: 'bg-violet-500/30 text-violet-100 ring-1 ring-violet-300/40',
        delivered: 'bg-emerald-400/15 text-emerald-300 ring-1 ring-emerald-400/35',
    };

    return (
        <div className="relative h-full w-full" aria-hidden="true">
            <svg viewBox={`0 0 ${W} ${H}`} className="absolute inset-0 h-full w-full overflow-visible" fill="none">
                <defs>
                    <linearGradient id="hero-road" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stopColor="#8f6cf8" />
                        <stop offset="1" stopColor="#ffca1f" />
                    </linearGradient>
                    <radialGradient id="hero-hub" cx="0.5" cy="0.5" r="0.5">
                        <stop offset="0" stopColor="#7246e8" stopOpacity="0.55" />
                        <stop offset="1" stopColor="#7246e8" stopOpacity="0" />
                    </radialGradient>
                </defs>

                {/* Lintasan rute (dasar) */}
                {ROUTES.map((r, i) => {
                    const s = MODE_STYLE[r.mode];

                    return (
                        <m.path
                            key={`r${i}`}
                            d={routePath(r.from, r.to, r.bend)}
                            stroke={s.stroke}
                            strokeWidth={s.width}
                            strokeLinecap="round"
                            strokeDasharray={s.dash}
                            initial={still ? false : { pathLength: 0, opacity: 0 }}
                            animate={introReady ? { pathLength: 1, opacity: 1 } : undefined}
                            transition={{
                                duration: 1.4,
                                ease: ease.out,
                                delay: 0.5 + i * 0.06,
                            }}
                        />
                    );
                })}

                {/* Kiriman mengalir: segmen pendek bercahaya yang melintasi rute */}
                {!still &&
                    ROUTES.map((r, i) => {
                        const s = MODE_STYLE[r.mode];

                        return (
                            <path
                                key={`c${i}`}
                                d={routePath(r.from, r.to, r.bend)}
                                pathLength={100}
                                stroke={s.comet}
                                strokeWidth={r.mode === 'air' ? 2 : 3}
                                strokeLinecap="round"
                                className="route-comet"
                                style={{
                                    animationDuration: `${s.dur + (i % 4) * 0.7}s`,
                                    animationDelay: `${1.4 + i * 0.22}s`,
                                }}
                            />
                        );
                    })}

                {/* Hub */}
                {Object.entries(HUBS).map(([name, [x, y, kind]], i) => (
                    <m.g
                        key={name}
                        initial={still ? false : { opacity: 0, scale: 0.4 }}
                        animate={introReady ? { opacity: 1, scale: 1 } : undefined}
                        transition={{
                            duration: 0.6,
                            ease: ease.out,
                            delay: 0.9 + i * 0.05,
                        }}
                        style={{ transformOrigin: `${x}px ${y}px` }}
                    >
                        <circle cx={x} cy={y} r={kind === 'major' ? 26 : 16} fill="url(#hero-hub)" />
                        {kind === 'major' && !still && <circle cx={x} cy={y} r={9} className="hub-pulse" stroke="#b198ff" strokeWidth={1.2} />}
                        <circle cx={x} cy={y} r={kind === 'major' ? 5.5 : 3.5} fill={kind === 'major' ? '#faf9fc' : '#d0c1ff'} stroke="#0e0a1a" strokeWidth={2} />
                        <text x={x + 10} y={y - 10} fill="#f2f0f7" fillOpacity={kind === 'major' ? 0.78 : 0.45} className="font-mono text-[11px] tracking-[0.1em]">
                            {name}
                        </text>
                    </m.g>
                ))}
            </svg>

            {/* Kartu status kiriman */}
            {CHIPS.map((c, i) => (
                <m.div
                    key={c.id}
                    initial={still ? false : { opacity: 0, y: 14, scale: 0.96 }}
                    animate={introReady ? { opacity: 1, y: 0, scale: 1 } : undefined}
                    transition={{
                        duration: 0.9,
                        ease: ease.out,
                        delay: c.delay,
                    }}
                    className={cn(
                        'absolute top-[var(--my)] left-[var(--mx)] z-[2] md:top-[var(--y)] md:left-[var(--x)]',
                        i === 1 && 'hidden md:block',
                        i === 2 && 'hidden sm:block',
                        c.mAlign === 'right' && '-translate-x-full',
                        c.align === 'center' && 'md:-translate-x-1/2',
                        c.align === 'right' && 'md:-translate-x-full',
                    )}
                    style={{ ['--x' as string]: `${c.x}%`, ['--y' as string]: `${c.y}%`, ['--mx' as string]: `${c.mx}%`, ['--my' as string]: `${c.my}%` }}
                >
                    <div
                        className={cn('w-[12.5rem] rounded-2xl bg-ink-900 p-3 sm:w-[15rem] sm:p-3.5 md:w-[16.5rem] shadow-[0_20px_50px_-20px_rgb(0_0_0/0.8)] ring-1 ring-paper-100/12 backdrop-blur-md', !still && 'float-y')}
                        style={
                            !still
                                ? {
                                      animationDelay: `${i * 1.3}s`,
                                      animationDuration: `${6 + i}s`,
                                  }
                                : undefined
                        }
                    >
                        <div className="flex items-center justify-between gap-3">
                            <span className="num text-[0.65rem] whitespace-nowrap text-paper-100/50">{c.id}</span>
                            <span className={cn('rounded-full px-2 py-0.5 font-mono text-[0.58rem] tracking-[0.1em] whitespace-nowrap uppercase', statusCls[c.status])}>{t(`home.status.${c.status}`)}</span>
                        </div>
                        <p className="mt-2 font-display text-[1.05rem] font-semibold tracking-tight text-paper-50">
                            {c.from} <span className="text-paper-100/35">→</span> {c.to}
                        </p>
                        <div className="mt-2.5 h-1 overflow-hidden rounded-full bg-paper-100/10">
                            <m.div
                                className={cn('h-full rounded-full', c.progress === 100 ? 'bg-emerald-400' : 'bg-gradient-to-r from-violet-400 to-cargo-400')}
                                initial={still ? false : { width: '6%' }}
                                animate={introReady ? { width: `${live(c.progress)}%` } : undefined}
                                transition={{
                                    duration: tick ? 1.6 : 2.2,
                                    ease: ease.out,
                                    delay: tick ? 0 : c.delay + 0.2,
                                }}
                                style={{
                                    width: still ? `${c.progress}%` : undefined,
                                }}
                            />
                        </div>
                    </div>
                </m.div>
            ))}
        </div>
    );
}

export function Hero({ content, stats }: { content: HeroContent; stats: Metric[] }) {
    const { nav, site } = usePage<SharedProps>().props;
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const video = site.appearance?.hero_video;
    const poster = site.appearance?.hero_poster;
    const section = useRef<HTMLElement>(null);
    const still = reduced || lowEnd;
    const { scrollYProgress } = useScroll({
        target: section,
        offset: ['start start', 'end start'],
    });
    const copyY = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : 90]);
    const copyFade = useTransform(scrollYProgress, [0, 0.45], [1, still ? 1 : 0.2]);
    const panelY = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -60]);
    const panelScale = useTransform(scrollYProgress, [0, 1], [1, still ? 1 : 1.03]);
    const lastWord = content.headline[content.headline.length - 1]?.replace(/[.,]/g, '').split(' ').pop() ?? '';

    return (
        <section ref={section} data-tone="dark" data-section="hero" className="relative overflow-hidden text-paper-100">
            {/* Latar gelap berhenti di tengah panorama, sehingga panel "menjembatani" ke section terang di bawahnya. */}
            <div aria-hidden="true" className="grain pointer-events-none absolute inset-x-0 top-0 bottom-[clamp(7rem,14vw,13rem)] overflow-hidden rounded-b-[clamp(2rem,4vw,3.5rem)] bg-ink-950">
                <div className="aurora absolute -top-[30%] left-1/2 h-[80vh] w-[80vw] -translate-x-1/2 rounded-full bg-violet-600/40 blur-[140px]" />
                <div className="aurora-slow absolute top-[35%] -left-[15%] h-[55vh] w-[45vw] rounded-full bg-violet-800/50 blur-[120px]" />
                <div className="aurora-slow absolute top-[20%] -right-[12%] h-[45vh] w-[35vw] rounded-full bg-cargo-400/[0.07] blur-[120px]" />
                <div className="absolute inset-0 opacity-60 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.08)_1px,transparent_1.4px)] [background-size:2rem_2rem] [mask-image:radial-gradient(ellipse_at_50%_20%,#000_20%,transparent_75%)]" />
                {/* Garis orbit tipis */}
                <svg className="absolute top-[8%] left-1/2 h-[120%] w-[140%] -translate-x-1/2 opacity-[0.12]" viewBox="0 0 1000 600" fill="none" preserveAspectRatio="xMidYMin slice">
                    <ellipse cx="500" cy="380" rx="480" ry="260" stroke="#d0c1ff" />
                    <ellipse cx="500" cy="380" rx="360" ry="190" stroke="#d0c1ff" strokeDasharray="2 8" />
                    <ellipse cx="500" cy="380" rx="240" ry="120" stroke="#d0c1ff" />
                </svg>
            </div>

            <div className="container-site relative z-[2] pt-[calc(var(--header-h)+clamp(2.5rem,5vw,4.5rem))]">
                <m.div style={{ y: copyY, opacity: copyFade }} className="mx-auto flex max-w-[64rem] flex-col items-center text-center">
                    {/* Eyebrow & lead tidak diberi opacity 0: tampil sejak render pertama agar LCP tidak menunggu animasi. */}
                    <m.p
                        className="mb-8 inline-flex items-center gap-2.5 rounded-full bg-paper-100/[0.06] py-2 pr-4 pl-2 font-mono text-[0.68rem] tracking-[0.12em] text-paper-100/80 uppercase ring-1 ring-paper-100/12 backdrop-blur"
                        initial={reduced ? false : { y: 10 }}
                        animate={introReady ? { y: 0 } : undefined}
                        transition={{ duration: 0.8, ease: ease.out }}
                    >
                        <span className="inline-flex items-center gap-1.5 rounded-full bg-cargo-400 px-2 py-0.5 text-ink-950">
                            <span className="relative flex h-1.5 w-1.5">
                                {!reduced && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-ink-950 opacity-50" />}
                                <span className="relative inline-flex h-1.5 w-1.5 rounded-full bg-ink-950" />
                            </span>
                            {t('home.live')}
                        </span>
                        {content.eyebrow}
                    </m.p>
                    <SplitReveal lines={content.headline} as="h1" trigger="intro" delay={0.1} className="display text-[clamp(2.9rem,1rem+5.4vw,7rem)] leading-[0.92] tracking-[-0.03em] text-balance" emphasis={[lastWord]} />
                    <m.div
                        initial={reduced ? false : { y: 16 }}
                        animate={introReady ? { y: 0 } : undefined}
                        transition={{
                            duration: 0.9,
                            ease: ease.out,
                            delay: 0.5,
                        }}
                        className="mt-8 flex flex-col items-center md:mt-10"
                    >
                        <p className="max-w-[52ch] text-body-lg text-paper-100/70">{content.lead}</p>
                        <div className="mt-9 flex flex-wrap justify-center gap-3">
                            <ButtonLink href={nav.routes.contact} size="lg" variant="accent" cta="hero">
                                {content.primary_cta}
                            </ButtonLink>
                            <ButtonLink href={nav.routes['cases.index']} size="lg" variant="outline" icon={false} magnetic={false} cta="hero_secondary" className="text-paper-100 backdrop-blur">
                                {content.secondary_cta}
                            </ButtonLink>
                        </div>
                    </m.div>
                </m.div>

                {/* Panorama jaringan + pita angka langsung */}
                <m.div
                    style={{ y: panelY, scale: panelScale }}
                    initial={reduced ? false : { opacity: 0, y: 40 }}
                    animate={introReady ? { opacity: 1, y: 0 } : undefined}
                    transition={{ duration: 1.1, ease: ease.out, delay: 0.35 }}
                    className="relative mt-[clamp(3rem,5vw,4.5rem)]"
                >
                    <div aria-hidden="true" className="aurora pointer-events-none absolute -inset-x-10 -top-16 bottom-1/3 -z-10 rounded-full bg-violet-500/25 blur-3xl" />
                    <div className="beam overflow-hidden rounded-[clamp(1.5rem,3vw,2.5rem)] bg-[linear-gradient(180deg,#1a1430,#0e0a1a)] shadow-[0_60px_140px_-50px_rgb(84_41_196/0.75)] ring-1 ring-paper-100/10 backdrop-blur-xl">
                        {/* Bilah atas panel */}
                        <div className="flex items-center justify-between gap-4 border-b border-paper-100/[0.07] px-5 py-3.5 md:px-7">
                            <span className="flex items-center gap-2 font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/60 uppercase">
                                <span className="relative flex h-2 w-2">
                                    {!still && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />}
                                    <span className="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                                </span>
                                {t('home.control_tower')}
                            </span>
                            <ul className="flex items-center gap-4 font-mono text-[0.6rem] tracking-[0.12em] text-paper-100/50 uppercase" aria-hidden="true">
                                <li className="flex items-center gap-1.5">
                                    <span className="h-[2px] w-4 rounded-full bg-gradient-to-r from-violet-400 to-cargo-400" />
                                    {t('home.modes.road')}
                                </li>
                                <li className="flex items-center gap-1.5">
                                    <span className="w-4 border-t-2 border-dotted border-violet-300/70" />
                                    {t('home.modes.sea')}
                                </li>
                                <li className="hidden items-center gap-1.5 sm:flex">
                                    <span className="w-4 border-t border-dashed border-cargo-400/70" />
                                    {t('home.modes.air')}
                                </li>
                            </ul>
                        </div>

                        {/* Kanvas peta: di ponsel diperlebar dan dipusatkan agar hub tetap terbaca. */}
                        <div className="relative overflow-hidden bg-[radial-gradient(ellipse_at_50%_60%,rgb(84_41_196/0.32),transparent_70%)]">
                            <div className="absolute inset-0 opacity-50 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.14)_1px,transparent_1.4px)] [background-size:1.25rem_1.25rem]" />
                            {video && !still ? (
                                <video className="aspect-[16/9] w-full object-cover md:aspect-[1200/440]" src={video} poster={poster ?? undefined} autoPlay muted loop playsInline preload="none" aria-hidden="true" />
                            ) : poster ? (
                                <img src={poster} alt="" className="aspect-[16/9] w-full object-cover md:aspect-[1200/440]" />
                            ) : (
                                <div className="relative -mx-[45%] aspect-[1200/440] md:mx-0">
                                    <NetworkPanorama />
                                </div>
                            )}
                        </div>

                        {/* Pita angka */}
                        {stats.length > 0 && (
                            <dl className="grid grid-cols-2 border-t border-paper-100/[0.07] md:grid-cols-4">
                                {stats.map((s, i) => (
                                    <div key={s.label} className={cn('relative px-5 py-6 md:px-7 md:py-7', i % 2 === 1 && 'border-l border-paper-100/[0.07]', i >= 2 && 'border-t border-paper-100/[0.07] md:border-t-0', i === 2 && 'md:border-l')}>
                                        <dt className="flex items-center gap-2 text-[0.8rem] leading-snug text-paper-100/55">
                                            <span aria-hidden="true" className={cn('h-1.5 w-1.5 shrink-0 rounded-full', i === 1 ? 'bg-cargo-400' : 'bg-violet-400')} />
                                            <span className="line-clamp-2">{s.label}</span>
                                        </dt>
                                        <dd className="mt-3">
                                            <Counter value={s.value} decimals={s.decimals} prefix={s.prefix} suffix={s.suffix} className="text-[clamp(1.6rem,2.8vw,2.6rem)] leading-none text-paper-50" />
                                        </dd>
                                    </div>
                                ))}
                            </dl>
                        )}
                    </div>
                </m.div>
            </div>
        </section>
    );
}

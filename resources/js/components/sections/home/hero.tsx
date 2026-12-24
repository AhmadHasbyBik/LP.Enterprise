import { usePage } from '@inertiajs/react';
import { m, useScroll, useTransform } from 'framer-motion';
import { useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ButtonLink } from '@/components/ui/button';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { scrollToTarget } from '@/lib/smooth-scroll';
import type { Metric, SharedProps } from '@/types';
import { Counter } from '@/components/motion/counter';

interface HeroContent {
    eyebrow: string;
    headline: string[];
    lead: string;
    primary_cta: string;
    secondary_cta: string;
}

const HUBS: Record<string, [number, number]> = {
    MES: [92, 196],
    JKT: [112, 330],
    SUB: [232, 372],
    BPN: [292, 206],
    UPG: [334, 302],
    DPS: [262, 432],
};
const ROUTES: [string, string, string][] = [
    ['MES', 'JKT', 'Q50 260'],
    ['JKT', 'SUB', 'Q170 300'],
    ['SUB', 'UPG', 'Q300 360'],
    ['JKT', 'BPN', 'Q170 220'],
    ['BPN', 'UPG', 'Q336 240'],
    ['SUB', 'DPS', 'Q268 400'],
];
const routePath = ([from, to, q]: [string, string, string]) => `M${HUBS[from][0]} ${HUBS[from][1]} ${q} ${HUBS[to][0]} ${HUBS[to][1]}`;

/** Peta jaringan rute: jalur tergambar, kiriman bergerak antar-hub, kartu pelacakan melayang (parallax 2 lapis). */
function RouteVisual({ metric }: { metric?: Metric }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const ref = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start start', 'end start'] });
    const still = reduced || lowEnd;
    const mid = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -80]);
    const front = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -190]);

    return (
        <div ref={ref} className="relative h-full min-h-[22rem] w-full overflow-hidden rounded-[var(--radius-lg)] bg-ocean-700 text-paper-50" aria-hidden="true">
            <div className="absolute inset-0 opacity-70 [background-image:radial-gradient(circle_at_1px_1px,rgb(239_241_246/0.22)_1.2px,transparent_1.6px)] [background-size:1.4rem_1.4rem]" />
            <m.svg style={{ y: mid }} viewBox="0 0 400 560" preserveAspectRatio="xMidYMid meet" className="absolute inset-0 h-full w-full" fill="none">
                {ROUTES.map((r, i) => (
                    <m.path
                        key={`r${i}`}
                        id={`hero-route-${i}`}
                        d={routePath(r)}
                        stroke="currentColor"
                        strokeOpacity={0.4}
                        strokeWidth={1.6}
                        strokeDasharray="5 6"
                        initial={still ? false : { pathLength: 0, opacity: 0 }}
                        animate={introReady ? { pathLength: 1, opacity: 1 } : undefined}
                        transition={{ duration: 1.2, ease: ease.out, delay: 0.3 + i * 0.12 }}
                    />
                ))}
                {!still &&
                    ROUTES.map((_, i) => (
                        <circle key={`s${i}`} r={4.5} className="fill-cargo-400">
                            <animateMotion dur={`${5 + i * 0.9}s`} begin={`${1.4 + i * 0.3}s`} repeatCount="indefinite" rotate="auto">
                                <mpath href={`#hero-route-${i}`} />
                            </animateMotion>
                        </circle>
                    ))}
                {Object.entries(HUBS).map(([name, [x, y]], i) => (
                    <m.g key={name} initial={still ? false : { opacity: 0, scale: 0.4 }} animate={introReady ? { opacity: 1, scale: 1 } : undefined} transition={{ duration: 0.5, delay: 0.9 + i * 0.07 }} style={{ transformOrigin: `${x}px ${y}px` }}>
                        <circle cx={x} cy={y} r={14} className="fill-ocean-500" fillOpacity={0.45} />
                        <circle cx={x} cy={y} r={6} className="fill-paper-50 stroke-ocean-900" strokeWidth={2.5} />
                        <text x={x + 14} y={y - 12} className="fill-current font-mono text-[11px] tracking-[0.06em]" fillOpacity={0.75}>
                            {name}
                        </text>
                    </m.g>
                ))}
            </m.svg>
            <m.div
                style={{ y: front }}
                initial={still ? false : { opacity: 0, y: 24 }}
                animate={introReady ? { opacity: 1 } : undefined}
                transition={{ duration: 0.9, delay: 1.3 }}
                className="absolute right-4 bottom-4 left-4 rounded-[var(--radius-md)] bg-paper-50 p-4 text-ink-950 shadow-e3"
            >
                <div className="flex items-center justify-between gap-3 font-mono text-[0.65rem] tracking-[0.08em] text-stone-600 uppercase">
                    <span>ARS-2612-0481</span>
                    <span className="rounded-full bg-cargo-400 px-2 py-0.5 text-ink-950">{t('common.in_transit')}</span>
                </div>
                <div className="mt-3 flex items-center gap-3 font-display text-lg font-semibold">
                    <span>JKT</span>
                    <span className="route-dash h-[3px] flex-1" />
                    <span>SUB</span>
                </div>
                <div className="mt-3 h-1.5 overflow-hidden rounded-full bg-paper-200">
                    <m.div className="h-full rounded-full bg-ocean-600" initial={still ? false : { width: '8%' }} animate={introReady ? { width: '68%' } : undefined} transition={{ duration: 2.2, ease: ease.out, delay: 1.6 }} style={{ width: still ? '68%' : undefined }} />
                </div>
            </m.div>
            {metric && (
                <m.div
                    style={{ y: front }}
                    initial={still ? false : { opacity: 0, y: 20 }}
                    animate={introReady ? { opacity: 1 } : undefined}
                    transition={{ duration: 0.9, delay: 1.1 }}
                    className="absolute top-4 left-4 rounded-[var(--radius-md)] bg-cargo-400 px-5 py-4 text-ink-950 shadow-e3"
                >
                    <Counter value={metric.value} decimals={metric.decimals} prefix={metric.prefix} suffix={metric.suffix} className="text-3xl font-medium" />
                    <p className="mt-1 max-w-[18ch] text-xs text-ink-800">{metric.label}</p>
                </m.div>
            )}
        </div>
    );
}

export function Hero({ content, metric }: { content: HeroContent; metric?: Metric }) {
    const { nav, site } = usePage<SharedProps>().props;
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const video = site.appearance?.hero_video;
    const poster = site.appearance?.hero_poster;

    return (
        <section data-section="hero" className="grain relative flex min-h-[100svh] flex-col overflow-hidden pt-[var(--header-h)]">
            {/* Garis lintang-bujur peta yang tergambar dari kiri ke kanan & atas ke bawah */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                {Array.from({ length: 7 }, (_, i) => (
                    <m.span
                        key={`v${i}`}
                        className="absolute top-0 h-full w-px origin-top bg-ink-950/[0.06]"
                        style={{ left: `${8 + i * 14}%` }}
                        initial={reduced ? false : { scaleY: 0 }}
                        animate={introReady ? { scaleY: 1 } : undefined}
                        transition={{ duration: 1.8, ease: ease.out, delay: 0.2 + i * 0.05 }}
                    />
                ))}
                {Array.from({ length: 9 }, (_, i) => (
                    <m.span
                        key={i}
                        className="absolute left-0 h-px w-full origin-left bg-ink-950/10"
                        style={{ top: `${12 + i * 10}%` }}
                        initial={reduced ? false : { scaleX: 0 }}
                        animate={introReady ? { scaleX: 1 } : undefined}
                        transition={{ duration: 1.6, ease: ease.out, delay: i * 0.05 }}
                    />
                ))}
            </div>

            <div className="container-site relative z-[2] grid flex-1 grid-cols-1 items-end gap-10 pt-10 pb-12 md:grid-cols-12 md:pb-16">
                <div className="md:col-span-8 lg:col-span-8">
                    {/* Eyebrow & lead tidak diberi opacity 0: tampil sejak render pertama agar LCP tidak menunggu animasi pembuka. */}
                    <m.p className="eyebrow eyebrow-dot mb-8" initial={reduced ? false : { y: 10 }} animate={introReady ? { y: 0 } : undefined} transition={{ duration: 0.8, ease: ease.out }}>
                        {content.eyebrow}
                    </m.p>
                    <SplitReveal lines={content.headline} as="h1" trigger="intro" delay={0.1} className="display text-display-2xl" emphasis={[content.headline[content.headline.length - 1]?.replace(/[.,]/g, '').split(' ').pop() ?? '']} />
                    <m.div initial={reduced ? false : { y: 16 }} animate={introReady ? { y: 0 } : undefined} transition={{ duration: 0.9, ease: ease.out, delay: 0.5 }} className="mt-10 flex flex-col gap-8">
                        <p className="max-w-[44ch] text-body-lg text-stone-700">{content.lead}</p>
                        <div className="flex flex-wrap gap-3">
                            <ButtonLink href={nav.routes.contact} size="lg" cta="hero">
                                {content.primary_cta}
                            </ButtonLink>
                            <ButtonLink href={nav.routes['cases.index']} size="lg" variant="outline" icon={false} magnetic={false} cta="hero_secondary">
                                {content.secondary_cta}
                            </ButtonLink>
                        </div>
                    </m.div>
                </div>
                <div className="relative h-[42vh] md:col-span-4 md:h-[68vh]">
                    {video && !reduced && !lowEnd ? (
                        <video className="h-full w-full rounded-[var(--radius-md)] object-cover" src={video} poster={poster ?? undefined} autoPlay muted loop playsInline preload="none" aria-hidden="true" />
                    ) : poster ? (
                        <img src={poster} alt="" className="h-full w-full rounded-[var(--radius-md)] object-cover" />
                    ) : (
                        <RouteVisual metric={metric} />
                    )}
                </div>
            </div>

            <div className="container-site relative z-[2] flex items-center justify-between border-t hairline py-5 font-mono text-xs text-stone-600">
                <button type="button" onClick={() => scrollToTarget('#intro', -40)} className="group flex items-center gap-3 uppercase tracking-[0.14em]">
                    <span className="relative block h-9 w-5 rounded-full border border-current/40">
                        <span className="absolute top-1.5 left-1/2 h-2 w-px -translate-x-1/2 bg-current motion-safe:animate-[scrollcue_1.8s_var(--ease-brand-in-out)_infinite]" />
                    </span>
                    {t('common.scroll')}
                </button>
                <span className="hidden sm:block">{site.tagline}</span>
                <span className="num">{site.company}</span>
            </div>
        </section>
    );
}

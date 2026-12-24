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

const COLS = [48, 152, 256, 352];
const LEVELS = [560, 468, 376, 284, 192, 112];

/** Gambar kerja rangka gedung bertingkat yang tergambar lantai demi lantai (parallax 2 lapis) — visual hero tanpa foto stok. */
function FrameVisual({ metric }: { metric?: Metric }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const ref = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start start', 'end start'] });
    const still = reduced || lowEnd;
    const mid = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -90]);
    const front = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -200]);
    const draw = (delay: number, duration = 0.9) => ({
        initial: still ? false : { pathLength: 0, opacity: 0 },
        animate: introReady ? { pathLength: 1, opacity: 1 } : undefined,
        transition: { pathLength: { duration, ease: ease.out, delay }, opacity: { duration: 0.01, delay } },
    });
    const top = LEVELS[LEVELS.length - 1];

    return (
        <div ref={ref} className="relative h-full min-h-[22rem] w-full overflow-hidden rounded-[var(--radius-md)] bg-steel-900 text-paper-100" aria-hidden="true">
            <div className="grid-lines absolute inset-0 opacity-60" />
            <m.svg style={{ y: mid }} viewBox="0 0 400 600" preserveAspectRatio="xMidYMax meet" className="absolute inset-x-0 bottom-0 h-[92%] w-full" fill="none">
                {/* tanah & pondasi */}
                <m.path d="M16 560H384" stroke="currentColor" strokeOpacity={0.5} strokeWidth={1.5} {...draw(0.1, 0.7)} />
                {COLS.map((x, i) => (
                    <m.path key={`c${x}`} d={`M${x} 560V${top}`} stroke="currentColor" strokeWidth={4} {...draw(0.2 + i * 0.06, 1.1)} />
                ))}
                {LEVELS.slice(1).map((y, i) => (
                    <m.path key={`b${y}`} d={`M${COLS[0]} ${y}H${COLS[COLS.length - 1]}`} stroke="currentColor" strokeWidth={3} {...draw(0.55 + i * 0.12, 0.7)} />
                ))}
                {/* pengaku silang di bentang tengah */}
                {LEVELS.slice(0, -1).map((y, i) =>
                    i % 2 === 0 ? (
                        <m.path
                            key={`x${y}`}
                            d={`M${COLS[1]} ${y}L${COLS[2]} ${LEVELS[i + 1]}M${COLS[2]} ${y}L${COLS[1]} ${LEVELS[i + 1]}`}
                            stroke="var(--color-signal-400)"
                            strokeWidth={2}
                            {...draw(1.1 + i * 0.1, 0.6)}
                        />
                    ) : null,
                )}
                {/* garis ukur */}
                <m.path d={`M22 560V${top}M16 560h12M16 ${top}h12`} stroke="currentColor" strokeOpacity={0.45} strokeWidth={1} {...draw(1.3, 0.8)} />
                <m.text
                    x={30}
                    y={(560 + top) / 2}
                    transform={`rotate(-90 30 ${(560 + top) / 2})`}
                    className="fill-current font-mono text-[11px] tracking-[0.1em]"
                    fillOpacity={0.55}
                    initial={still ? false : { opacity: 0 }}
                    animate={introReady ? { opacity: 1 } : undefined}
                    transition={{ delay: 1.8 }}
                >
                    +22.400
                </m.text>
                {LEVELS.slice(1).map((y, i) => (
                    <m.circle
                        key={`n${y}`}
                        cx={COLS[1]}
                        cy={y}
                        r={4}
                        className="fill-steel-900 stroke-signal-300"
                        strokeWidth={2}
                        initial={still ? false : { scale: 0 }}
                        animate={introReady ? { scale: 1 } : undefined}
                        transition={{ delay: 1.4 + i * 0.08, duration: 0.4 }}
                    />
                ))}
            </m.svg>
            <span className="absolute top-4 right-4 font-mono text-[0.65rem] tracking-[0.16em] text-paper-100/50 uppercase">GK-01 · Potongan A</span>
            {metric && (
                <m.div
                    style={{ y: front }}
                    initial={still ? false : { opacity: 0, y: 20 }}
                    animate={introReady ? { opacity: 1 } : undefined}
                    transition={{ duration: 0.9, delay: 1.1 }}
                    className="absolute top-[8%] left-4 rounded-[var(--radius-sm)] bg-paper-50 px-5 py-4 text-ink-950 shadow-e3"
                >
                    <Counter value={metric.value} decimals={metric.decimals} prefix={metric.prefix} suffix={metric.suffix} className="text-3xl font-medium" />
                    <p className="mt-1 max-w-[18ch] text-xs text-stone-600">{metric.label}</p>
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
            {/* Grid kertas gambar yang tergambar dari kiri ke kanan & atas ke bawah */}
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
                        <FrameVisual metric={metric} />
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

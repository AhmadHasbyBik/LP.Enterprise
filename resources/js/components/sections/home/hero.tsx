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

/** Komposisi tiang berlapis (parallax 3 lapis) — visual hero tanpa foto stok. */
function PillarVisual({ metric }: { metric?: Metric }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const ref = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start start', 'end start'] });
    const still = reduced || lowEnd;
    const back = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -60]);
    const mid = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -140]);
    const front = useTransform(scrollYProgress, [0, 1], [0, still ? 0 : -240]);
    const pillars = [
        { h: 58, layer: back, tone: 'bg-saka-600', d: 0 },
        { h: 82, layer: mid, tone: 'bg-saka-800', d: 0.08 },
        { h: 100, layer: front, tone: 'bg-vermilion-500', d: 0.16 },
        { h: 70, layer: mid, tone: 'bg-ink-950', d: 0.24 },
        { h: 44, layer: back, tone: 'bg-saka-500', d: 0.32 },
    ];

    return (
        <div ref={ref} className="relative h-full min-h-[22rem] w-full" aria-hidden="true">
            <div className="absolute inset-0 flex items-end justify-between gap-[4%]">
                {pillars.map((p, i) => (
                    <m.div key={i} style={{ y: p.layer }} className="relative flex h-full flex-1 items-end">
                        <m.div
                            className={`relative w-full origin-bottom ${p.tone}`}
                            style={{ height: `${p.h}%` }}
                            initial={still ? false : { scaleY: 0 }}
                            animate={introReady ? { scaleY: 1 } : undefined}
                            transition={{ duration: 1.4, ease: ease.out, delay: 0.25 + p.d }}
                        >
                            <span className="absolute -top-3 -left-[14%] h-3 w-[128%] bg-inherit brightness-110" />
                        </m.div>
                    </m.div>
                ))}
            </div>
            {metric && (
                <m.div
                    style={{ y: front }}
                    initial={still ? false : { opacity: 0, y: 20 }}
                    animate={introReady ? { opacity: 1 } : undefined}
                    transition={{ duration: 0.9, delay: 1.1 }}
                    className="absolute top-[8%] left-0 rounded-[var(--radius-sm)] bg-paper-50 px-5 py-4 text-ink-950 shadow-e3"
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
            {/* Garis ledger yang tergambar dari kiri ke kanan */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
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
                        <PillarVisual metric={metric} />
                    )}
                </div>
            </div>

            <div className="container-site relative z-[2] flex items-center justify-between border-t hairline py-5 font-mono text-xs text-stone-600">
                <button type="button" onClick={() => scrollToTarget('#intro', -40)} className="group flex items-center gap-3 uppercase tracking-[0.14em]">
                    <span className="relative block h-9 w-5 rounded-full border border-current/40">
                        <span className="absolute top-1.5 left-1/2 h-2 w-px -translate-x-1/2 bg-current motion-safe:animate-[scrollcue_1.8s_var(--ease-saka-in-out)_infinite]" />
                    </span>
                    {t('common.scroll')}
                </button>
                <span className="hidden sm:block">{site.tagline}</span>
                <span className="num">{site.company}</span>
            </div>
        </section>
    );
}

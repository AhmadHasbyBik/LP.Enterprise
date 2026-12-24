import { usePage } from '@inertiajs/react';
import { m, useScroll, useTransform } from 'framer-motion';
import { useEffect, useRef, useState } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ButtonLink } from '@/components/ui/button';
import { useT, useTRaw } from '@/lib/i18n';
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

/* Gambar kerja potongan gedung (viewBox 480×300): kolom, balok lantai, pengaku silang, dan crane menara. */
const GROUND = 270;
const COLS = [52, 142, 232, 322];
const LEVELS = [270, 222, 174, 126, 78];

const PROJECTS = [
    { id: 'PRJ-2614', status: 'on_track', progress: 72 },
    { id: 'PRJ-2609', status: 'review', progress: 38 },
    { id: 'PRJ-2531', status: 'handed_over', progress: 100 },
] as const;

/** Rangka gedung yang tergambar lantai demi lantai, lantai bawah sudah dicor, crane menara di sisi kanan. */
function FrameDrawing({ still, introReady }: { still: boolean; introReady: boolean }) {
    const draw = (delay: number, duration = 0.9) => ({
        initial: still ? false : { pathLength: 0, opacity: 0 },
        animate: introReady ? { pathLength: 1, opacity: 1 } : undefined,
        transition: { pathLength: { duration, ease: ease.out, delay }, opacity: { duration: 0.01, delay } },
    });
    const top = LEVELS[LEVELS.length - 1];
    const left = COLS[0];
    const right = COLS[COLS.length - 1];

    return (
        <svg viewBox="0 0 480 300" className="absolute inset-0 h-full w-full text-paper-100" fill="none">
            {/* lantai yang sudah dicor */}
            {LEVELS.slice(0, 2).map((y, i) => (
                <m.rect
                    key={`f${y}`}
                    x={left}
                    y={LEVELS[i + 1]}
                    width={right - left}
                    height={y - LEVELS[i + 1]}
                    fill="#3a6cf5"
                    fillOpacity={0.28}
                    initial={still ? false : { opacity: 0 }}
                    animate={introReady ? { opacity: 1 } : undefined}
                    transition={{ delay: 1.5 + i * 0.15, duration: 0.6 }}
                />
            ))}
            <m.path d={`M16 ${GROUND}H464`} stroke="currentColor" strokeOpacity={0.5} strokeWidth={1.5} {...draw(0.1, 0.7)} />
            {COLS.map((x, i) => (
                <m.path key={`c${x}`} d={`M${x} ${GROUND}V${top}`} stroke="currentColor" strokeWidth={3.5} {...draw(0.2 + i * 0.06, 1.1)} />
            ))}
            {LEVELS.slice(1).map((y, i) => (
                <m.path key={`b${y}`} d={`M${left} ${y}H${right}`} stroke="currentColor" strokeWidth={2.5} {...draw(0.55 + i * 0.12, 0.7)} />
            ))}
            {/* pengaku silang di bentang tengah */}
            {LEVELS.slice(0, -1).map((y, i) =>
                i % 2 === 0 ? (
                    <m.path key={`x${y}`} d={`M${COLS[1]} ${y}L${COLS[2]} ${LEVELS[i + 1]}M${COLS[2]} ${y}L${COLS[1]} ${LEVELS[i + 1]}`} stroke="#ff7f3a" strokeWidth={1.8} {...draw(1.1 + i * 0.1, 0.6)} />
                ) : null,
            )}
            {/* garis ukur */}
            <m.path d={`M24 ${GROUND}V${top}M18 ${GROUND}h12M18 ${top}h12`} stroke="currentColor" strokeOpacity={0.45} strokeWidth={1} {...draw(1.3, 0.8)} />
            <m.text
                x={34}
                y={(GROUND + top) / 2}
                transform={`rotate(-90 34 ${(GROUND + top) / 2})`}
                className="fill-current font-mono text-[10px] tracking-[0.1em]"
                fillOpacity={0.55}
                textAnchor="middle"
                initial={still ? false : { opacity: 0 }}
                animate={introReady ? { opacity: 1 } : undefined}
                transition={{ delay: 1.8 }}
            >
                +22.400
            </m.text>
            {/* crane menara */}
            <m.path d={`M418 ${GROUND}V36`} stroke="currentColor" strokeOpacity={0.85} strokeWidth={3} {...draw(0.4, 1)} />
            <m.path d="M418 36L466 40M418 36L296 42" stroke="currentColor" strokeOpacity={0.85} strokeWidth={2} {...draw(1, 0.8)} />
            <m.path d="M418 22L466 40M418 22L296 42M418 22V36" stroke="currentColor" strokeOpacity={0.4} strokeWidth={1} {...draw(1.2, 0.6)} />
            <m.g initial={still ? false : { opacity: 0 }} animate={introReady ? { opacity: 1 } : undefined} transition={{ delay: 1.7, duration: 0.5 }}>
                <g className={still ? undefined : 'motion-safe:animate-[crane-hook_6s_var(--ease-brand-in-out)_infinite]'}>
                    <path d="M330 41V96" stroke="currentColor" strokeOpacity={0.6} strokeWidth={1} />
                    <rect x={316} y={96} width={28} height={10} fill="#ff7f3a" />
                </g>
                <rect x={454} y={38} width={12} height={10} fill="currentColor" fillOpacity={0.5} />
            </m.g>
            {/* simpul sambungan */}
            {LEVELS.slice(1).map((y, i) => (
                <m.circle
                    key={`n${y}`}
                    cx={COLS[1]}
                    cy={y}
                    r={3.5}
                    fill="#0c142b"
                    stroke="#ffad6e"
                    strokeWidth={1.8}
                    initial={still ? false : { scale: 0 }}
                    animate={introReady ? { scale: 1 } : undefined}
                    transition={{ delay: 1.4 + i * 0.08, duration: 0.4 }}
                />
            ))}
        </svg>
    );
}

/** Panel "dasbor proyek": gambar kerja + daftar proyek berjalan dengan progres (dekoratif, aria-hidden). */
function ProjectDashboard({ metric }: { metric?: Metric }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const sites = useTRaw<string[]>('home.sites') ?? [];
    const still = reduced || lowEnd;
    // Progres proyek yang belum selesai terus bergerak pelan agar dasbor terasa hidup.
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
        on_track: 'bg-signal-400 text-ink-950',
        review: 'bg-steel-500/25 text-steel-100 ring-1 ring-steel-400/40',
        handed_over: 'bg-emerald-400/15 text-emerald-300 ring-1 ring-emerald-400/30',
    };

    return (
        <div className="relative" aria-hidden="true">
            <div className="aurora absolute -inset-10 -z-10 rounded-full bg-steel-500/25 blur-3xl" />

            <m.div
                initial={still ? false : { opacity: 0, y: 28 }}
                animate={introReady ? { opacity: 1, y: 0 } : undefined}
                transition={{ duration: 1, ease: ease.out, delay: 0.35 }}
                className="beam overflow-hidden rounded-[var(--radius-2xl)] bg-ink-900/85 shadow-[0_40px_120px_-40px_rgb(58_108_245/0.7)] ring-1 ring-paper-100/10 backdrop-blur"
            >
                <div className="flex items-center justify-end gap-4 border-b border-paper-100/[0.08] px-5 py-3.5">
                    <span className="hidden font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/55 uppercase sm:inline">{t('home.dashboard')}</span>
                    <span className="flex items-center gap-1.5 font-mono text-[0.65rem] tracking-[0.14em] text-emerald-300 uppercase">
                        <span className="relative flex h-2 w-2">
                            {!still && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60" />}
                            <span className="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                        </span>
                        {t('home.live')}
                    </span>
                </div>

                <div className="relative aspect-[16/10] bg-[radial-gradient(ellipse_at_40%_60%,rgb(39_83_216/0.45),transparent_70%)]">
                    <div className="absolute inset-0 opacity-70 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.07)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.07)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                    <FrameDrawing still={still} introReady={introReady} />
                </div>

                <ul className="divide-y divide-paper-100/[0.07] border-t border-paper-100/[0.08]">
                    {PROJECTS.map((p, i) => (
                        <m.li
                            key={p.id}
                            initial={still ? false : { opacity: 0, x: 16 }}
                            animate={introReady ? { opacity: 1, x: 0 } : undefined}
                            transition={{ duration: 0.7, ease: ease.out, delay: 1.2 + i * 0.12 }}
                            className="grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-2 px-5 py-3.5"
                        >
                            <div className="flex min-w-0 items-center gap-3">
                                <span className="num hidden text-[0.7rem] text-paper-100/45 sm:inline">{p.id}</span>
                                <span className="truncate font-display text-[0.95rem] font-semibold text-paper-50">{sites[i]}</span>
                            </div>
                            <span className={cn('rounded-[var(--radius-sm)] px-2.5 py-1 font-mono text-[0.6rem] tracking-[0.1em] uppercase', statusCls[p.status])}>{t(`home.status.${p.status}`)}</span>
                            <div className="col-span-2 flex items-center gap-3">
                                <div className="h-1 flex-1 overflow-hidden rounded-full bg-paper-100/[0.08]">
                                    <m.div
                                        className={cn('h-full rounded-full', p.progress === 100 ? 'bg-emerald-400' : 'bg-gradient-to-r from-steel-400 to-signal-400')}
                                        initial={still ? false : { width: '6%' }}
                                        animate={introReady ? { width: `${live(p.progress)}%` } : undefined}
                                        transition={{ duration: tick ? 1.6 : 2, ease: ease.out, delay: tick ? 0 : 1.4 + i * 0.15 }}
                                        style={{ width: still ? `${p.progress}%` : undefined }}
                                    />
                                </div>
                                <span className="num w-9 text-right text-[0.7rem] text-paper-100/55">{live(p.progress)}%</span>
                            </div>
                        </m.li>
                    ))}
                </ul>
            </m.div>

            {metric && (
                <m.div
                    initial={still ? false : { opacity: 0, y: 20 }}
                    animate={introReady ? { opacity: 1, y: 0 } : undefined}
                    transition={{ duration: 0.9, ease: ease.out, delay: 1.1 }}
                    className="float-y absolute -top-8 -left-2 rounded-[var(--radius-lg)] bg-signal-400 px-4 py-3 text-ink-950 shadow-e4 sm:-top-6 sm:-left-4 sm:px-5 sm:py-4 md:-left-10"
                >
                    <span aria-hidden="true" className="hazard absolute inset-x-0 top-0 h-1.5 rounded-t-[var(--radius-lg)]" />
                    <Counter value={metric.value} decimals={metric.decimals} prefix={metric.prefix} suffix={metric.suffix} className="mt-1 block text-3xl font-medium" />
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
            {/* Latar: cahaya baja dan grid kertas gambar yang memudar ke bawah */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute -top-1/3 right-[-10%] h-[85vh] w-[70vw] rounded-full bg-steel-600/40 blur-[120px] aurora" />
                <div className="absolute bottom-[-30%] left-[-15%] h-[60vh] w-[50vw] rounded-full bg-signal-500/10 blur-[120px] aurora-slow" />
                <div className="absolute inset-0 opacity-60 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.05)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.05)_1px,transparent_1px)] [background-size:4rem_4rem] [mask-image:linear-gradient(to_bottom,#000_30%,transparent_95%)]" />
            </div>

            <div className="container-site relative z-[2] pt-[calc(var(--header-h)+clamp(2.5rem,6vw,5rem))]">
                <div className="grid items-center gap-x-10 gap-y-16 lg:grid-cols-12">
                    <m.div style={{ y: copyY }} className="lg:col-span-7">
                        {/* Eyebrow & lead tidak diberi opacity 0: tampil sejak render pertama agar LCP tidak menunggu animasi. */}
                        <m.p
                            className="mb-8 inline-flex items-center gap-2.5 rounded-[var(--radius-md)] bg-paper-100/[0.06] py-2 pr-4 pl-3 font-mono text-[0.7rem] tracking-[0.12em] text-paper-100/80 uppercase ring-1 ring-paper-100/10"
                            initial={reduced ? false : { y: 10 }}
                            animate={introReady ? { y: 0 } : undefined}
                            transition={{ duration: 0.8, ease: ease.out }}
                        >
                            <span className="relative ml-1 flex h-2 w-2">
                                {!reduced && <span className="absolute inline-flex h-full w-full animate-ping rounded-full bg-signal-400 opacity-70" />}
                                <span className="relative inline-flex h-2 w-2 rounded-full bg-signal-400" />
                            </span>
                            {content.eyebrow}
                        </m.p>
                        <SplitReveal lines={content.headline} as="h1" trigger="intro" delay={0.1} className="display text-[clamp(2.75rem,1.1rem+4.8vw,6.5rem)] leading-[0.95]" emphasis={[lastWord]} />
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
                            <ProjectDashboard metric={stats[1]} />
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
                                    <span aria-hidden="true" className="grow-x mb-5 block h-[3px] w-10 bg-gradient-to-r from-signal-400 to-steel-400" style={{ animationDelay: `${0.9 + i * 0.12}s` }} />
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

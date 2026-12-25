import { usePage } from '@inertiajs/react';
import { m, useScroll, useTransform } from 'framer-motion';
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

/** Garis rambut yang tergambar dari kiri setelah intro selesai. */
function Rule({ className, delay = 0, strong = false }: { className?: string; delay?: number; strong?: boolean }) {
    const { reduced, introReady } = useMotion();

    return (
        <m.span
            aria-hidden="true"
            className={cn('block origin-left bg-ink-950', strong ? 'h-[1.5px]' : 'h-px opacity-20', className)}
            initial={reduced ? false : { scaleX: 0 }}
            animate={introReady ? { scaleX: 1 } : undefined}
            transition={{ duration: 1.6, ease: ease.out, delay }}
        />
    );
}

/**
 * Sampul "laporan klien": panel hitam tinta dengan bingkai foil lime, gambar garis empat saka guru
 * (tiang joglo) yang tergambar perlahan, dan judul laporan bergaya serif. Dua lembar kertas di belakangnya
 * memberi kesan tumpukan laporan. Jika admin mengisi video/poster hero, media itu menggantikan gambar garis.
 */
function ReportCover({ brand, media }: { brand: string; media?: { video?: string | null; poster?: string | null } }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const still = reduced || lowEnd;
    const draw = (delay: number) => ({
        initial: still ? false : ({ pathLength: 0, opacity: 0 } as const),
        animate: introReady ? { pathLength: 1, opacity: 1 } : undefined,
        transition: { duration: 1.8, ease: ease.inOut, delay },
    });
    const showVideo = media?.video && !still;

    return (
        <div className="relative mx-auto w-full max-w-[21rem] sm:max-w-[26rem] lg:max-w-none">
            {/* Lembar-lembar di belakang sampul: membuka seperti tumpukan laporan setelah intro */}
            <span
                aria-hidden="true"
                className={cn(
                    'absolute inset-0 rounded-[6px] bg-paper-50 shadow-e2 ring-1 ring-ink-950/[0.08] transition-transform delay-500 duration-[1400ms] ease-[var(--ease-saka-out)]',
                    introReady || still ? 'translate-x-3.5 translate-y-1.5 rotate-[4.5deg]' : '',
                )}
            />
            <span
                aria-hidden="true"
                className={cn(
                    'absolute inset-0 rounded-[6px] bg-paper-200 shadow-e1 ring-1 ring-ink-950/[0.08] transition-transform delay-[400ms] duration-[1400ms] ease-[var(--ease-saka-out)]',
                    introReady || still ? 'translate-x-1.5 translate-y-0.5 rotate-2' : '',
                )}
            />

            <m.figure
                initial={still ? false : { opacity: 0, y: 36 }}
                animate={introReady ? { opacity: 1, y: 0 } : undefined}
                transition={{ duration: 1.2, ease: ease.out, delay: 0.25 }}
                data-tone="dark"
                className="grain relative flex aspect-[4/5] flex-col overflow-hidden rounded-[6px] bg-[linear-gradient(165deg,var(--color-ink-800)_0%,var(--color-ink-950)_55%,var(--color-saka-950)_100%)] text-paper-100 shadow-[0_50px_90px_-40px_rgb(10_11_8/0.55)]"
            >
                {/* Bingkai foil */}
                <span aria-hidden="true" className="pointer-events-none absolute inset-3 rounded-[3px] border border-lime-300/25" />
                <span aria-hidden="true" className="pointer-events-none absolute inset-y-3 left-7 w-px bg-lime-300/15" />

                <div className="relative z-[2] flex items-start justify-between gap-4 px-10 pt-9">
                    <span className="font-mono text-[0.62rem] tracking-[0.22em] text-lime-300 uppercase">{brand}</span>
                    <span className="font-mono text-[0.62rem] tracking-[0.18em] text-paper-100/55 uppercase">{t('home.cover.edition')}</span>
                </div>

                <div className="relative z-[2] flex flex-1 items-center justify-center px-10 py-6">
                    {showVideo ? (
                        <video className="h-full w-full rounded-[3px] object-cover" src={media.video ?? undefined} poster={media.poster ?? undefined} autoPlay muted loop playsInline preload="none" aria-hidden="true" />
                    ) : media?.poster ? (
                        <img src={media.poster} alt="" className="h-full w-full rounded-[3px] object-cover" />
                    ) : (
                        <svg viewBox="0 0 200 170" className="h-full max-h-[15rem] w-full text-lime-300" fill="none" aria-hidden="true">
                            {/* Atap joglo bersusun */}
                            <m.path d="M14 74 L64 40 L136 40 L186 74" stroke="currentColor" strokeWidth="1.1" strokeLinejoin="round" {...draw(0.7)} />
                            <m.path d="M56 40 L82 18 L118 18 L144 40" stroke="currentColor" strokeWidth="1.1" strokeLinejoin="round" {...draw(0.9)} />
                            <m.path d="M28 74 L172 74" stroke="currentColor" strokeWidth="1.1" {...draw(1.05)} />
                            {/* Empat saka guru */}
                            {[62, 88, 112, 138].map((x, i) => (
                                <m.path key={x} d={`M${x} 74 L${x} 150`} stroke="currentColor" strokeWidth={i === 1 || i === 2 ? 2.2 : 1.1} {...draw(1.2 + i * 0.12)} />
                            ))}
                            {/* Umpak & lantai */}
                            <m.path d="M20 150 L180 150 M30 158 L170 158" stroke="currentColor" strokeWidth="1.1" strokeOpacity="0.55" {...draw(1.7)} />
                            {/* Garis ledger di dalam rumah */}
                            {[92, 108, 124].map((y, i) => (
                                <m.path key={y} d={`M62 ${y} L138 ${y}`} stroke="currentColor" strokeWidth="0.6" strokeOpacity="0.35" strokeDasharray="2 3" {...draw(1.9 + i * 0.1)} />
                            ))}
                        </svg>
                    )}
                </div>

                <figcaption className="relative z-[2] px-10 pb-9">
                    <span aria-hidden="true" className="mb-5 block h-px w-full bg-paper-100/15" />
                    <p className="serif-display max-w-[12ch] text-[clamp(1.6rem,1.2rem+1.2vw,2.35rem)] leading-[1.02] tracking-[-0.03em] text-paper-50">{t('home.cover.kicker')}</p>
                </figcaption>
            </m.figure>
        </div>
    );
}

export function Hero({ content, stats }: { content: HeroContent; stats: Metric[] }) {
    const { nav, site } = usePage<SharedProps>().props;
    const { reduced, lowEnd, introReady } = useMotion();
    const t = useT();
    const section = useRef<HTMLElement>(null);
    const { scrollYProgress } = useScroll({ target: section, offset: ['start start', 'end start'] });
    const coverY = useTransform(scrollYProgress, [0, 1], [0, reduced || lowEnd ? 0 : -70]);
    const coverR = useTransform(scrollYProgress, [0, 1], [0, reduced || lowEnd ? 0 : -2.5]);
    const lastLine = content.headline[content.headline.length - 1] ?? '';
    const emphasis = lastLine
        .split(/\s+/)
        .map((w) => w.replace(/[.,]/g, ''))
        .filter(Boolean);

    return (
        <section ref={section} data-section="hero" className="relative overflow-hidden bg-paper-100 text-ink-950">
            {/* Latar: kolom ledger sangat tipis dan cahaya lime lembut di belakang sampul */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="ledger-columns absolute inset-0 opacity-50 [mask-image:linear-gradient(to_bottom,transparent,#000_20%,#000_70%,transparent)]" />
                <div className="absolute top-[8%] right-[-12%] h-[70vh] w-[50vw] rounded-full bg-lime-300/25 blur-[140px]" />
            </div>

            <div className="container-site relative pt-[calc(var(--header-h)+clamp(2.5rem,5vw,4.5rem))] pb-[clamp(3.5rem,6vw,6rem)]">
                {/* Baris kepala ala sampul majalah */}
                <Rule strong />
                <m.div
                    className="flex items-center justify-between gap-6 py-3.5"
                    initial={reduced ? false : { y: 8 }}
                    animate={introReady ? { y: 0 } : undefined}
                    transition={{ duration: 0.8, ease: ease.out }}
                >
                    <p className="eyebrow flex items-center gap-3 text-ink-950">
                        <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-500" />
                        {content.eyebrow}
                    </p>
                    <p className="eyebrow hidden md:block">{t('home.cover.masthead')}</p>
                </m.div>
                <Rule delay={0.15} />

                <div className="grid gap-x-12 gap-y-14 pt-[clamp(2.5rem,5vw,4.5rem)] lg:grid-cols-12">
                    <div className="lg:col-span-8">
                        <SplitReveal
                            lines={content.headline}
                            as="h1"
                            trigger="intro"
                            delay={0.1}
                            emphasis={emphasis}
                            className="hero-headline serif-display text-[clamp(3.4rem,1.4rem+7.2vw,9.75rem)] leading-[0.92] tracking-[-0.045em]"
                            lastLineClassName="pl-[0.9em] md:pl-[1.6em]"
                        />

                        <m.div
                            initial={reduced ? false : { y: 16 }}
                            animate={introReady ? { y: 0 } : undefined}
                            transition={{ duration: 0.9, ease: ease.out, delay: 0.45 }}
                            className="mt-[clamp(2.5rem,4.5vw,4rem)] max-w-[44rem]"
                        >
                            <p className="max-w-[48ch] text-body-lg text-stone-700">{content.lead}</p>
                            <div className="mt-9 flex flex-wrap items-center gap-3">
                                <ButtonLink href={nav.routes.contact} size="lg" variant="primary" cta="hero">
                                    {content.primary_cta}
                                </ButtonLink>
                                <ButtonLink href={nav.routes['cases.index']} size="lg" variant="outline" icon={false} magnetic={false} cta="hero_secondary">
                                    {content.secondary_cta}
                                </ButtonLink>
                            </div>
                        </m.div>
                    </div>

                    <m.div style={{ y: coverY, rotate: coverR }} className="lg:col-span-4 lg:pt-4">
                        <ReportCover brand={site.name} media={{ video: site.appearance?.hero_video, poster: site.appearance?.hero_poster }} />
                    </m.div>
                </div>

                {/* Ikhtisar kinerja: angka diset seperti tabel laporan keuangan */}
                {stats.length > 0 && (
                    <div className="mt-[clamp(4rem,7vw,6.5rem)]">
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h2 className="eyebrow text-ink-950">{t('home.highlights')}</h2>
                            <p className="eyebrow hidden sm:block">{t('home.highlights_note')}</p>
                        </div>
                        <Rule strong delay={0.5} />
                        <dl className="grid grid-cols-2 md:grid-cols-4">
                            {stats.map((s, i) => (
                                <m.div
                                    key={s.label}
                                    initial={reduced ? false : { opacity: 0, y: 14 }}
                                    animate={introReady ? { opacity: 1, y: 0 } : undefined}
                                    transition={{ duration: 0.9, ease: ease.out, delay: 0.7 + i * 0.09 }}
                                    className={cn(
                                        'flex flex-col-reverse justify-end border-ink-950/15 py-7 md:py-9',
                                        i % 2 === 1 ? 'border-l pl-5 md:pl-8' : 'pr-5 md:pr-8',
                                        i >= 2 && 'border-t md:border-t-0',
                                        i === 2 && 'md:border-l md:pl-8',
                                    )}
                                >
                                    <dt className="mt-4 flex items-baseline gap-3 text-[0.9rem] leading-snug text-stone-600">
                                        <span className="num text-[0.7rem] text-[var(--site-accent-text)]" aria-hidden="true">
                                            {String(i + 1).padStart(2, '0')}
                                        </span>
                                        <span className="max-w-[22ch]">{s.label}</span>
                                    </dt>
                                    <dd>
                                        <Counter value={s.value} decimals={s.decimals} prefix={s.prefix} suffix={s.suffix} className="figure text-[clamp(2.4rem,1.4rem+3vw,4.5rem)] leading-none text-ink-950" />
                                    </dd>
                                </m.div>
                            ))}
                        </dl>
                        <span aria-hidden="true" className="rule-double block text-ink-950/70" />
                    </div>
                )}
            </div>
        </section>
    );
}

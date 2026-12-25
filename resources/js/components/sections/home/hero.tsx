import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useRef } from 'react';
import type { PointerEvent as ReactPointerEvent } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ButtonLink } from '@/components/ui/button';
import { useDrawing } from '@/lib/drawing';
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
 * Gambar tampak kawasan proyek (viewBox 1200×420, 1 unit = 100 mm):
 * gudang rangka portal, gedung kantor bertingkat, crane menara, dan cold storage rangka batang.
 */
const W = 1200;
const H = 420;
const GROUND = 356;
const AXES = [
    { id: 'A', x: 40 },
    { id: 'B', x: 330 },
    { id: 'C', x: 380 },
    { id: 'D', x: 560 },
    { id: 'E', x: 900 },
    { id: 'F', x: 1110 },
];
const LEVELS = [
    { y: GROUND, label: '±0.000' },
    { y: 280, label: '+7.600' },
    { y: 180, label: '+17.600' },
];
/** Titik jangkar keterangan angka (dalam unit viewBox). */
const ANCHORS = [
    { x: 96, y: 232.6 },
    { x: 380, y: 180 },
    { x: 680, y: 150 },
    { x: 960, y: 252 },
];
const OFFICE_COLS = [380, 440, 500, 560];
const OFFICE_FLOORS = [312, 268, 224, 180];
const TRUSS_X = Array.from({ length: 8 }, (_, i) => 900 + i * 30);

function Drawing({ still, ready }: { still: boolean; ready: boolean }) {
    const { dim } = useDrawing();
    const draw = (delay: number, duration = 0.9) => ({
        initial: still ? false : { pathLength: 0, opacity: 0 },
        animate: ready ? { pathLength: 1, opacity: 1 } : undefined,
        transition: {
            pathLength: { duration, ease: ease.out, delay },
            opacity: { duration: 0.01, delay },
        },
    });
    const fade = (delay: number) => ({
        initial: still ? false : { opacity: 0 },
        animate: ready ? { opacity: 1 } : undefined,
        transition: { duration: 0.6, delay },
    });
    const zig = (x0: number, x1: number, yTop: number, yBot: number, step: number) => {
        let d = `M${x0} ${yBot}`;

        for (let x = x0, up = true; x < x1; x += step, up = !up) {
            d += `L${Math.min(x + step, x1)} ${up ? yTop : yBot}`;
        }

        return d;
    };
    const zigV = (x0: number, x1: number, yTop: number, yBot: number, step: number) => {
        let d = `M${x0} ${yBot}`;

        for (let y = yBot, left = false; y > yTop; y -= step, left = !left) {
            d += `L${left ? x0 : x1} ${Math.max(y - step, yTop)}`;
        }

        return d;
    };

    return (
        <svg viewBox={`0 0 ${W} ${H}`} preserveAspectRatio="xMidYMax slice" className="absolute inset-0 h-full w-full text-paper-100" fill="none" aria-hidden="true">
            <defs>
                <pattern id="hero-earth" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                    <path d="M0 0V8" stroke="currentColor" strokeOpacity={0.22} strokeWidth={1} />
                </pattern>
            </defs>

            {/* as grid struktur */}
            <m.g {...fade(0.2)}>
                {AXES.map((a) => (
                    <path key={a.id} d={`M${a.x} 120V${GROUND + 34}`} stroke="currentColor" strokeOpacity={0.16} strokeWidth={1} strokeDasharray="10 4 2 4" vectorEffect="non-scaling-stroke" />
                ))}
            </m.g>

            {/* tanah */}
            <m.path d={`M0 ${GROUND}H${W}`} stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.5} {...draw(0.05, 0.9)} />
            <m.rect x={0} y={GROUND} width={W} height={9} fill="url(#hero-earth)" {...fade(0.5)} />

            {/* 1 — gudang rangka portal (tampak ujung) */}
            <m.path d={`M40 ${GROUND}V250L185 205L330 250V${GROUND}`} stroke="currentColor" strokeWidth={3.5} strokeLinejoin="miter" {...draw(0.2, 1.2)} />
            <m.path d="M40 266L66 250M330 266L304 250M185 205V221" stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.5} {...draw(0.9, 0.5)} />
            <m.path d={`M40 300H200M120 300V${GROUND}M200 300V${GROUND}`} stroke="currentColor" strokeOpacity={0.55} strokeWidth={1.5} {...draw(1, 0.7)} />
            <m.path d="M48 280H322M48 330H322" stroke="currentColor" strokeOpacity={0.18} strokeWidth={1} {...draw(1.1, 0.7)} />
            <m.g {...fade(1.2)}>
                <rect x={226} y={292} width={74} height={GROUND - 292} stroke="currentColor" strokeOpacity={0.5} strokeWidth={1} />
                {[302, 312, 322, 332, 342].map((y) => (
                    <path key={y} d={`M226 ${y}H300`} stroke="currentColor" strokeOpacity={0.2} strokeWidth={1} />
                ))}
                {[70, 100, 130, 160, 210, 240, 270, 300].map((x) => {
                    const y = x < 185 ? 250 - ((x - 40) / 145) * 45 : 205 + ((x - 185) / 145) * 45;

                    return <rect key={x} x={x - 2.5} y={y - 6} width={5} height={5} fill="currentColor" fillOpacity={0.55} />;
                })}
            </m.g>

            {/* 2 — gedung kantor bertingkat */}
            {OFFICE_COLS.map((x, i) => (
                <m.path key={`oc${x}`} d={`M${x} ${GROUND}V180`} stroke="currentColor" strokeWidth={3} {...draw(0.3 + i * 0.07, 1.1)} />
            ))}
            {OFFICE_FLOORS.map((y, i) => (
                <m.path key={`of${y}`} d={`M380 ${y}H560`} stroke="currentColor" strokeWidth={2.5} {...draw(0.6 + i * 0.12, 0.6)} />
            ))}
            <m.path d="M374 170H566M374 170V180M566 170V180" stroke="currentColor" strokeOpacity={0.5} strokeWidth={1} {...draw(1.2, 0.5)} />
            <m.path d={`M440 ${GROUND}L500 312M500 ${GROUND}L440 312M440 268L500 224M500 268L440 224`} stroke="#ff7f3a" strokeWidth={1.8} {...draw(1.3, 0.6)} />
            <m.g {...fade(1.4)}>
                {OFFICE_FLOORS.map((y) => (
                    <path key={`w${y}`} d={`M386 ${y + 20}H434M506 ${y + 20}H554`} stroke="currentColor" strokeOpacity={0.25} strokeWidth={1} />
                ))}
                {[395, 410, 425, 515, 530, 545].map((x) => (
                    <path key={`m${x}`} d={`M${x} 186V${GROUND}`} stroke="currentColor" strokeOpacity={0.1} strokeWidth={1} />
                ))}
            </m.g>

            {/* 3 — crane menara */}
            <m.path d={`M610 ${GROUND}V150M622 ${GROUND}V150`} stroke="currentColor" strokeOpacity={0.9} strokeWidth={2} {...draw(0.4, 1.1)} />
            <m.path d={zigV(610, 622, 150, GROUND, 14)} stroke="currentColor" strokeOpacity={0.35} strokeWidth={1} {...draw(0.8, 1)} />
            <m.path d="M520 150H880M520 158H880" stroke="currentColor" strokeOpacity={0.9} strokeWidth={1.8} {...draw(1, 0.9)} />
            <m.path d={zig(622, 880, 150, 158, 12)} stroke="currentColor" strokeOpacity={0.35} strokeWidth={1} {...draw(1.2, 0.8)} />
            <m.path d="M616 124V150M616 124L880 150M616 124L520 150" stroke="currentColor" strokeOpacity={0.55} strokeWidth={1} {...draw(1.3, 0.6)} />
            <m.g {...fade(1.6)}>
                <rect x={522} y={159} width={26} height={16} fill="currentColor" fillOpacity={0.5} />
                <rect x={622} y={162} width={18} height={14} stroke="currentColor" strokeOpacity={0.6} strokeWidth={1} />
                <g className={still ? undefined : 'motion-safe:animate-[crane-hook_7s_var(--ease-brand-in-out)_infinite]'}>
                    <rect x={754} y={156} width={14} height={6} fill="currentColor" />
                    <path d="M761 162V214" stroke="currentColor" strokeOpacity={0.6} strokeWidth={1} />
                    <rect x={741} y={214} width={40} height={11} fill="#ff7f3a" />
                </g>
            </m.g>

            {/* truk trailer & figur skala manusia */}
            <m.g {...fade(1.7)} stroke="currentColor" strokeWidth={1.2}>
                <path d="M792 346V318H872V346M872 346V326H888L896 336V346H792" strokeOpacity={0.55} />
                <path d="M876 328H886L891 335H876Z" strokeOpacity={0.4} />
                <circle cx={808} cy={348} r={6} fill="#0a0c10" strokeOpacity={0.7} />
                <circle cx={826} cy={348} r={6} fill="#0a0c10" strokeOpacity={0.7} />
                <circle cx={884} cy={348} r={6} fill="#0a0c10" strokeOpacity={0.7} />
                {[352, 366, 590].map((x) => (
                    <g key={`h${x}`} strokeOpacity={0.6}>
                        <circle cx={x} cy={GROUND - 15.5} r={2} />
                        <path d={`M${x} ${GROUND - 13}V${GROUND - 6}M${x} ${GROUND - 6}L${x - 2.5} ${GROUND}M${x} ${GROUND - 6}L${x + 2.5} ${GROUND}M${x - 3} ${GROUND - 11}H${x + 3}`} />
                    </g>
                ))}
            </m.g>

            {/* 4 — cold storage, atap rangka batang */}
            <m.path d={`M900 ${GROUND}V280M1110 ${GROUND}V280M1005 ${GROUND}V280`} stroke="currentColor" strokeWidth={3} {...draw(0.5, 1)} />
            <m.path d="M900 252H1110M900 280H1110" stroke="currentColor" strokeWidth={2.2} {...draw(0.9, 0.7)} />
            <m.path d={zig(900, 1110, 252, 280, 15)} stroke="currentColor" strokeOpacity={0.55} strokeWidth={1.2} {...draw(1.2, 0.9)} />
            <m.g {...fade(1.4)}>
                {TRUSS_X.map((x) => (
                    <path key={`p${x}`} d={`M${x + 15} 286V${GROUND}`} stroke="currentColor" strokeOpacity={0.12} strokeWidth={1} />
                ))}
                {[922, 1022].map((x) => (
                    <rect key={`d${x}`} x={x} y={314} width={56} height={GROUND - 314} stroke="currentColor" strokeOpacity={0.5} strokeWidth={1} />
                ))}
            </m.g>

            {/* garis ukur bentang, gelembung as, dan tanda elevasi */}
            <m.g {...fade(1.6)} className="max-md:hidden">
                <path d={`M${AXES[0].x} 380H${AXES[AXES.length - 1].x}`} stroke="currentColor" strokeOpacity={0.45} strokeWidth={1} vectorEffect="non-scaling-stroke" />
                {AXES.map((a, i) => (
                    <g key={`dim${a.id}`}>
                        <path d={`M${a.x - 4} 384L${a.x + 4} 376`} stroke="currentColor" strokeOpacity={0.8} strokeWidth={1.2} />
                        {i < AXES.length - 1 && (
                            <text x={(a.x + AXES[i + 1].x) / 2} y={375} textAnchor="middle" className="fill-current font-mono text-[9px]" fillOpacity={0.55}>
                                {dim((((AXES[i + 1].x - a.x) * 100) / 1000).toFixed(3))}
                            </text>
                        )}
                        <circle cx={a.x} cy={403} r={10} stroke="currentColor" strokeOpacity={0.55} strokeWidth={1} />
                        <text x={a.x} y={406.5} textAnchor="middle" className="fill-current font-mono text-[10px]" fillOpacity={0.8}>
                            {a.id}
                        </text>
                    </g>
                ))}
                {LEVELS.map((l) => (
                    <g key={l.label}>
                        <path d={`M1124 ${l.y}H1196`} stroke="currentColor" strokeOpacity={0.4} strokeWidth={1} />
                        <path d={`M1130 ${l.y}l-5 -8h10z`} fill={l.y === GROUND ? 'currentColor' : '#ff7f3a'} fillOpacity={l.y === GROUND ? 0.6 : 1} />
                        <text x={1196} y={l.y - 5} textAnchor="end" className="fill-current font-mono text-[9px]" fillOpacity={0.6}>
                            {dim(l.label)}
                        </text>
                    </g>
                ))}
            </m.g>
        </svg>
    );
}

/** Ukuran H1: fluida, dibatasi agar baris terpanjang (huruf besar, Archivo 66 %) tetap muat lebar kontainer. */
function headlineSize(lines: string[]): string {
    const longest = Math.max(10, ...lines.map((l) => l.length));
    const em = longest * 0.47;

    return `clamp(3.1rem, min(0.2rem + 10.4vw, ${(92 / em).toFixed(2)}vw), ${Math.min(12, 83 / em).toFixed(2)}rem)`;
}

/** Garis bidik + pembacaan koordinat yang mengikuti kursor di atas gambar (hanya mouse, tanpa re-render). */
function useCrosshair(enabled: boolean) {
    const box = useRef<HTMLDivElement>(null);
    const vx = useRef<HTMLSpanElement>(null);
    const hy = useRef<HTMLSpanElement>(null);
    const tag = useRef<HTMLSpanElement>(null);

    const onMove = (e: ReactPointerEvent<HTMLDivElement>) => {
        if (!enabled || e.pointerType !== 'mouse' || !box.current) {
            return;
        }

        const r = box.current.getBoundingClientRect();
        const x = e.clientX - r.left;
        const y = e.clientY - r.top;
        const ux = (x / r.width) * W;
        const uy = (y / r.height) * H;
        box.current.style.setProperty('--cx', `${x}px`);
        box.current.style.setProperty('--cy', `${y}px`);

        if (tag.current) {
            tag.current.textContent = `X ${(ux / 10).toFixed(2).padStart(6, '0')}  Z ${((GROUND - uy) / 10 >= 0 ? '+' : '') + ((GROUND - uy) / 10).toFixed(2)}`;
        }
    };

    const overlay = enabled ? (
        <span aria-hidden="true" className="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover/draw:opacity-100">
            <span ref={vx} className="absolute top-0 bottom-0 left-0 w-px bg-signal-400/60" style={{ transform: 'translate3d(var(--cx),0,0)' }} />
            <span ref={hy} className="absolute top-0 right-0 left-0 h-px bg-signal-400/60" style={{ transform: 'translate3d(0,var(--cy),0)' }} />
            <span
                ref={tag}
                className="absolute top-0 left-0 bg-signal-400 px-2 py-1 font-mono text-[0.65rem] whitespace-pre text-ink-950"
                style={{
                    transform: 'translate3d(calc(var(--cx) + 10px), calc(var(--cy) + 10px), 0)',
                }}
            />
        </span>
    ) : null;

    return { box, onMove, overlay };
}

export function Hero({ content, stats }: { content: HeroContent; stats: Metric[] }) {
    const { nav, site } = usePage<SharedProps>().props;
    const { pick } = useDrawing();
    const { reduced, lowEnd, introReady, finePointer } = useMotion();
    const t = useT();
    const still = reduced || lowEnd;
    const video = site.appearance?.hero_video;
    const poster = site.appearance?.hero_poster;
    const lastWord = content.headline[content.headline.length - 1]?.replace(/[.,]/g, '').split(' ').pop() ?? '';
    const { box, onMove, overlay } = useCrosshair(finePointer && !still);
    const callouts = stats.slice(0, ANCHORS.length);

    return (
        <section data-tone="dark" data-section="hero" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
            {/* Latar: kertas cetak biru (grid minor + mayor) dan cahaya kobalt tipis */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.06)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.06)_1px,transparent_1px)] [background-size:7.5rem_7.5rem]" />
                <div className="absolute -top-[30%] right-[-10%] h-[90vh] w-[70vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.38),transparent)]" />
                <div className="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-ink-950/80 to-transparent" />
            </div>

            <div className="container-site relative z-[2] pt-[calc(var(--header-h)+clamp(1.5rem,3.5vw,2.75rem))]">
                {/* Kepala lembar gambar */}
                <m.div
                    initial={reduced ? false : { y: 10 }}
                    animate={introReady ? { y: 0 } : undefined}
                    transition={{ duration: 0.8, ease: ease.out }}
                    className="flex items-stretch border border-paper-100/15 font-mono text-[0.66rem] tracking-[0.14em] uppercase"
                >
                    <p className="flex min-w-0 items-center gap-3 px-3.5 py-2.5 text-paper-100/85 sm:px-4">
                        <span aria-hidden="true" className="h-2 w-2 shrink-0 bg-signal-400" />
                        <span className="truncate">{content.eyebrow}</span>
                    </p>
                    <span aria-hidden="true" className="ml-auto hidden items-center border-l border-paper-100/15 px-4 text-paper-100/50 md:flex">
                        {t('home.hero.scale')}
                    </span>
                    <span aria-hidden="true" className="hidden items-center border-l border-paper-100/15 px-4 text-paper-100/50 xl:flex">
                        {pick('06°12′S 106°51′E', '29°45′N 95°22′W')}
                    </span>
                    <span aria-hidden="true" className="ml-auto flex shrink-0 items-center border-l border-paper-100/15 px-3.5 whitespace-nowrap text-paper-100/50 sm:px-4 md:ml-0">
                        RB—01
                    </span>
                </m.div>

                {/* Ukuran judul menyesuaikan baris terpanjang agar tiap baris muat satu baris di desktop (ID/EN berbeda panjang). */}
                <div
                    style={{
                        ['--h1' as string]: headlineSize(content.headline),
                    }}
                >
                    <SplitReveal
                        lines={content.headline}
                        as="h1"
                        trigger="intro"
                        delay={0.1}
                        className="display mt-[clamp(2rem,4.5vw,3.75rem)] text-[length:var(--h1)] leading-[0.84] tracking-[-0.035em] uppercase [font-stretch:66%] [font-weight:700]"
                        emphasis={[lastWord]}
                    />
                </div>

                <m.div
                    initial={reduced ? false : { y: 16 }}
                    animate={introReady ? { y: 0 } : undefined}
                    transition={{ duration: 0.9, ease: ease.out, delay: 0.45 }}
                    className="mt-[clamp(1.75rem,3.5vw,2.75rem)] grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end"
                >
                    <p className="max-w-[52ch] text-body-lg text-paper-100/70 lg:col-span-6">{content.lead}</p>
                    <div className="flex flex-wrap gap-3 lg:col-span-6 lg:justify-end">
                        <ButtonLink href={nav.routes.contact} size="lg" variant="accent" cta="hero" className="rounded-[2px]">
                            {content.primary_cta}
                        </ButtonLink>
                        <ButtonLink href={nav.routes['cases.index']} size="lg" variant="outline" icon={false} magnetic={false} cta="hero_secondary" className="rounded-[2px] text-paper-100">
                            {content.secondary_cta}
                        </ButtonLink>
                    </div>
                </m.div>

                {/* Gambar tampak + keterangan angka */}
                <div className="relative mt-[clamp(2.5rem,5vw,4rem)]">
                    <div ref={box} onPointerMove={onMove} className="group/draw relative h-[14rem] overflow-hidden sm:h-auto sm:aspect-[1200/420]">
                        {video && !still ? (
                            <video className="absolute inset-0 h-full w-full object-cover opacity-70" src={video} poster={poster ?? undefined} autoPlay muted loop playsInline preload="none" aria-hidden="true" />
                        ) : poster ? (
                            <img src={poster} alt="" className="absolute inset-0 h-full w-full object-cover opacity-70" />
                        ) : (
                            <Drawing still={still} ready={introReady} />
                        )}
                        {(video || poster) && <div aria-hidden="true" className="absolute inset-0 bg-gradient-to-b from-ink-950 via-ink-950/30 to-ink-950/60" />}

                        {/* garis penunjuk dari keterangan ke titik pada gambar (desktop) */}
                        {callouts.map((_, i) => {
                            const a = ANCHORS[i];

                            return (
                                <span key={i} aria-hidden="true" className="hidden lg:block">
                                    <m.span
                                        className="absolute top-[8.25rem] w-px origin-top bg-gradient-to-b from-signal-400/80 to-paper-100/40"
                                        style={{
                                            left: `${(a.x / W) * 100}%`,
                                            height: `calc(${(a.y / H) * 100}% - 8.25rem)`,
                                        }}
                                        initial={still ? false : { scaleY: 0 }}
                                        animate={introReady ? { scaleY: 1 } : undefined}
                                        transition={{
                                            duration: 0.8,
                                            ease: ease.out,
                                            delay: 1.5 + i * 0.12,
                                        }}
                                    />
                                    <m.span
                                        className="absolute h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rotate-45 bg-signal-400 ring-4 ring-signal-400/20"
                                        style={{
                                            left: `${(a.x / W) * 100}%`,
                                            top: `${(a.y / H) * 100}%`,
                                        }}
                                        initial={still ? false : { opacity: 0 }}
                                        animate={introReady ? { opacity: 1 } : undefined}
                                        transition={{
                                            duration: 0.4,
                                            delay: 2 + i * 0.12,
                                        }}
                                    />
                                </span>
                            );
                        })}
                        {overlay}
                    </div>

                    {callouts.length > 0 && (
                        <dl className="grid grid-cols-2 border-t border-paper-100/15 lg:pointer-events-none lg:absolute lg:inset-x-0 lg:top-0 lg:block lg:h-[8.25rem] lg:border-0">
                            {callouts.map((s, i) => {
                                const x = (ANCHORS[i].x / W) * 100;
                                const next = i < callouts.length - 1 ? (ANCHORS[i + 1].x / W) * 100 : 100;

                                return (
                                    <m.div
                                        key={s.label}
                                        initial={reduced ? false : { opacity: 0, y: 14 }}
                                        animate={introReady ? { opacity: 1, y: 0 } : undefined}
                                        transition={{
                                            duration: 0.8,
                                            ease: ease.out,
                                            delay: 1.1 + i * 0.1,
                                        }}
                                        className={cn(
                                            'flex flex-col-reverse justify-end gap-2 border-paper-100/15 py-6 pr-3 lg:absolute lg:top-0 lg:h-full lg:border-l lg:border-l-signal-400/80 lg:py-0 lg:pr-4 lg:pl-4',
                                            i % 2 === 1 ? 'border-l pl-5' : 'pl-0',
                                            i >= 2 && 'border-t lg:border-t-0',
                                            'lg:left-[var(--x)] lg:w-[var(--w)]',
                                        )}
                                        style={{
                                            ['--x' as string]: `${x}%`,
                                            ['--w' as string]: `${next - x - 1.5}%`,
                                        }}
                                    >
                                        <dt className="max-w-[24ch] text-[0.8125rem] leading-snug text-paper-100/60">{s.label}</dt>
                                        <dd>
                                            <span aria-hidden="true" className="mb-2 block font-mono text-[0.62rem] tracking-[0.14em] text-signal-300">
                                                {String(i + 1).padStart(2, '0')} / {String(callouts.length).padStart(2, '0')}
                                            </span>
                                            <Counter
                                                value={s.value}
                                                decimals={s.decimals}
                                                prefix={s.prefix}
                                                suffix={s.suffix}
                                                className="font-display text-[clamp(2.25rem,1.3rem+2.6vw,3.75rem)] leading-none font-semibold tracking-[-0.02em] text-paper-50 [font-stretch:72%]"
                                            />
                                        </dd>
                                    </m.div>
                                );
                            })}
                        </dl>
                    )}
                </div>

                {/* Kaki lembar: judul gambar & skala batang */}
                <div aria-hidden="true" className="flex items-center gap-6 border-t border-paper-100/15 py-4 font-mono text-[0.62rem] tracking-[0.14em] text-paper-100/45 uppercase">
                    <span className="truncate">{t('home.hero.drawing')}</span>
                    <span className="ml-auto hidden items-center gap-3 sm:flex">
                        <span className="flex h-1.5 w-32 border border-paper-100/40">
                            <span className="w-1/4 bg-paper-100/60" />
                            <span className="w-1/4" />
                            <span className="w-1/2 bg-paper-100/60" />
                        </span>
                        {pick('0 · 5 · 10 · 20 m', '0 · 15 · 30 · 60 ft')}
                    </span>
                    <span className="hazard hidden h-2 w-16 sm:block" />
                </div>
            </div>
        </section>
    );
}

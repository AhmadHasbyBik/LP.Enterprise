import { m } from 'framer-motion';
import { FileCheck2, Plane, Ship, Truck, Warehouse } from 'lucide-react';
import type { ReactNode } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { useT, useTRaw } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { useNetwork } from '@/lib/network';
import { cn } from '@/lib/utils';
import type { Metric } from '@/types';

interface WhyProps {
    eyebrow: string;
    title: string;
    text: string;
    props: { title: string; text: string }[];
    metric?: Metric;
}

/** Ubin bento dasar: radius besar, sorotan kursor, naik halus saat hover. */
function Tile({ className, tone, children }: { className?: string; tone?: 'dark' | 'ocean'; children: ReactNode }) {
    return (
        <m.article
            variants={staggerItem}
            data-tone={tone}
            className={cn('spotlight group relative flex flex-col overflow-hidden rounded-[var(--radius-2xl)] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1', className)}
        >
            {children}
        </m.article>
    );
}

function TileText({ index, total, title, text, muted }: { index: number; total: number; title: string; text: string; muted: string }) {
    return (
        <>
            <span className="num text-xs text-[var(--site-accent)]">
                {String(index + 1).padStart(2, '0')} / {String(total).padStart(2, '0')}
            </span>
            <h3 className="mt-3 font-display text-heading-lg font-semibold tracking-tight text-balance" style={{ fontStretch: '92%' }}>
                {title}
            </h3>
            <p className={cn('mt-3 max-w-[52ch]', muted)}>{text}</p>
        </>
    );
}

/* Ubin besar: pelacakan langsung — rute dengan kiriman bergerak + linimasa status (dekoratif). */
function LiveTrack() {
    const { reduced, lowEnd } = useMotion();
    const steps = useTRaw<string[]>('home.track') ?? [];
    const t = useT();
    const { story } = useNetwork();
    const still = reduced || lowEnd;
    const d = 'M40 210 C 150 210 170 70 300 92 S 470 190 560 56';

    return (
        <div aria-hidden="true" className="relative sm:h-[19rem] lg:h-full lg:min-h-[19rem]">
            <svg viewBox="0 0 600 260" className="relative h-44 w-full sm:absolute sm:inset-0 sm:h-full" fill="none" preserveAspectRatio="xMidYMid meet">
                <defs>
                    <linearGradient id="why-route" x1="0" x2="1">
                        <stop offset="0" stopColor="#8f6cf8" />
                        <stop offset="1" stopColor="#ffca1f" />
                    </linearGradient>
                </defs>
                <path d={d} stroke="rgb(242 240 247 / 0.12)" strokeWidth={10} strokeLinecap="round" />
                <m.path
                    id="why-route-path"
                    d={d}
                    stroke="url(#why-route)"
                    strokeWidth={3}
                    strokeLinecap="round"
                    initial={still ? false : { pathLength: 0 }}
                    whileInView={{ pathLength: 0.72 }}
                    viewport={{ once: true }}
                    transition={{ duration: 1.8, ease: ease.out }}
                    style={still ? { pathLength: 0.72 } : undefined}
                />
                <path d={d} stroke="rgb(242 240 247 / 0.35)" strokeWidth={1.5} strokeDasharray="2 8" strokeLinecap="round" />
                {[
                    [40, 210, story[0]],
                    [300, 92, story[1]],
                    [560, 56, story[2]],
                ].map(([x, y, n], i) => (
                    <g key={n}>
                        <circle cx={x} cy={y} r={16} fill="#7246e8" fillOpacity={0.25} />
                        <circle cx={x} cy={y} r={6} fill={i < 2 ? '#ffca1f' : '#211a38'} stroke={i < 2 ? '#0e0a1a' : '#b198ff'} strokeWidth={2} />
                        <text x={Number(x) + (i === 2 ? -14 : 14)} y={Number(y) + (i === 0 ? 30 : -18)} textAnchor={i === 2 ? 'end' : 'start'} fill="#f2f0f7" fillOpacity={0.6} className="font-mono text-[12px] tracking-[0.1em]">
                            {n}
                        </text>
                    </g>
                ))}
                {!still && (
                    <g>
                        <circle r={14} fill="#ffca1f" fillOpacity={0.25}>
                            <animateMotion dur="7s" repeatCount="indefinite" keyPoints="0;0.72;0.72" keyTimes="0;0.8;1" calcMode="linear">
                                <mpath href="#why-route-path" />
                            </animateMotion>
                        </circle>
                        <circle r={6} fill="#ffca1f" stroke="#0e0a1a" strokeWidth={2}>
                            <animateMotion dur="7s" repeatCount="indefinite" keyPoints="0;0.72;0.72" keyTimes="0;0.8;1" calcMode="linear">
                                <mpath href="#why-route-path" />
                            </animateMotion>
                        </circle>
                    </g>
                )}
            </svg>

            {/* Kartu linimasa status kiriman */}
            <div className="relative mt-3 ml-auto w-full rounded-2xl sm:absolute sm:right-0 sm:bottom-0 sm:mt-0 sm:w-[min(17rem,78%)] bg-paper-100/[0.06] p-4 ring-1 ring-paper-100/12 backdrop-blur-md">
                <div className="mb-3 flex items-center justify-between">
                    <span className="num text-[0.65rem] whitespace-nowrap text-paper-100/50">ARS-2612-0481</span>
                    <span className="rounded-full bg-cargo-400 px-2 py-0.5 font-mono text-[0.58rem] tracking-[0.1em] text-ink-950 uppercase">{t('home.status.in_transit')}</span>
                </div>
                <ol className="relative space-y-2 pl-5">
                    <span className="absolute top-1.5 bottom-1.5 left-[0.3125rem] w-px bg-paper-100/20" />
                    {steps.map((s, i) => {
                        const state = i < steps.length - 2 ? 'done' : i === steps.length - 2 ? 'active' : 'todo';

                        return (
                            <li key={s} className="relative text-[0.78rem] leading-snug">
                                <span
                                    className={cn(
                                        'absolute top-[0.3rem] -left-5 h-[0.6875rem] w-[0.6875rem] rounded-full',
                                        state === 'done' && 'bg-cargo-400',
                                        state === 'active' && 'bg-ink-950 ring-2 ring-cargo-400',
                                        state === 'todo' && 'bg-ink-950 ring-1 ring-paper-100/35',
                                    )}
                                />
                                <span className={cn(state === 'done' && 'text-paper-100/60', state === 'active' && 'font-medium text-paper-50', state === 'todo' && 'text-paper-100/40')}>{s}</span>
                            </li>
                        );
                    })}
                </ol>
            </div>
        </div>
    );
}

/* Ubin metrik kuning: tren 12 minggu yang tergambar saat terlihat (dekoratif). */
function Trend() {
    const { reduced } = useMotion();
    const d = 'M0 52 C 18 50 26 40 44 42 S 70 30 88 33 S 116 20 134 24 S 160 12 178 14 S 204 6 220 4';

    return (
        <svg viewBox="0 0 220 60" className="h-16 w-full overflow-visible" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <path d={`${d} L220 60 L0 60 Z`} fill="rgb(14 10 26 / 0.08)" />
            <m.path
                d={d}
                stroke="#0e0a1a"
                strokeWidth={2.5}
                strokeLinecap="round"
                vectorEffect="non-scaling-stroke"
                initial={reduced ? false : { pathLength: 0 }}
                whileInView={{ pathLength: 1 }}
                viewport={{ once: true }}
                transition={{ duration: 1.8, ease: ease.out, delay: 0.2 }}
            />
        </svg>
    );
}

/* Ubin ungu: grafik OTIF mingguan. */
function SlaBars() {
    const { reduced } = useMotion();
    const bars = [97.6, 98.1, 97.9, 98.4, 98.2, 98.7, 98.5, 98.9];

    return (
        <div aria-hidden="true" className="flex h-28 items-end gap-1.5">
            {bars.map((v, i) => (
                <m.span
                    key={i}
                    className={cn('flex-1 origin-bottom rounded-full', i === bars.length - 1 ? 'bg-cargo-400' : 'bg-paper-50/25')}
                    style={{ height: `${28 + (v - 97.6) * 55}%` }}
                    initial={reduced ? false : { scaleY: 0 }}
                    whileInView={{ scaleY: 1 }}
                    viewport={{ once: true }}
                    transition={{
                        duration: 1,
                        ease: ease.out,
                        delay: 0.1 + i * 0.06,
                    }}
                />
            ))}
        </div>
    );
}

/* Ubin lebar: lima moda mengalir ke satu kontrak. */
function Converge() {
    const icons = [Truck, Ship, Plane, Warehouse, FileCheck2];

    return (
        <div aria-hidden="true" className="relative mx-auto h-44 w-full max-w-[30rem]">
            <svg viewBox="0 0 480 176" className="absolute inset-0 h-full w-full" fill="none" preserveAspectRatio="none">
                {[16, 52, 88, 124, 160].map((y, i) => (
                    <path key={y} d={`M40 ${y} C 200 ${y} 250 88 400 88`} stroke={i === 2 ? '#7246e8' : 'rgb(14 10 26 / 0.16)'} strokeWidth={i === 2 ? 2 : 1.4} strokeDasharray={i === 2 ? undefined : '3 5'} />
                ))}
            </svg>
            <div className="absolute top-0 bottom-0 left-0 flex flex-col justify-between">
                {icons.map((Icon, i) => (
                    <span key={i} className="grid h-8 w-8 place-items-center rounded-full bg-paper-50 text-violet-700 shadow-e1 ring-1 ring-ink-950/[0.06]">
                        <Icon className="h-4 w-4" />
                    </span>
                ))}
            </div>
            <span className="absolute top-1/2 right-0 flex -translate-y-1/2 items-center gap-2 rounded-full bg-ink-950 py-2 pr-4 pl-2 text-paper-100 shadow-e3">
                <span className="grid h-8 w-8 place-items-center rounded-full bg-cargo-400 font-mono text-xs text-ink-950">1×</span>
                <span className="h-2 w-2 rounded-full bg-emerald-400" />
            </span>
        </div>
    );
}

export function Why({ eyebrow, title, text, props, metric }: WhyProps) {
    // Kalimat pertama ditebalkan, sisanya diredam: pernyataan tetap satu judul yang utuh.
    const split = title.search(/[.!?]\s/);
    const lead = split > 0 ? title.slice(0, split + 1) : title;
    const rest = split > 0 ? title.slice(split + 2) : '';
    const [contract, track, sla, ...more] = props;
    const total = props.length;

    return (
        <section id="intro" data-section="intro" className="section relative">
            <div className="container-site">
                <div className="grid gap-x-10 gap-y-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-8">
                        <Reveal>
                            <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                            <h2 className="font-display text-[clamp(1.75rem,0.9rem+2.4vw,3.4rem)] leading-[1.05] font-semibold tracking-[-0.02em] text-balance" style={{ fontStretch: '90%' }}>
                                {lead} {rest && <span className="text-stone-500">{rest}</span>}
                            </h2>
                        </Reveal>
                    </div>
                    <div className="lg:col-span-4">
                        <Reveal delay={0.1}>
                            <p className="text-[var(--site-muted)]">{text}</p>
                        </Reveal>
                    </div>
                </div>

                <Stagger className="mt-14 grid gap-4 md:grid-cols-2 lg:mt-20 lg:grid-cols-6 lg:gap-5" gap={0.08}>
                    {track && (
                        <Tile tone="dark" className="grain bg-ink-950 p-7 text-paper-100 shadow-[0_40px_90px_-40px_rgb(14_10_26/0.7)] md:col-span-2 md:p-9 lg:col-span-4 lg:row-span-2">
                            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                                <div className="aurora absolute -top-1/3 -right-1/4 h-[90%] w-[70%] rounded-full bg-violet-600/35 blur-[90px]" />
                                <div className="absolute inset-0 opacity-50 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.1)_1px,transparent_1.4px)] [background-size:1.5rem_1.5rem] [mask-image:linear-gradient(to_bottom,#000,transparent_80%)]" />
                            </div>
                            <div className="relative flex-1">
                                <LiveTrack />
                            </div>
                            <div className="relative mt-8">
                                <TileText index={0} total={total} title={track.title} text={track.text} muted="text-paper-100/65" />
                            </div>
                        </Tile>
                    )}

                    {metric && (
                        <Tile className="bg-cargo-400 p-7 text-ink-950 shadow-[0_30px_60px_-30px_rgb(245_180_0/0.7)] md:p-8 lg:col-span-2">
                            <Counter value={metric.value} decimals={metric.decimals} prefix={metric.prefix} suffix={metric.suffix} className="text-[clamp(2.75rem,4.4vw,4rem)] leading-none" />
                            <p className="mt-3 max-w-[24ch] text-ink-800">{metric.label}</p>
                            <div className="mt-auto pt-6">
                                <Trend />
                            </div>
                        </Tile>
                    )}

                    {sla && (
                        <Tile tone="ocean" className="bg-violet-600 p-7 text-paper-50 shadow-[0_30px_60px_-30px_rgb(84_41_196/0.8)] md:p-8 lg:col-span-2">
                            <SlaBars />
                            <div className="mt-7">
                                <TileText index={1} total={total} title={sla.title} text={sla.text} muted="text-violet-100" />
                            </div>
                        </Tile>
                    )}

                    {contract && (
                        <Tile className="bg-paper-50 p-7 shadow-e1 ring-1 ring-ink-950/[0.06] hover:shadow-e3 md:col-span-2 md:p-9 lg:col-span-6">
                            <div className="grid items-center gap-10 lg:grid-cols-12">
                                <div className="lg:col-span-6">
                                    <TileText index={2} total={total} title={contract.title} text={contract.text} muted="text-[var(--site-muted)]" />
                                </div>
                                <div className="rounded-[var(--radius-xl)] bg-paper-100 p-6 lg:col-span-6">
                                    <Converge />
                                </div>
                            </div>
                        </Tile>
                    )}

                    {/* Poin tambahan dari admin (jika lebih dari tiga) tetap tampil sebagai ubin terang. */}
                    {more.map((v, i) => (
                        <Tile key={v.title} className="bg-paper-50 p-7 shadow-e1 ring-1 ring-ink-950/[0.06] hover:shadow-e3 md:p-8 lg:col-span-3">
                            <TileText index={3 + i} total={total} title={v.title} text={v.text} muted="text-[var(--site-muted)]" />
                        </Tile>
                    ))}
                </Stagger>
            </div>
        </section>
    );
}

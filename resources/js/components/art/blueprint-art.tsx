import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { useDrawing } from '@/lib/drawing';
import { ease } from '@/lib/motion';

export type BlueprintVariant = 'frame' | 'plan' | 'site' | 'section' | 'crane' | 'truss';

const ACCENT = '#ff7f3a';
const VW = 480;
const VH = 360;

type Draw = (delay: number, duration?: number) => Record<string, unknown>;

/** Gelembung as (lingkaran + huruf/angka) seperti pada denah struktur. */
function Bubble({ x, y, label, r = 11 }: { x: number; y: number; label: string; r?: number }) {
    return (
        <g>
            <circle cx={x} cy={y} r={r} stroke="currentColor" strokeOpacity={0.55} strokeWidth={1} />
            <text x={x} y={y + 3.5} textAnchor="middle" className="fill-current font-mono text-[10px]" fillOpacity={0.8}>
                {label}
            </text>
        </g>
    );
}

/** Garis ukur horizontal dengan tanda miring di ujung dan angka di tengah. */
function Dim({ x1, x2, y, label }: { x1: number; x2: number; y: number; label: string }) {
    const { dim } = useDrawing();

    return (
        <g>
            <path d={`M${x1} ${y}H${x2}`} stroke="currentColor" strokeOpacity={0.45} strokeWidth={1} />
            <path d={`M${x1 - 4} ${y + 4}L${x1 + 4} ${y - 4}M${x2 - 4} ${y + 4}L${x2 + 4} ${y - 4}`} stroke="currentColor" strokeOpacity={0.8} strokeWidth={1.2} />
            <text x={(x1 + x2) / 2} y={y - 5} textAnchor="middle" className="fill-current font-mono text-[9px]" fillOpacity={0.6}>
                {dim(label)}
            </text>
        </g>
    );
}

function Level({ x, y, label, accent = false }: { x: number; y: number; label: string; accent?: boolean }) {
    const { dim } = useDrawing();

    return (
        <g>
            <path d={`M${x} ${y}H${x + 58}`} stroke="currentColor" strokeOpacity={0.35} strokeWidth={1} />
            <path d={`M${x + 6} ${y}l-5 -8h10z`} fill={accent ? ACCENT : 'currentColor'} fillOpacity={accent ? 1 : 0.6} />
            <text x={x + 58} y={y - 4} textAnchor="end" className="fill-current font-mono text-[8.5px]" fillOpacity={0.6}>
                {dim(label)}
            </text>
        </g>
    );
}

function Frame({ draw, fade }: { draw: Draw; fade: Draw }) {
    const g = 290;

    return (
        <>
            <m.g {...fade(0.1)}>
                {[70, 410].map((x) => (
                    <path key={x} d={`M${x} 40V${g + 22}`} stroke="currentColor" strokeOpacity={0.18} strokeDasharray="10 4 2 4" />
                ))}
            </m.g>
            <m.path d={`M30 ${g}H450`} stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.5} {...draw(0.05)} />
            <m.path d={`M70 ${g}V150L240 100L410 150V${g}`} stroke="currentColor" strokeWidth={3.5} strokeLinejoin="miter" {...draw(0.2, 1.2)} />
            <m.path d="M70 172L98 150M410 172L382 150M240 100V118" stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.5} {...draw(0.9, 0.5)} />
            <m.path d={`M70 220H410`} stroke={ACCENT} strokeWidth={1.6} strokeDasharray="6 4" {...draw(1.1, 0.7)} />
            <m.path d={`M155 ${g}V125M325 ${g}V125`} stroke="currentColor" strokeOpacity={0.25} strokeWidth={1} {...draw(1, 0.6)} />
            <m.g {...fade(1.2)}>
                {[100, 130, 160, 190, 220, 260, 290, 320, 350, 380].map((x) => {
                    const y = x < 240 ? 150 - ((x - 70) / 170) * 50 : 100 + ((x - 240) / 170) * 50;

                    return <rect key={x} x={x - 2.5} y={y - 7} width={5} height={5} fill="currentColor" fillOpacity={0.55} />;
                })}
                <rect x={300} y={232} width={80} height={g - 232} stroke="currentColor" strokeOpacity={0.45} />
                {[244, 256, 268, 280].map((y) => (
                    <path key={y} d={`M300 ${y}H380`} stroke="currentColor" strokeOpacity={0.18} />
                ))}
                <path d={`M30 ${g}H450V${g + 7}H30Z`} fill="url(#bp-earth)" />
                <Dim x1={70} x2={410} y={316} label="34.000" />
                <Bubble x={70} y={340} label="A" />
                <Bubble x={410} y={340} label="B" />
                <Level x={414} y={150} label="+7.600" accent />
                <Level x={414} y={100} label="+10.200" />
            </m.g>
        </>
    );
}

function Plan({ draw, fade }: { draw: Draw; fade: Draw }) {
    const xs = [80, 190, 300, 410];
    const ys = [70, 160, 250];

    return (
        <>
            {xs.map((x, i) => (
                <m.path key={`x${x}`} d={`M${x} 40V290`} stroke="currentColor" strokeOpacity={0.35} strokeWidth={1} strokeDasharray="10 4 2 4" {...draw(0.1 + i * 0.08, 0.9)} />
            ))}
            {ys.map((y, i) => (
                <m.path key={`y${y}`} d={`M50 ${y}H440`} stroke="currentColor" strokeOpacity={0.35} strokeWidth={1} strokeDasharray="10 4 2 4" {...draw(0.3 + i * 0.08, 0.9)} />
            ))}
            <m.path d="M80 70H300V160H80Z" stroke="currentColor" strokeWidth={2.5} {...draw(0.7, 0.9)} />
            <m.path d="M300 160H410V250H190V160" stroke="currentColor" strokeWidth={2.5} {...draw(0.9, 0.9)} />
            <m.path d="M80 70L190 160M190 70L80 160" stroke={ACCENT} strokeWidth={1.6} {...draw(1.3, 0.6)} />
            <m.g {...fade(1.1)}>
                <rect x={190} y={70} width={110} height={90} fill={ACCENT} fillOpacity={0.12} />
                {xs.flatMap((x) => ys.map((y) => <rect key={`${x}-${y}`} x={x - 5} y={y - 5} width={10} height={10} fill="currentColor" fillOpacity={0.85} />))}
                {xs.map((x, i) => (
                    <Bubble key={`b${x}`} x={x} y={22} label={String(i + 1)} />
                ))}
                {ys.map((y, i) => (
                    <Bubble key={`c${y}`} x={24} y={y} label={'ABC'[i]} />
                ))}
                <Dim x1={80} x2={190} y={318} label="11.000" />
                <Dim x1={190} x2={300} y={318} label="11.000" />
                <Dim x1={300} x2={410} y={318} label="11.000" />
            </m.g>
        </>
    );
}

function Site({ draw, fade }: { draw: Draw; fade: Draw }) {
    const { pick, word } = useDrawing();
    return (
        <>
            <m.path d="M40 60L400 40L440 300L60 320Z" stroke="currentColor" strokeOpacity={0.6} strokeWidth={1.2} strokeDasharray="12 4 2 4" {...draw(0.1, 1.4)} />
            <m.path d="M0 210C120 200 200 240 300 236S440 250 480 246" stroke="currentColor" strokeOpacity={0.3} strokeWidth={14} {...draw(0.3, 1.1)} />
            <m.path d="M90 90H250V180H90Z" stroke="currentColor" strokeWidth={2.5} {...draw(0.5, 0.9)} />
            <m.path d="M280 80H380V170H280Z" stroke="currentColor" strokeWidth={2.5} {...draw(0.65, 0.9)} />
            <m.path d="M110 262H230V300H110Z" stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.8} {...draw(0.8, 0.7)} />
            <m.g {...fade(1.1)}>
                {[110, 130, 150, 170, 190, 210, 230].map((x) => (
                    <path key={x} d={`M${x} 90V180`} stroke="currentColor" strokeOpacity={0.12} />
                ))}
                {[296, 312, 328, 344, 360].map((x) => (
                    <path key={x} d={`M${x} 80V170`} stroke="currentColor" strokeOpacity={0.12} />
                ))}
                {[130, 150, 170, 190, 210].map((x) => (
                    <path key={`p${x}`} d={`M${x} 262V300`} stroke="currentColor" strokeOpacity={0.3} />
                ))}
                {/* panah utara */}
                <g transform="translate(428 92)">
                    <circle r={16} stroke="currentColor" strokeOpacity={0.5} />
                    <path d="M0 -14L6 8L0 3L-6 8Z" fill="currentColor" fillOpacity={0.8} />
                    <text y={-20} textAnchor="middle" className="fill-current font-mono text-[9px]" fillOpacity={0.7}>
                        {word('U', 'N')}
                    </text>
                </g>
            </m.g>
            {/* penanda lokasi */}
            <m.g {...fade(1.5)}>
                <path d="M330 125H460M330 125V20" stroke={ACCENT} strokeOpacity={0.6} strokeDasharray="3 3" />
                <circle cx={330} cy={125} r={18} stroke={ACCENT} strokeWidth={1.5} />
                <circle cx={330} cy={125} r={5} fill={ACCENT} />
                <rect x={354} y={98} width={92} height={18} fill={ACCENT} />
                <text x={400} y={110.5} textAnchor="middle" className="fill-[#0a0c10] font-mono text-[9px]">
                    {pick('06°12′S 106°51′E', '29°45′N 95°22′W')}
                </text>
            </m.g>
        </>
    );
}

function Section({ draw, fade }: { draw: Draw; fade: Draw }) {
    const { pick } = useDrawing();
    return (
        <>
            <defs>
                <pattern id="bp-soil" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                    <path d="M0 0V10" stroke="currentColor" strokeOpacity={0.25} />
                </pattern>
                <pattern id="bp-gravel" width="14" height="10" patternUnits="userSpaceOnUse">
                    <circle cx={4} cy={4} r={1.6} fill="currentColor" fillOpacity={0.35} />
                    <circle cx={11} cy={8} r={1.1} fill="currentColor" fillOpacity={0.3} />
                </pattern>
            </defs>
            <m.g {...fade(0.4)}>
                <rect x={30} y={228} width={420} height={92} fill="url(#bp-soil)" />
                <rect x={30} y={196} width={420} height={32} fill="url(#bp-gravel)" />
            </m.g>
            <m.path d="M30 150H450M30 196H450M30 228H450" stroke="currentColor" strokeOpacity={0.8} strokeWidth={1.5} {...draw(0.1, 1)} />
            <m.path d="M30 150V196M450 150V196" stroke="currentColor" strokeWidth={2} {...draw(0.3, 0.5)} />
            <m.path d="M238 150V196M242 150V196" stroke={ACCENT} strokeWidth={1.6} {...draw(0.9, 0.5)} />
            <m.g {...fade(1)}>
                {Array.from({ length: 13 }, (_, i) => 50 + i * 32).map((x) => (
                    <circle key={`t${x}`} cx={x} cy={162} r={3} fill="currentColor" fillOpacity={0.85} />
                ))}
                {Array.from({ length: 13 }, (_, i) => 50 + i * 32).map((x) => (
                    <circle key={`b${x}`} cx={x} cy={184} r={3} fill="currentColor" fillOpacity={0.85} />
                ))}
                <path d="M40 162H440M40 184H440" stroke="currentColor" strokeOpacity={0.35} />
            </m.g>
            <m.g {...fade(1.3)}>
                <path d="M240 150V96H300" stroke={ACCENT} strokeWidth={1} />
                <circle cx={240} cy={150} r={3} fill={ACCENT} />
                <text x={306} y={99} className="fill-current font-mono text-[9.5px]" fillOpacity={0.85}>
                    SAW CUT · 1/3 t
                </text>
                <path d="M120 162V60H170" stroke="currentColor" strokeOpacity={0.6} strokeWidth={1} />
                <text x={176} y={63} className="fill-current font-mono text-[9.5px]" fillOpacity={0.7}>
                    {pick('D13-150', '#4 @ 6″')}
                </text>
                <path d="M466 150V196" stroke="currentColor" strokeOpacity={0.5} />
                <path d="M462 154L470 146M462 200L470 192" stroke="currentColor" strokeOpacity={0.8} />
                <text x={474} y={176} className="fill-current font-mono text-[9px]" fillOpacity={0.6} transform="rotate(90 474 176)">
                    {pick('200', '8″')}
                </text>
                <Level x={30} y={150} label="±0.000" accent />
            </m.g>
        </>
    );
}

function Crane({ draw, fade }: { draw: Draw; fade: Draw }) {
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
        <>
            <m.path d="M20 310H460" stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.5} {...draw(0.05)} />
            <m.path d="M150 310V80M166 310V80" stroke="currentColor" strokeWidth={2} {...draw(0.2, 1.1)} />
            <m.path d={zigV(150, 166, 80, 310, 16)} stroke="currentColor" strokeOpacity={0.4} {...draw(0.6, 1)} />
            <m.path d="M60 80H450M60 90H450" stroke="currentColor" strokeWidth={1.8} {...draw(0.8, 0.9)} />
            <m.path d={zig(166, 450, 80, 90, 14)} stroke="currentColor" strokeOpacity={0.4} {...draw(1, 0.8)} />
            <m.path d="M158 46V80M158 46L450 80M158 46L60 80" stroke="currentColor" strokeOpacity={0.6} {...draw(1.1, 0.6)} />
            <m.g {...fade(1.3)}>
                <rect x={62} y={91} width={30} height={18} fill="currentColor" fillOpacity={0.5} />
                <rect x={166} y={94} width={22} height={16} stroke="currentColor" strokeOpacity={0.6} />
                <g className="motion-safe:animate-[crane-hook_7s_var(--ease-brand-in-out)_infinite]">
                    <rect x={330} y={88} width={16} height={7} fill="currentColor" />
                    <path d="M338 95V178" stroke="currentColor" strokeOpacity={0.6} />
                    <rect x={312} y={178} width={52} height={14} fill={ACCENT} />
                </g>
                {/* rangka lantai yang sedang dibangun */}
                <path d="M250 310V230M300 310V230M350 310V230M400 310V250M250 270H400M250 230H350" stroke="currentColor" strokeWidth={2.2} />
                <path d="M300 310L350 270M350 310L300 270" stroke={ACCENT} strokeWidth={1.5} />
                {[205, 222].map((x) => (
                    <g key={x} stroke="currentColor" strokeOpacity={0.7}>
                        <circle cx={x} cy={293} r={2.5} />
                        <path d={`M${x} 296V303M${x} 303L${x - 3} 310M${x} 303L${x + 3} 310M${x - 4} 299H${x + 4}`} />
                    </g>
                ))}
                <Level x={404} y={230} label="+8.000" accent />
                <Dim x1={60} x2={450} y={30} label="R 50.000" />
            </m.g>
        </>
    );
}

function Truss({ draw, fade }: { draw: Draw; fade: Draw }) {
    const { pick, word } = useDrawing();
    const zig = (x0: number, x1: number, yTop: number, yBot: number, step: number) => {
        let d = `M${x0} ${yBot}`;

        for (let x = x0, up = true; x < x1; x += step, up = !up) {
            d += `L${Math.min(x + step, x1)} ${up ? yTop : yBot}`;
        }

        return d;
    };

    return (
        <>
            <m.path d="M20 300H460" stroke="currentColor" strokeOpacity={0.7} strokeWidth={1.5} {...draw(0.05)} />
            <m.path d="M50 300V160M240 300V160M430 300V160" stroke="currentColor" strokeWidth={3} {...draw(0.2, 1)} />
            <m.path d="M50 120H430M50 160H430" stroke="currentColor" strokeWidth={2.2} {...draw(0.6, 0.8)} />
            <m.path d={zig(50, 430, 120, 160, 20)} stroke="currentColor" strokeOpacity={0.6} strokeWidth={1.2} {...draw(0.9, 1)} />
            <m.path d="M110 160L50 120M370 160L430 120" stroke={ACCENT} strokeWidth={1.6} {...draw(1.4, 0.5)} />
            <m.g {...fade(1.2)}>
                {[70, 110, 150, 190, 290, 330, 370, 410].map((x) => (
                    <path key={x} d={`M${x} 166V300`} stroke="currentColor" strokeOpacity={0.1} />
                ))}
                <rect x={80} y={232} width={70} height={68} stroke="currentColor" strokeOpacity={0.5} />
                <rect x={300} y={232} width={70} height={68} stroke="currentColor" strokeOpacity={0.5} />
                {[244, 256, 268, 280, 292].map((y) => (
                    <path key={y} d={`M300 ${y}H370`} stroke="currentColor" strokeOpacity={0.2} />
                ))}
                <Dim x1={50} x2={240} y={326} label="21.000" />
                <Dim x1={240} x2={430} y={326} label="21.000" />
                <Bubble x={50} y={348} label="1" r={10} />
                <Bubble x={240} y={348} label="2" r={10} />
                <Bubble x={430} y={348} label="3" r={10} />
                <Level x={400} y={120} label="+12.400" accent />
                <text x={240} y={104} textAnchor="middle" className="fill-current font-mono text-[9px]" fillOpacity={0.6}>
                    {word('RANGKA BATANG', 'ROOF TRUSS')} · {pick('WF 300', 'W12×26')}
                </text>
            </m.g>
        </>
    );
}

const VARIANTS: Record<BlueprintVariant, (p: { draw: Draw; fade: Draw }) => ReactNode> = {
    frame: Frame,
    plan: Plan,
    site: Site,
    section: Section,
    crane: Crane,
    truss: Truss,
};

/**
 * Gambar garis teknis (dekoratif) untuk hero halaman dalam: tergambar garis demi garis
 * seperti gambar kerja. Statis untuk reduced-motion & perangkat lemah.
 */
export function BlueprintArt({ variant, className }: { variant: BlueprintVariant; className?: string }) {
    const { reduced, lowEnd, introReady } = useMotion();
    const still = reduced || lowEnd;
    const draw: Draw = (delay, duration = 0.9) => ({
        initial: still ? false : { pathLength: 0, opacity: 0 },
        animate: introReady ? { pathLength: 1, opacity: 1 } : undefined,
        transition: {
            pathLength: { duration, ease: ease.out, delay: delay + 0.2 },
            opacity: { duration: 0.01, delay: delay + 0.2 },
        },
    });
    const fade: Draw = (delay) => ({
        initial: still ? false : { opacity: 0 },
        animate: introReady ? { opacity: 1 } : undefined,
        transition: { duration: 0.6, delay: delay + 0.2 },
    });
    const Art = VARIANTS[variant];

    return (
        <svg viewBox={`0 0 ${VW} ${VH}`} className={className} fill="none" aria-hidden="true">
            <defs>
                <pattern id="bp-earth" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                    <path d="M0 0V8" stroke="currentColor" strokeOpacity={0.25} />
                </pattern>
            </defs>
            <Art draw={draw} fade={fade} />
        </svg>
    );
}

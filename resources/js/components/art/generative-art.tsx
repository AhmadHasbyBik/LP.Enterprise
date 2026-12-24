import { useId } from 'react';
import { cn } from '@/lib/utils';

/** PRNG deterministik agar komposisi sama di setiap render. */
function rng(seed: number) {
    let s = seed % 2147483647;

    if (s <= 0) {
        s += 2147483646;
    }

    return () => (s = (s * 16807) % 2147483647) / 2147483647;
}

const palettes = [
    { bg: '#121c38', line: '#dbe6fe', soft: '#5d87f7', c: '#ff7f3a' },
    { bg: '#0a0c10', line: '#d1d5db', soft: '#353b47', c: '#ff6114' },
    { bg: '#f3f4f6', line: '#121c38', soft: '#bcd0fd', c: '#ff6114' },
    { bg: '#070c1c', line: '#bcd0fd', soft: '#2753d8', c: '#ffa66d' },
];

type Variant = 'frame' | 'truss' | 'plan' | 'grid';

/**
 * Seni generatif bermerek (pengganti foto stok): gambar kerja rangka portal, rangka batang, denah kolom, dan grid.
 * Dipakai saat gambar konten belum diunggah. GANTI dengan foto asli dari admin.
 */
export function GenerativeArt({ seed = 1, variant, className, label }: { seed?: number; variant?: Variant; className?: string; label?: string }) {
    const uid = useId().replace(/:/g, '');
    const r = rng(seed * 9301 + 49297);
    const p = palettes[seed % palettes.length];
    const v: Variant = variant ?? (['frame', 'truss', 'plan', 'grid'] as Variant[])[seed % 4];
    const W = 800;
    const H = 600;
    const ground = H - 70;

    // Rangka gedung bertingkat dengan jumlah bentang & lantai acak.
    const bays = 3 + Math.floor(r() * 3);
    const floors = 3 + Math.floor(r() * 4);
    const fx0 = 120;
    const bw = (W - 2 * fx0) / bays;
    const fh = (ground - 90) / floors;
    const braced = Math.floor(r() * bays);

    // Rangka batang atap (truss) bentang lebar.
    const panels = 8 + Math.floor(r() * 4) * 2;
    const tx0 = 60;
    const tw = (W - 2 * tx0) / panels;
    const ty = H * (0.38 + r() * 0.1);
    const td = 70 + r() * 40;

    const stroke = { stroke: p.line, fill: 'none' } as const;

    return (
        <svg viewBox={`0 0 ${W} ${H}`} preserveAspectRatio="xMidYMid slice" className={cn('h-full w-full', className)} role={label ? 'img' : undefined} aria-label={label} aria-hidden={label ? undefined : true}>
            <defs>
                <pattern id={`g-${uid}`} width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M40 0H0V40" fill="none" stroke={p.line} strokeOpacity="0.08" strokeWidth="1" />
                </pattern>
                <filter id={`n-${uid}`}>
                    <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" stitchTiles="stitch" />
                    <feColorMatrix values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 0.12 0" />
                </filter>
            </defs>
            <rect width={W} height={H} fill={p.bg} />
            <rect width={W} height={H} fill={`url(#g-${uid})`} />

            {v === 'frame' && (
                <g strokeLinecap="square">
                    <line x1={40} x2={W - 40} y1={ground} y2={ground} {...stroke} strokeOpacity="0.5" strokeWidth="2" />
                    {Array.from({ length: bays + 1 }, (_, i) => (
                        <line key={`c${i}`} x1={fx0 + i * bw} x2={fx0 + i * bw} y1={ground} y2={ground - floors * fh} {...stroke} strokeWidth="7" />
                    ))}
                    {Array.from({ length: floors }, (_, j) => (
                        <line key={`b${j}`} x1={fx0} x2={W - fx0} y1={ground - (j + 1) * fh} y2={ground - (j + 1) * fh} {...stroke} strokeWidth="5" />
                    ))}
                    {Array.from({ length: floors }, (_, j) => (
                        <path
                            key={`x${j}`}
                            d={`M${fx0 + braced * bw} ${ground - j * fh}L${fx0 + (braced + 1) * bw} ${ground - (j + 1) * fh}M${fx0 + (braced + 1) * bw} ${ground - j * fh}L${fx0 + braced * bw} ${ground - (j + 1) * fh}`}
                            stroke={p.c}
                            strokeWidth="3"
                            fill="none"
                        />
                    ))}
                    <path d={`M70 ${ground}V${ground - floors * fh}M60 ${ground}h20M60 ${ground - floors * fh}h20`} {...stroke} strokeOpacity="0.45" strokeWidth="1.5" />
                    <path d={`M${fx0} ${ground + 34}H${W - fx0}M${fx0} ${ground + 24}v20M${W - fx0} ${ground + 24}v20`} {...stroke} strokeOpacity="0.45" strokeWidth="1.5" />
                </g>
            )}

            {v === 'truss' && (
                <g strokeLinecap="round">
                    <line x1={tx0} x2={W - tx0} y1={ty} y2={ty} {...stroke} strokeWidth="6" />
                    <line x1={tx0} x2={W - tx0} y1={ty + td} y2={ty + td} {...stroke} strokeWidth="6" />
                    {Array.from({ length: panels + 1 }, (_, i) => (
                        <line key={`v${i}`} x1={tx0 + i * tw} x2={tx0 + i * tw} y1={ty} y2={ty + td} {...stroke} strokeWidth="3" strokeOpacity="0.8" />
                    ))}
                    {Array.from({ length: panels }, (_, i) => {
                        const left = i < panels / 2;

                        return (
                            <line
                                key={`d${i}`}
                                x1={tx0 + i * tw}
                                x2={tx0 + (i + 1) * tw}
                                y1={left ? ty + td : ty}
                                y2={left ? ty : ty + td}
                                stroke={i === Math.floor(panels / 2) - 1 || i === Math.floor(panels / 2) ? p.c : p.line}
                                strokeWidth="3"
                            />
                        );
                    })}
                    {[tx0, W - tx0].map((x) => (
                        <path key={x} d={`M${x} ${ty + td}V${H}`} {...stroke} strokeWidth="9" />
                    ))}
                    <path d={`M${tx0} ${ty - 40}H${W - tx0}M${tx0} ${ty - 50}v20M${W - tx0} ${ty - 50}v20`} {...stroke} strokeOpacity="0.45" strokeWidth="1.5" />
                </g>
            )}

            {v === 'plan' && (
                <g>
                    {Array.from({ length: 7 }, (_, i) => (
                        <g key={`ax${i}`}>
                            <line x1={100 + i * 100} x2={100 + i * 100} y1={60} y2={H - 60} stroke={p.soft} strokeDasharray="14 6 3 6" strokeWidth="1.5" />
                            <circle cx={100 + i * 100} cy={36} r={16} {...stroke} strokeOpacity="0.6" strokeWidth="1.5" />
                        </g>
                    ))}
                    {Array.from({ length: 4 }, (_, j) => (
                        <line key={`ay${j}`} y1={120 + j * 120} y2={120 + j * 120} x1={60} x2={W - 60} stroke={p.soft} strokeDasharray="14 6 3 6" strokeWidth="1.5" />
                    ))}
                    {Array.from({ length: 7 }, (_, i) =>
                        Array.from({ length: 4 }, (_, j) => <rect key={`k${i}-${j}`} x={100 + i * 100 - 9} y={120 + j * 120 - 9} width={18} height={18} fill={p.line} />),
                    )}
                    <rect x={100 + Math.floor(r() * 4) * 100} y={120 + Math.floor(r() * 2) * 120} width={200} height={120} fill={p.c} fillOpacity="0.85" />
                </g>
            )}

            {v === 'grid' && (
                <>
                    {Array.from({ length: 6 }, (_, i) => {
                        const x = 40 + Math.floor(r() * 9) * 80;
                        const y = 40 + Math.floor(r() * 6) * 80;

                        return <rect key={`s${i}`} x={x} y={y} width={160} height={80 + Math.floor(r() * 2) * 80} fill={i === 2 ? p.c : p.soft} opacity={i === 2 ? 1 : 0.55} />;
                    })}
                    <path d={`M40 ${H - 40}H${W - 40}`} stroke={p.line} strokeOpacity="0.5" strokeWidth="2" />
                </>
            )}

            <rect width={W} height={H} filter={`url(#n-${uid})`} />
        </svg>
    );
}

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
    { bg: '#4721a6', line: '#f2f0f7', soft: '#7246e8', c: '#ffca1f', box: ['#7246e8', '#8f6cf8', '#3a1b85'] },
    { bg: '#0e0a1a', line: '#d0cbdf', soft: '#2e2649', c: '#ffca1f', box: ['#5429c4', '#3e355e', '#211a38'] },
    { bg: '#f2f0f7', line: '#3a1b85', soft: '#d0c1ff', c: '#f5b400', box: ['#5429c4', '#b198ff', '#d0cbdf'] },
    { bg: '#1b0e40', line: '#d0c1ff', soft: '#3a1b85', c: '#ffd84a', box: ['#7246e8', '#4721a6', '#8f6cf8'] },
];

type Variant = 'routes' | 'containers' | 'lanes' | 'grid';

/**
 * Seni generatif bermerek (pengganti foto stok): peta rute antar-hub, tumpukan kontainer, lajur jalan, dan grid titik.
 * Dipakai saat gambar konten belum diunggah. GANTI dengan foto asli dari admin.
 */
export function GenerativeArt({ seed = 1, variant, className, label }: { seed?: number; variant?: Variant; className?: string; label?: string }) {
    const uid = useId().replace(/:/g, '');
    const r = rng(seed * 9301 + 49297);
    const p = palettes[seed % palettes.length];
    const v: Variant = variant ?? (['routes', 'containers', 'lanes', 'grid'] as Variant[])[seed % 4];
    const W = 800;
    const H = 600;

    const hubs = Array.from({ length: 7 }, () => [80 + r() * 640, 70 + r() * 460] as const);
    const links = hubs.slice(1).map((h, i) => [hubs[Math.floor(r() * (i + 1))], h] as const);

    const rows = 5;
    const cw = 150;
    const ch = 64;
    const stacks = Array.from({ length: 5 }, () => 1 + Math.floor(r() * rows));
    const hot = Math.floor(r() * 5);

    return (
        <svg viewBox={`0 0 ${W} ${H}`} preserveAspectRatio="xMidYMid slice" className={cn('h-full w-full', className)} role={label ? 'img' : undefined} aria-label={label} aria-hidden={label ? undefined : true}>
            <defs>
                <pattern id={`g-${uid}`} width="28" height="28" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.6" fill={p.line} fillOpacity="0.16" />
                </pattern>
                <filter id={`n-${uid}`}>
                    <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" stitchTiles="stitch" />
                    <feColorMatrix values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 0.1 0" />
                </filter>
            </defs>
            <rect width={W} height={H} fill={p.bg} />
            <rect width={W} height={H} fill={`url(#g-${uid})`} />

            {v === 'routes' && (
                <g>
                    {links.map(([a, b], i) => {
                        const mx = (a[0] + b[0]) / 2 + (r() - 0.5) * 160;
                        const my = (a[1] + b[1]) / 2 + (r() - 0.5) * 160;

                        return <path key={i} d={`M${a[0]} ${a[1]}Q${mx} ${my} ${b[0]} ${b[1]}`} fill="none" stroke={i === 2 ? p.c : p.line} strokeOpacity={i === 2 ? 1 : 0.45} strokeWidth={i === 2 ? 5 : 2.5} strokeDasharray={i === 2 ? undefined : '10 10'} strokeLinecap="round" />;
                    })}
                    {hubs.map(([x, y], i) => (
                        <g key={`h${i}`}>
                            <circle cx={x} cy={y} r={26} fill={p.soft} fillOpacity="0.6" />
                            <circle cx={x} cy={y} r={10} fill={p.line} />
                        </g>
                    ))}
                </g>
            )}

            {v === 'containers' && (
                <g>
                    {stacks.map((n, i) =>
                        Array.from({ length: n }, (_, j) => {
                            const x = 30 + i * (cw + 8);
                            const y = H - 40 - (j + 1) * (ch + 6);
                            const fill = i === hot && j === n - 1 ? p.c : p.box[(i + j) % p.box.length];

                            return (
                                <g key={`${i}-${j}`}>
                                    <rect x={x} y={y} width={cw} height={ch} rx={4} fill={fill} />
                                    {Array.from({ length: 9 }, (_, k) => (
                                        <rect key={k} x={x + 12 + k * 14.5} y={y + 10} width={4} height={ch - 20} fill="#000" fillOpacity="0.14" />
                                    ))}
                                </g>
                            );
                        }),
                    )}
                    <rect x={0} y={H - 40} width={W} height={40} fill={p.line} fillOpacity="0.15" />
                </g>
            )}

            {v === 'lanes' && (
                <g>
                    <path d={`M${W * 0.42} 0L${W * 0.1} ${H}H${W * 0.9}L${W * 0.58} 0Z`} fill={p.soft} />
                    {Array.from({ length: 7 }, (_, i) => {
                        const t0 = i / 7;
                        const t1 = t0 + 0.06;
                        const y0 = H * t0 * t0;
                        const y1 = H * t1 * t1;

                        return <path key={i} d={`M${W / 2 - 2 - 6 * t0} ${y0}H${W / 2 + 2 + 6 * t0}L${W / 2 + 2 + 6 * t1} ${y1}H${W / 2 - 2 - 6 * t1}Z`} fill={p.c} />;
                    })}
                    <path d={`M${W * 0.42} 0L${W * 0.1} ${H}`} stroke={p.line} strokeWidth="4" strokeOpacity="0.6" />
                    <path d={`M${W * 0.58} 0L${W * 0.9} ${H}`} stroke={p.line} strokeWidth="4" strokeOpacity="0.6" />
                </g>
            )}

            {v === 'grid' && (
                <>
                    {Array.from({ length: 6 }, (_, i) => {
                        const x = 56 + Math.floor(r() * 8) * 84;
                        const y = 56 + Math.floor(r() * 5) * 84;

                        return <rect key={`s${i}`} x={x} y={y} width={84 * (1 + Math.floor(r() * 2))} height={84} rx={12} fill={i === 2 ? p.c : p.soft} opacity={i === 2 ? 1 : 0.7} />;
                    })}
                    <path d={`M40 ${H - 60}H${W - 40}`} stroke={p.c} strokeWidth="4" strokeDasharray="22 14" />
                </>
            )}

            <rect width={W} height={H} filter={`url(#n-${uid})`} />
        </svg>
    );
}

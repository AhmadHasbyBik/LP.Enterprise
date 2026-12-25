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
    { bg: '#11130e', a: '#0a0b08', b: '#7a951f', c: '#c6f05e', line: '#f5f6f1' },
    { bg: '#0a0b08', a: '#181a12', b: '#323628', c: '#ade02f', line: '#d6e39b' },
    { bg: '#e9ebe3', a: '#d5d8cc', b: '#23261b', c: '#8fc514', line: '#0a0b08' },
    { bg: '#1a2408', a: '#2f3f10', b: '#97b136', c: '#c6f05e', line: '#f5f6f1' },
];

type Variant = 'pillars' | 'arcs' | 'ledger' | 'grid';

/**
 * Seni generatif bermerek (pengganti foto stok): komposisi tiang, busur, dan garis ledger.
 * Dipakai saat gambar konten belum diunggah. GANTI dengan foto asli dari admin.
 */
export function GenerativeArt({ seed = 1, variant, className, label }: { seed?: number; variant?: Variant; className?: string; label?: string }) {
    const uid = useId().replace(/:/g, '');
    const r = rng(seed * 9301 + 49297);
    const p = palettes[seed % palettes.length];
    const v: Variant = variant ?? (['pillars', 'arcs', 'ledger', 'grid'] as Variant[])[seed % 4];
    const W = 800;
    const H = 600;

    const count = 5 + Math.floor(r() * 4);
    const pillars = Array.from({ length: count }, (_: unknown, i: number) => {
        const w = W / count;
        const h = H * (0.25 + r() * 0.6);

        return { x: i * w + w * 0.18, w: w * 0.64, h, accent: r() > 0.78 };
    });

    return (
        <svg viewBox={`0 0 ${W} ${H}`} preserveAspectRatio="xMidYMid slice" className={cn('h-full w-full', className)} role={label ? 'img' : undefined} aria-label={label} aria-hidden={label ? undefined : true}>
            <defs>
                <linearGradient id={`g-${uid}`} x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stopColor={p.b} />
                    <stop offset="1" stopColor={p.a} />
                </linearGradient>
                <filter id={`n-${uid}`}>
                    <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" stitchTiles="stitch" />
                    <feColorMatrix values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 0.18 0" />
                </filter>
            </defs>
            <rect width={W} height={H} fill={p.bg} />

            {v === 'pillars' &&
                pillars.map((pl, i) => (
                    <g key={i}>
                        <rect x={pl.x} y={H - pl.h} width={pl.w} height={pl.h} fill={pl.accent ? p.c : `url(#g-${uid})`} />
                        <rect x={pl.x - pl.w * 0.12} y={H - pl.h - 14} width={pl.w * 1.24} height={14} fill={pl.accent ? p.c : p.b} opacity={0.9} />
                    </g>
                ))}

            {v === 'arcs' &&
                Array.from({ length: 7 }, (_, i) => {
                    const rad = 80 + i * 70;

                    return <circle key={i} cx={W * (0.3 + r() * 0.4)} cy={H * 1.05} r={rad} fill="none" stroke={i === 3 ? p.c : p.line} strokeOpacity={i === 3 ? 0.95 : 0.22} strokeWidth={i === 3 ? 10 : 1.5} />;
                })}

            {v === 'ledger' && (
                <>
                    {Array.from({ length: 16 }, (_, i) => (
                        <line key={i} x1="0" x2={W} y1={40 + i * 36} y2={40 + i * 36} stroke={p.line} strokeOpacity="0.18" />
                    ))}
                    {Array.from({ length: 9 }, (_, i) => {
                        const w = 40 + r() * 360;

                        return <rect key={`b${i}`} x={80} y={58 + i * 58} width={w} height={14} fill={i === 4 ? p.c : p.b} opacity={i === 4 ? 1 : 0.8} />;
                    })}
                    <circle cx={W * 0.74} cy={H * 0.42} r={120} fill={p.c} opacity="0.92" />
                </>
            )}

            {v === 'grid' && (
                <>
                    {Array.from({ length: 12 }, (_, i) => (
                        <line key={i} y1="0" y2={H} x1={i * (W / 12)} x2={i * (W / 12)} stroke={p.line} strokeOpacity="0.14" />
                    ))}
                    {Array.from({ length: 6 }, (_, i) => {
                        const x = Math.floor(r() * 10) * (W / 12);
                        const y = Math.floor(r() * 8) * 70;

                        return <rect key={`s${i}`} x={x} y={y} width={W / 6} height={W / 6} fill={i === 2 ? p.c : p.b} opacity={i === 2 ? 1 : 0.7} />;
                    })}
                </>
            )}

            <rect width={W} height={H} filter={`url(#n-${uid})`} />
        </svg>
    );
}

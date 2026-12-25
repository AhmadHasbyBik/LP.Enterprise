import { m } from 'framer-motion';
import { useId } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { ease } from '@/lib/motion';
import { H, HUBS, MODE_STYLE, ROUTES, W, routePath } from '@/lib/network';
import { cn } from '@/lib/utils';

interface NetworkMapProps {
    /** Hub yang disorot (mis. kantor cabang), dengan label opsional yang ditampilkan di samping titik. */
    highlight?: { code: string; label?: string }[];
    className?: string;
    /** Tampilkan kode semua hub (default) atau hanya hub yang disorot. */
    labels?: 'all' | 'highlight';
}

/**
 * Peta jaringan Nusantara versi halaman dalam: rute tergambar saat masuk viewport, kiriman
 * bercahaya mengalir, hub yang disorot berdenyut kuning. Murni dekoratif (aria-hidden).
 */
export function NetworkMap({ highlight = [], className, labels = 'all' }: NetworkMapProps) {
    const { reduced, lowEnd } = useMotion();
    const still = reduced || lowEnd;
    const uid = useId().replace(/:/g, '');
    const hot = new Map(highlight.map((h) => [h.code, h.label]));

    return (
        <svg viewBox={`0 0 ${W} ${H}`} className={cn('h-full w-full overflow-visible', className)} fill="none" aria-hidden="true">
            <defs>
                <linearGradient id="net-road" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0" stopColor="#8f6cf8" />
                    <stop offset="1" stopColor="#ffca1f" />
                </linearGradient>
                <radialGradient id={`${uid}-hub`} cx="0.5" cy="0.5" r="0.5">
                    <stop offset="0" stopColor="#7246e8" stopOpacity="0.55" />
                    <stop offset="1" stopColor="#7246e8" stopOpacity="0" />
                </radialGradient>
                <radialGradient id={`${uid}-hot`} cx="0.5" cy="0.5" r="0.5">
                    <stop offset="0" stopColor="#ffca1f" stopOpacity="0.5" />
                    <stop offset="1" stopColor="#ffca1f" stopOpacity="0" />
                </radialGradient>
            </defs>

            <m.g initial={still ? false : 'hidden'} whileInView="show" viewport={{ once: true, amount: 0.3 }}>
                {ROUTES.map((r, i) => {
                    const s = MODE_STYLE[r.mode];

                    return (
                        <m.path
                            key={`r${i}`}
                            d={routePath(r.from, r.to, r.bend)}
                            stroke={s.stroke}
                            strokeWidth={s.width}
                            strokeLinecap="round"
                            strokeDasharray={s.dash}
                            variants={{ hidden: { pathLength: 0, opacity: 0 }, show: { pathLength: 1, opacity: 1, transition: { duration: 1.3, ease: ease.out, delay: 0.1 + i * 0.05 } } }}
                        />
                    );
                })}

                {Object.entries(HUBS).map(([name, [x, y, kind]], i) => {
                    const isHot = hot.has(name);
                    const label = hot.get(name);
                    const showLabel = labels === 'all' || isHot;

                    return (
                        <m.g
                            key={name}
                            variants={{ hidden: { opacity: 0, scale: 0.4 }, show: { opacity: 1, scale: 1, transition: { duration: 0.6, ease: ease.out, delay: 0.5 + i * 0.04 } } }}
                            style={{ transformOrigin: `${x}px ${y}px` }}
                        >
                            <circle cx={x} cy={y} r={isHot ? 34 : kind === 'major' ? 24 : 15} fill={`url(#${uid}-${isHot ? 'hot' : 'hub'})`} />
                            {(isHot || (kind === 'major' && highlight.length === 0)) && !still && <circle cx={x} cy={y} r={9} className="hub-pulse" stroke={isHot ? '#ffca1f' : '#b198ff'} strokeWidth={1.4} />}
                            <circle cx={x} cy={y} r={isHot ? 7 : kind === 'major' ? 5 : 3.5} fill={isHot ? '#ffca1f' : kind === 'major' ? '#faf9fc' : '#d0c1ff'} stroke="#0e0a1a" strokeWidth={2} />
                            {showLabel && (
                                <text x={x + 12} y={y - 12} fill={isHot ? '#ffe27a' : '#f2f0f7'} fillOpacity={isHot ? 1 : kind === 'major' ? 0.7 : 0.4} className={cn('font-mono tracking-[0.1em]', isHot ? 'text-[15px]' : 'text-[11px]')}>
                                    {name}
                                    {label ? <tspan fill="#f2f0f7" fillOpacity={0.6} className="font-sans text-[13px] tracking-normal">{`  ${label}`}</tspan> : null}
                                </text>
                            )}
                        </m.g>
                    );
                })}
            </m.g>

            {!still &&
                ROUTES.map((r, i) => {
                    const s = MODE_STYLE[r.mode];

                    return (
                        <path
                            key={`c${i}`}
                            d={routePath(r.from, r.to, r.bend)}
                            pathLength={100}
                            stroke={s.comet}
                            strokeWidth={r.mode === 'air' ? 2 : 3}
                            strokeLinecap="round"
                            className="route-comet"
                            style={{ animationDuration: `${s.dur + (i % 4) * 0.7}s`, animationDelay: `${1.2 + i * 0.22}s` }}
                        />
                    );
                })}
        </svg>
    );
}

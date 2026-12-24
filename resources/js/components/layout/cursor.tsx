import { usePage } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';

/**
 * Kursor kontekstual (desktop saja): titik + cincin yang membesar dengan label
 * di atas elemen ber-atribut data-cursor (mis. "Lihat" di kartu proyek).
 */
export function Cursor({ enabled = true }: { enabled?: boolean }) {
    const { reduced, finePointer, lowEnd } = useMotion();
    const page = usePage();
    const t = useT();
    const dot = useRef<HTMLDivElement>(null);
    const ring = useRef<HTMLDivElement>(null);
    const [label, setLabel] = useState<string | null>(null);
    const [visible, setVisible] = useState(false);
    const active = enabled && finePointer && !reduced && !lowEnd;

    useEffect(() => {
        if (!active) {
            return;
        }

        document.documentElement.classList.add('has-cursor');
        let x = -100;
        let y = -100;
        let rx = x;
        let ry = y;
        let raf = 0;

        const move = (e: PointerEvent) => {
            x = e.clientX;
            y = e.clientY;
            setVisible(true);
            const target = (e.target as HTMLElement | null)?.closest<HTMLElement>('[data-cursor]');
            setLabel(target ? target.dataset.cursor || t('common.view') : null);
        };
        const leave = () => setVisible(false);
        const loop = () => {
            rx += (x - rx) * 0.18;
            ry += (y - ry) * 0.18;

            if (dot.current) {
                dot.current.style.transform = `translate3d(${x}px, ${y}px, 0)`;
            }

            if (ring.current) {
                ring.current.style.transform = `translate3d(${rx}px, ${ry}px, 0)`;
            }

            raf = requestAnimationFrame(loop);
        };
        raf = requestAnimationFrame(loop);
        window.addEventListener('pointermove', move, { passive: true });
        document.documentElement.addEventListener('pointerleave', leave);

        return () => {
            cancelAnimationFrame(raf);
            window.removeEventListener('pointermove', move);
            document.documentElement.removeEventListener('pointerleave', leave);
            document.documentElement.classList.remove('has-cursor');
        };
    }, [active, t]);

    useEffect(() => setLabel(null), [page.url]);

    if (!active) {
        return null;
    }

    return (
        <div aria-hidden="true" className={cn('pointer-events-none fixed inset-0 z-[95] transition-opacity duration-300', visible ? 'opacity-100' : 'opacity-0')}>
            <div ref={dot} className="absolute top-0 left-0">
                <span className={cn('-ml-1 -mt-1 block h-2 w-2 rounded-full bg-vermilion-500 transition-transform duration-300', label && 'scale-0')} />
            </div>
            <div ref={ring} className="absolute top-0 left-0">
                <span
                    className={cn(
                        'grid -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full font-mono text-[0.7rem] font-medium tracking-[0.12em] uppercase transition-[width,height,background-color,border-color] duration-500 ease-[var(--ease-saka-out)]',
                        label ? 'h-24 w-24 bg-vermilion-500 text-ink-950' : 'h-9 w-9 border border-ink-950/30 mix-blend-difference',
                    )}
                >
                    {label}
                </span>
            </div>
        </div>
    );
}

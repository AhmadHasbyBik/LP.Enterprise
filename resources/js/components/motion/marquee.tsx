import { useEffect, useRef } from 'react';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { cn } from '@/lib/utils';

interface MarqueeProps {
    children: ReactNode;
    /** piksel per detik */
    speed?: number;
    reverse?: boolean;
    className?: string;
    label?: string;
}

/**
 * Marquee tanpa henti yang melambat halus saat di-hover/fokus, berhenti saat di luar layar,
 * dan menjadi daftar statis untuk reduced-motion.
 */
export function Marquee({ children, speed = 60, reverse = false, className, label }: MarqueeProps) {
    const { reduced } = useMotion();
    const track = useRef<HTMLDivElement>(null);
    const wrap = useRef<HTMLDivElement>(null);

    useEffect(() => {
        if (reduced || !track.current || !wrap.current) {
            return;
        }

        const el = track.current;
        let x = 0;
        let factor = 1;
        let target = 1;
        let last = performance.now();
        let raf = 0;
        let visible = true;

        const loop = (now: number) => {
            const dt = Math.min(64, now - last) / 1000;
            last = now;
            factor += (target - factor) * 0.06;
            const half = el.scrollWidth / 2;
            x += (reverse ? 1 : -1) * speed * factor * dt;

            if (x <= -half) {
                x += half;
            }

            if (x > 0) {
                x -= half;
            }

            el.style.transform = `translate3d(${x}px,0,0)`;

            if (visible) {
                raf = requestAnimationFrame(loop);
            }
        };

        const slow = () => (target = 0.18);
        const resume = () => (target = 1);
        const w = wrap.current;
        w.addEventListener('pointerenter', slow);
        w.addEventListener('pointerleave', resume);
        w.addEventListener('focusin', slow);
        w.addEventListener('focusout', resume);

        const io = new IntersectionObserver(([e]) => {
            visible = e.isIntersecting;

            if (visible) {
                last = performance.now();
                cancelAnimationFrame(raf);
                raf = requestAnimationFrame(loop);
            }
        });
        io.observe(w);

        return () => {
            cancelAnimationFrame(raf);
            io.disconnect();
            w.removeEventListener('pointerenter', slow);
            w.removeEventListener('pointerleave', resume);
            w.removeEventListener('focusin', slow);
            w.removeEventListener('focusout', resume);
        };
    }, [reduced, speed, reverse]);

    if (reduced) {
        return (
            <div className={cn('flex flex-wrap items-center justify-center gap-x-12 gap-y-6', className)} aria-label={label}>
                {children}
            </div>
        );
    }

    return (
        <div ref={wrap} className={cn('mask-fade-x overflow-hidden', className)} aria-label={label} role="region">
            <div ref={track} className="flex w-max items-center will-change-transform">
                <div className="flex shrink-0 items-center">{children}</div>
                <div className="flex shrink-0 items-center" aria-hidden="true" inert>
                    {children}
                </div>
            </div>
        </div>
    );
}

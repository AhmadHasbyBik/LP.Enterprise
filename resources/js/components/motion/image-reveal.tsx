import { m } from 'framer-motion';
import type { Variants } from 'framer-motion';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

interface ImageRevealProps {
    children: ReactNode;
    className?: string;
    delay?: number;
    direction?: 'up' | 'left';
    /** Untuk elemen di atas lipatan (hero): berjalan saat intro selesai, bukan saat masuk viewport. */
    immediate?: boolean;
}

/**
 * Reveal gambar dengan clip-path (tirai naik) + zoom-out halus.
 *
 * Catatan: IntersectionObserver menganggap elemen yang ter-clip penuh (clip-path inset 100%) tidak terlihat,
 * jadi yang diamati adalah pembungkus luar tanpa clip; clip & skala dijalankan lewat variants anak.
 */
export function ImageReveal({ children, className, delay = 0, direction = 'up', immediate = false }: ImageRevealProps) {
    const { reduced, introReady } = useMotion();

    if (reduced) {
        return <div className={cn('overflow-hidden', className)}>{children}</div>;
    }

    const clip: Variants = {
        hidden: { clipPath: direction === 'up' ? 'inset(100% 0% 0% 0%)' : 'inset(0% 100% 0% 0%)' },
        show: { clipPath: 'inset(0% 0% 0% 0%)', transition: { duration: 1.3, ease: ease.emphasis, delay } },
    };
    const zoom: Variants = {
        hidden: { scale: 1.18 },
        show: { scale: 1, transition: { duration: 1.8, ease: ease.out, delay } },
    };
    const trigger = immediate ? { animate: introReady ? 'show' : 'hidden' } : { whileInView: 'show', viewport: { once: true, amount: 0.15 } };

    return (
        <m.div className={cn('overflow-hidden', className)} initial="hidden" {...trigger}>
            <m.div className="h-full w-full overflow-hidden rounded-[inherit]" variants={clip}>
                <m.div className="h-full w-full" variants={zoom}>
                    {children}
                </m.div>
            </m.div>
        </m.div>
    );
}

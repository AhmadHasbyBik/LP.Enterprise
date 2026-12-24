import { m, useScroll, useTransform } from 'framer-motion';
import { useRef } from 'react';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';

/** Lapisan parallax: bergeser `speed` × 100px sepanjang lintasan scroll elemen. */
export function Parallax({ children, speed = 0.2, className }: { children: ReactNode; speed?: number; className?: string }) {
    const { reduced, lowEnd } = useMotion();
    const ref = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start end', 'end start'] });
    const y = useTransform(scrollYProgress, [0, 1], [speed * 100, speed * -100]);

    if (reduced || lowEnd) {
        return <div className={className}>{children}</div>;
    }

    return (
        <m.div ref={ref} className={className} style={{ y }}>
            {children}
        </m.div>
    );
}

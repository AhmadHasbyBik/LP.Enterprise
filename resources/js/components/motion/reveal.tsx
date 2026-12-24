import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { ease } from '@/lib/motion';

interface RevealProps {
    children: ReactNode;
    className?: string;
    delay?: number;
    y?: number;
    as?: 'div' | 'li' | 'section' | 'article' | 'p' | 'span' | 'figure';
    amount?: number;
}

/** Fade + naik halus saat masuk viewport. Konten tetap terlihat tanpa JS / reduced-motion. */
export function Reveal({ children, className, delay = 0, y = 28, as = 'div', amount = 0.2 }: RevealProps) {
    const { reduced } = useMotion();
    const Comp = m[as];

    if (reduced) {
        const Static = as;

        return <Static className={className}>{children}</Static>;
    }

    return (
        <Comp
            className={className}
            initial={{ opacity: 0, y }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true, amount }}
            transition={{ duration: 0.9, ease: ease.out, delay }}
        >
            {children}
        </Comp>
    );
}

/** Kontainer dengan anak yang muncul berurutan (stagger). */
export function Stagger({ children, className, gap = 0.08, as = 'div' }: { children: ReactNode; className?: string; gap?: number; as?: 'div' | 'ul' | 'ol' }) {
    const { reduced } = useMotion();
    const Comp = m[as];

    if (reduced) {
        const Static = as;

        return <Static className={className}>{children}</Static>;
    }

    return (
        <Comp
            className={className}
            initial="hidden"
            whileInView="show"
            viewport={{ once: true, amount: 0.15 }}
            variants={{ hidden: {}, show: { transition: { staggerChildren: gap } } }}
        >
            {children}
        </Comp>
    );
}

export const staggerItem = {
    hidden: { opacity: 0, y: 32 },
    show: { opacity: 1, y: 0, transition: { duration: 0.9, ease: ease.out } },
};

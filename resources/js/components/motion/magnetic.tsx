import { m, useMotionValue, useSpring } from 'framer-motion';
import { useRef } from 'react';
import type { PointerEvent, ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { cn } from '@/lib/utils';

interface MagneticProps {
    children: ReactNode;
    strength?: number;
    className?: string;
}

/** Tombol magnetik: konten tertarik halus ke arah kursor (hanya desktop, bukan reduced-motion). */
export function Magnetic(props: MagneticProps) {
    const { reduced, finePointer, lowEnd } = useMotion();

    if (reduced || !finePointer || lowEnd) {
        return <span className={cn('inline-flex', props.className)}>{props.children}</span>;
    }

    return <MagneticActive {...props} />;
}

/** Pegas hanya dibuat bila efek aktif — perangkat sentuh tidak menanggung biayanya. */
function MagneticActive({ children, strength = 0.35, className }: MagneticProps) {
    const ref = useRef<HTMLSpanElement>(null);
    const x = useMotionValue(0);
    const y = useMotionValue(0);
    const sx = useSpring(x, { stiffness: 220, damping: 18, mass: 0.4 });
    const sy = useSpring(y, { stiffness: 220, damping: 18, mass: 0.4 });

    const onMove = (e: PointerEvent) => {
        const r = ref.current?.getBoundingClientRect();

        if (!r) {
            return;
        }

        x.set((e.clientX - (r.left + r.width / 2)) * strength);
        y.set((e.clientY - (r.top + r.height / 2)) * strength);
    };

    const reset = () => {
        x.set(0);
        y.set(0);
    };

    return (
        <m.span ref={ref} className={cn('inline-flex', className)} style={{ x: sx, y: sy }} onPointerMove={onMove} onPointerLeave={reset}>
            {children}
        </m.span>
    );
}

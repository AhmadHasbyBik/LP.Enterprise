import { m, useMotionValue, useSpring, useTransform } from 'framer-motion';
import type { PointerEvent, ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { cn } from '@/lib/utils';

interface TiltProps {
    children: ReactNode;
    className?: string;
    max?: number;
}

/** Kartu dengan tilt 3D halus mengikuti kursor (maks ±3°). */
export function TiltCard(props: TiltProps) {
    const { reduced, finePointer, lowEnd } = useMotion();

    if (reduced || !finePointer || lowEnd) {
        return <div className={props.className}>{props.children}</div>;
    }

    return <TiltActive {...props} />;
}

function TiltActive({ children, className, max = 3 }: TiltProps) {
    const px = useMotionValue(0.5);
    const py = useMotionValue(0.5);
    const rx = useSpring(useTransform(py, [0, 1], [max, -max]), { stiffness: 160, damping: 20 });
    const ry = useSpring(useTransform(px, [0, 1], [-max, max]), { stiffness: 160, damping: 20 });

    const onMove = (e: PointerEvent<HTMLDivElement>) => {
        const r = e.currentTarget.getBoundingClientRect();
        px.set((e.clientX - r.left) / r.width);
        py.set((e.clientY - r.top) / r.height);
    };

    const reset = () => {
        px.set(0.5);
        py.set(0.5);
    };

    return (
        <m.div className={cn('[transform-style:preserve-3d]', className)} style={{ rotateX: rx, rotateY: ry, transformPerspective: 1200 }} onPointerMove={onMove} onPointerLeave={reset}>
            {children}
        </m.div>
    );
}

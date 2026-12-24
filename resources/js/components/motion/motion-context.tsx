import { createContext, useContext, useEffect, useState } from 'react';
import type { ReactNode } from 'react';
import { isFinePointer, isLowEndDevice, prefersReducedMotion } from '@/lib/motion';

interface MotionState {
    /** Animasi pembuka boleh dimulai (preloader selesai). */
    introReady: boolean;
    setIntroReady: (v: boolean) => void;
    reduced: boolean;
    lowEnd: boolean;
    finePointer: boolean;
}

const MotionContext = createContext<MotionState>({
    introReady: true,
    setIntroReady: () => {},
    reduced: false,
    lowEnd: false,
    finePointer: false,
});

export function MotionProvider({ children }: { children: ReactNode }) {
    const [introReady, setIntroReady] = useState(false);
    const [reduced, setReduced] = useState(() => prefersReducedMotion());
    const [lowEnd] = useState(() => isLowEndDevice());
    const [finePointer] = useState(() => isFinePointer());

    useEffect(() => {
        const mq = window.matchMedia('(prefers-reduced-motion: reduce)');
        const onChange = () => setReduced(mq.matches);
        mq.addEventListener('change', onChange);

        return () => mq.removeEventListener('change', onChange);
    }, []);

    useEffect(() => {
        document.documentElement.classList.toggle('reduced-motion', reduced);
    }, [reduced]);

    return (
        <MotionContext.Provider value={{ introReady, setIntroReady, reduced, lowEnd, finePointer }}>
            {children}
        </MotionContext.Provider>
    );
}

export function useMotion() {
    return useContext(MotionContext);
}

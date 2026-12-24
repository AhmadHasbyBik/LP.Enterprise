import type Lenis from 'lenis';
import { isFinePointer, isLowEndDevice, prefersReducedMotion } from '@/lib/motion';

let lenis: Lenis | null = null;
let rafId = 0;
const listeners = new Set<(l: Lenis) => void>();

/** Lenis smooth scroll (hanya roda mouse/trackpad; nonaktif untuk layar sentuh, reduced-motion & perangkat lemah). */
export async function startSmoothScroll(): Promise<Lenis | null> {
    if (lenis || typeof window === 'undefined' || prefersReducedMotion() || isLowEndDevice() || !isFinePointer()) {
        return lenis;
    }

    const { default: LenisCtor } = await import('lenis');

    lenis = new LenisCtor({
        duration: 1.1,
        easing: (t: number) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        touchMultiplier: 1.2,
    });

    const raf = (time: number) => {
        lenis?.raf(time);
        rafId = requestAnimationFrame(raf);
    };
    rafId = requestAnimationFrame(raf);

    listeners.forEach((cb) => cb(lenis!));

    return lenis;
}

export function stopSmoothScroll(): void {
    cancelAnimationFrame(rafId);
    lenis?.destroy();
    lenis = null;
}

export function getLenis(): Lenis | null {
    return lenis;
}

export function onLenis(cb: (l: Lenis) => void): () => void {
    if (lenis) {
        cb(lenis);
    }

    listeners.add(cb);

    return () => listeners.delete(cb);
}

export function scrollToTop(immediate = true): void {
    if (lenis) {
        lenis.scrollTo(0, { immediate, force: true });
    } else {
        window.scrollTo({ top: 0, behavior: immediate ? 'instant' : 'smooth' });
    }
}

export function scrollToTarget(target: string | HTMLElement, offset = -96): void {
    const el = typeof target === 'string' ? document.querySelector<HTMLElement>(target) : target;

    if (!el) {
        return;
    }

    if (lenis) {
        lenis.scrollTo(el, { offset });
    } else {
        const top = el.getBoundingClientRect().top + window.scrollY + offset;
        window.scrollTo({ top, behavior: prefersReducedMotion() ? 'instant' : 'smooth' });
    }

    el.setAttribute('tabindex', '-1');
    el.focus({ preventScroll: true });
}

export function lockScroll(lock: boolean): void {
    if (lenis) {
        if (lock) {
            lenis.stop();
        } else {
            lenis.start();
        }
    }

    document.documentElement.style.overflow = lock ? 'hidden' : '';
}

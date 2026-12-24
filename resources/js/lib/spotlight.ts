import { isFinePointer, prefersReducedMotion } from '@/lib/motion';

/**
 * Sorotan kartu: satu listener pointermove di dokumen mengisi --mx/--my pada elemen `.spotlight`
 * terdekat (hanya mouse/trackpad, tanpa re-render React). Mengembalikan fungsi pelepas.
 */
export function installSpotlight(): () => void {
    if (typeof window === 'undefined' || !isFinePointer() || prefersReducedMotion()) {
        return () => {};
    }

    let raf = 0;
    let last: PointerEvent | null = null;
    const apply = () => {
        raf = 0;
        const e = last;
        const el = e?.target instanceof Element ? e.target.closest<HTMLElement>('.spotlight') : null;

        if (!e || !el) {
            return;
        }

        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', `${e.clientX - r.left}px`);
        el.style.setProperty('--my', `${e.clientY - r.top}px`);
    };
    const onMove = (e: PointerEvent) => {
        last = e;

        if (!raf) {
            raf = requestAnimationFrame(apply);
        }
    };
    document.addEventListener('pointermove', onMove, { passive: true });

    return () => {
        document.removeEventListener('pointermove', onMove);
        cancelAnimationFrame(raf);
    };
}

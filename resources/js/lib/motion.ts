/** Token motion — selaras dengan DESIGN-SYSTEM.md & resources/css/tokens.css */
export const ease = {
    out: [0.16, 1, 0.3, 1] as const,
    inOut: [0.65, 0, 0.35, 1] as const,
    emphasis: [0.83, 0, 0.17, 1] as const,
};

export const duration = {
    instant: 0.12,
    fast: 0.2,
    base: 0.4,
    slow: 0.7,
    slower: 1.1,
    cinematic: 1.6,
};

export const stagger = {
    words: 0.06,
    lines: 0.1,
    cards: 0.08,
};

export function prefersReducedMotion(): boolean {
    return typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/** Perangkat lemah: efek berat (kursor, parallax berlapis, smooth scroll) dimatikan. */
export function isLowEndDevice(): boolean {
    if (typeof navigator === 'undefined') {
        return false;
    }

    const cores = navigator.hardwareConcurrency ?? 8;
    const memory = navigator.deviceMemory ?? 8;
    const saveData = navigator.connection?.saveData ?? false;
    const slowNet = /(^|-)2g$/.test(navigator.connection?.effectiveType ?? '');

    return cores <= 4 || memory <= 2 || saveData || slowNet;
}

export function isFinePointer(): boolean {
    return typeof window !== 'undefined' && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
}

export function richMotion(): boolean {
    return !prefersReducedMotion() && !isLowEndDevice();
}

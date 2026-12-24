import { router } from '@inertiajs/react';
import { startTransition, useEffect, useState } from 'react';
import type { ReactNode } from 'react';

/**
 * Hanya pemuatan halaman pertama yang ditunda: begitu ada navigasi Inertia,
 * konten langsung dirender (pemulihan posisi gulir tetap akurat).
 */
let initialLoad = typeof window !== 'undefined';
const queue: Array<() => void> = [];
let running = false;

if (typeof window !== 'undefined') {
    router.on('start', () => {
        initialLoad = false;
        // Navigasi dimulai: kosongkan antrean sekaligus.
        queue.splice(0).forEach((run) => run());
    });
}

/** Jalankan satu bagian per frame (+ jeda makrotask) agar setiap commit menjadi tugas pendek. */
function pump(): void {
    if (running) {
        return;
    }

    running = true;
    const step = () => {
        const next = queue.shift();

        if (!next) {
            running = false;

            return;
        }

        next();
        requestAnimationFrame(() => setTimeout(step, 0));
    };
    requestAnimationFrame(() => setTimeout(step, 0));
}

/**
 * Render bagian di bawah lipatan setelah lukisan pertama, satu per satu sebagai transisi React
 * (dipecah per irisan waktu, tidak memblokir input). Hero & LCP tampil lebih dulu.
 */
export function Deferred({ children, placeholder = '100vh' }: { children: ReactNode; placeholder?: string }) {
    const [ready, setReady] = useState(() => !initialLoad);

    useEffect(() => {
        if (ready) {
            return;
        }

        let alive = true;
        queue.push(() => {
            if (alive) {
                startTransition(() => setReady(true));
            }
        });
        pump();

        return () => {
            alive = false;
        };
    }, [ready]);

    return ready ? children : <div aria-hidden="true" style={{ minHeight: placeholder }} />;
}

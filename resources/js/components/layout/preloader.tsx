import { AnimatePresence, m } from 'framer-motion';
import { useEffect, useLayoutEffect, useRef, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { ease } from '@/lib/motion';

const KEY = 'arus:visited';

/**
 * Preloader bermerek (< 1,2 dtk), hanya kunjungan pertama per sesi. Konten tetap dirender
 * di bawahnya (tidak menunda LCP); setelah selesai memicu animasi hero lewat introReady.
 * Angka hitung ditulis langsung ke DOM (tanpa render ulang React per frame).
 *
 * Versi statisnya (#boot-preloader di app.blade.php) sudah tampil sejak HTML tiba; komponen ini
 * mengambil alih di frame yang sama dan melanjutkan hitungan dari waktu navigasi, sehingga pada
 * koneksi lambat preloader menutupi waktu unduh JS, dan pada koneksi cepat tetap < 1,2 dtk.
 */
export function Preloader({ enabled = true }: { enabled?: boolean }) {
    const { reduced, setIntroReady } = useMotion();
    const counter = useRef<HTMLSpanElement>(null);
    const [handoff] = useState(() => {
        const el = typeof document !== 'undefined' ? document.getElementById('boot-preloader') : null;

        return !!el && getComputedStyle(el).display !== 'none';
    });
    const [show, setShow] = useState(() => {
        try {
            return enabled && !reduced && !sessionStorage.getItem(KEY);
        } catch {
            return false;
        }
    });

    // Lepas preloader statis setelah versi React terpasang (frame yang sama, tanpa kedipan).
    useLayoutEffect(() => {
        document.getElementById('boot-preloader')?.remove();
    }, []);

    useEffect(() => {
        try {
            sessionStorage.setItem(KEY, '1');
        } catch {
            /* abaikan */
        }

        if (!show) {
            setIntroReady(true);

            return;
        }

        // Lanjutkan dari preloader statis (dihitung sejak navigasi dimulai).
        const start = handoff ? 0 : performance.now();
        const total = 800;
        let raf = 0;
        let timer = 0;
        const tick = (now: number) => {
            const p = Math.min(1, (now - start) / total);

            if (counter.current) {
                counter.current.textContent = String(Math.round((1 - Math.pow(1 - p, 3)) * 100)).padStart(3, '0');
            }

            if (p < 1) {
                raf = requestAnimationFrame(tick);
            } else {
                setShow(false);
                timer = window.setTimeout(() => setIntroReady(true), 100);
            }
        };
        raf = requestAnimationFrame(tick);

        return () => {
            cancelAnimationFrame(raf);
            window.clearTimeout(timer);
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    return (
        <AnimatePresence>
            {show && (
                <m.div
                    aria-hidden="true"
                    className="fixed inset-0 z-[100] flex items-end justify-between bg-ink-950 p-[var(--spacing-gutter)] text-paper-100"
                    exit={{ clipPath: 'inset(0 0 100% 0)' }}
                    transition={{ duration: 0.5, ease: ease.emphasis }}
                >
                    <div className="flex items-end gap-2">
                        {[0.55, 0.9, 0.7].map((h, i) => (
                            <m.span
                                key={i}
                                className={i === 1 ? 'block h-[var(--h)] w-3 origin-bottom bg-cargo-500' : 'block h-[var(--h)] w-3 origin-bottom bg-paper-100'}
                                style={{ ['--h' as string]: `${h * 4.5}rem` }}
                                initial={handoff ? false : { scaleY: 0 }}
                                animate={{ scaleY: 1 }}
                                transition={{ duration: 0.7, ease: ease.out, delay: i * 0.08 }}
                            />
                        ))}
                        <span className="display ml-4 text-4xl leading-none tracking-[-0.04em]">arus</span>
                    </div>
                    <span ref={counter} className="num text-[clamp(3rem,10vw,8rem)] leading-none">
                        000
                    </span>
                </m.div>
            )}
        </AnimatePresence>
    );
}

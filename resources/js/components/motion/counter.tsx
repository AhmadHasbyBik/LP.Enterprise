import { useEffect, useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { formatNumber, useLocale } from '@/lib/i18n';
import { cn } from '@/lib/utils';

interface CounterProps {
    value: number;
    decimals?: number;
    prefix?: string;
    suffix?: string;
    duration?: number;
    className?: string;
}

/** Angka yang menghitung naik saat terlihat (ease-out expo). */
export function Counter({ value, decimals = 0, prefix = '', suffix = '', duration = 1800, className }: CounterProps) {
    const locale = useLocale();
    const { reduced } = useMotion();
    const ref = useRef<HTMLSpanElement>(null);
    const digits = useRef<HTMLSpanElement>(null);
    const final = `${prefix}${formatNumber(value, locale, decimals)}${suffix}`;

    useEffect(() => {
        const el = ref.current;
        const out = digits.current;

        if (!el || !out) {
            return;
        }

        if (reduced) {
            out.textContent = formatNumber(value, locale, decimals);

            return;
        }

        out.textContent = formatNumber(0, locale, decimals);

        let raf = 0;
        const io = new IntersectionObserver(
            ([entry]) => {
                if (!entry.isIntersecting) {
                    return;
                }

                io.disconnect();
                const start = performance.now();
                const tick = (now: number) => {
                    const p = Math.min(1, (now - start) / duration);
                    const eased = p === 1 ? 1 : 1 - Math.pow(2, -10 * p);
                    // Tulis langsung ke DOM: tidak ada render ulang React per frame.
                    out.textContent = formatNumber(value * eased, locale, decimals);

                    if (p < 1) {
                        raf = requestAnimationFrame(tick);
                    }
                };
                raf = requestAnimationFrame(tick);
            },
            { threshold: 0.4 },
        );
        io.observe(el);

        return () => {
            io.disconnect();
            cancelAnimationFrame(raf);
        };
    }, [value, duration, reduced, locale, decimals]);

    return (
        <span ref={ref} className={cn('num inline-block whitespace-nowrap tabular-nums', className)}>
            <span className="sr-only">{final}</span>
            <span aria-hidden="true">
                {prefix}
                <span ref={digits}>{formatNumber(reduced ? value : 0, locale, decimals)}</span>
                {/\p{L}/u.test(suffix) ? <span className="ml-[0.2em] align-baseline text-[0.38em] tracking-normal">{suffix.trim()}</span> : suffix}
            </span>
        </span>
    );
}

import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

/**
 * Kepala bab ala laporan tahunan: garis rambut yang tergambar dari kiri,
 * nomor bab (§ 01) dan eyebrow di kiri, catatan opsional di kanan.
 */
export function Chapter({ number, label, aside, className }: { number?: number; label: string; aside?: ReactNode; className?: string }) {
    const { reduced } = useMotion();

    return (
        <div className={cn('relative', className)}>
            <m.span
                aria-hidden="true"
                className="absolute inset-x-0 top-0 block h-px origin-left bg-current opacity-25"
                initial={reduced ? false : { scaleX: 0 }}
                whileInView={{ scaleX: 1 }}
                viewport={{ once: true, amount: 1 }}
                transition={{ duration: 1.6, ease: ease.out }}
            />
            <div className="flex items-baseline justify-between gap-6 pt-4">
                <p className="eyebrow flex items-baseline gap-4">
                    {number !== undefined && (
                        <span className="num text-[var(--site-accent-text)]" aria-hidden="true">
                            §&nbsp;{String(number).padStart(2, '0')}
                        </span>
                    )}
                    <span>{label}</span>
                </p>
                {aside && <div className="eyebrow hidden text-right sm:block">{aside}</div>}
            </div>
        </div>
    );
}

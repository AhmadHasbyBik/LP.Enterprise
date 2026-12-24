import { cn } from '@/lib/utils';

/** Tanda tiang (saka): dua tiang dengan balok penopang — bentuk dasar logo. */
export function LogoMark({ className }: { className?: string }) {
    return (
        <svg viewBox="0 0 32 32" className={cn('h-8 w-8', className)} aria-hidden="true" fill="currentColor">
            <rect x="3" y="4" width="26" height="4" rx="1" />
            <rect x="7" y="10" width="5" height="18" rx="1" />
            <rect x="20" y="10" width="5" height="18" rx="1" />
            <rect x="13.5" y="14" width="5" height="14" rx="1" className="text-[var(--site-accent)]" fill="currentColor" />
        </svg>
    );
}

export function Logo({ className, withWordmark = true }: { className?: string; withWordmark?: boolean }) {
    return (
        <span className={cn('inline-flex items-center gap-2.5', className)}>
            <LogoMark className="h-7 w-7 shrink-0" />
            {withWordmark && (
                <span className="display text-[1.6rem] leading-none tracking-[-0.04em]" style={{ fontVariationSettings: "'opsz' 72", fontWeight: 420 }}>
                    saka
                </span>
            )}
        </span>
    );
}

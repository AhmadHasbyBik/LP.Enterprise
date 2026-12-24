import { cn } from '@/lib/utils';

/** Tanda arus: jalur rute berbelok dari titik asal (kuning kargo) menuju panah tujuan — bentuk dasar logo. */
export function LogoMark({ className }: { className?: string }) {
    return (
        <svg viewBox="0 0 32 32" className={cn('h-8 w-8', className)} aria-hidden="true" fill="none" strokeLinecap="round" strokeLinejoin="round">
            <path d="M7 25h5a5 5 0 0 0 5-5v-8a5 5 0 0 1 5-5h5" stroke="currentColor" strokeWidth="3.4" />
            <path d="M23 2.5 27.5 7 23 11.5" stroke="currentColor" strokeWidth="3.4" />
            <circle cx="6.5" cy="25" r="4.2" fill="var(--color-cargo-400)" stroke="currentColor" strokeWidth="2.2" />
        </svg>
    );
}

export function Logo({ className, withWordmark = true }: { className?: string; withWordmark?: boolean }) {
    return (
        <span className={cn('inline-flex items-center gap-2', className)}>
            <LogoMark className="h-7 w-7 shrink-0" />
            {withWordmark && (
                <span className="font-display text-[1.7rem] leading-none tracking-[-0.04em]" style={{ fontStretch: '90%', fontWeight: 760, fontVariationSettings: "'opsz' 48" }}>
                    arus
                </span>
            )}
        </span>
    );
}

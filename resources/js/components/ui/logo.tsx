import { cn } from '@/lib/utils';

/** Tanda rangka: portal baja (dua kolom + balok) dengan satu pengaku diagonal — bentuk dasar logo. */
export function LogoMark({ className }: { className?: string }) {
    return (
        <svg viewBox="0 0 32 32" className={cn('h-8 w-8', className)} aria-hidden="true" fill="none">
            <path d="M5 30V5h22v25" stroke="currentColor" strokeWidth="4" strokeLinejoin="miter" />
            <path d="M7 28 25 9" stroke="var(--site-accent)" strokeWidth="3.5" />
        </svg>
    );
}

export function Logo({ className, withWordmark = true }: { className?: string; withWordmark?: boolean }) {
    return (
        <span className={cn('inline-flex items-center gap-2.5', className)}>
            <LogoMark className="h-7 w-7 shrink-0" />
            {withWordmark && (
                <span className="font-display text-[1.45rem] leading-none tracking-[0.02em] uppercase" style={{ fontStretch: '75%', fontWeight: 760 }}>
                    Rangka
                </span>
            )}
        </span>
    );
}

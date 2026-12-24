import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

export function Eyebrow({ children, className, index }: { children: ReactNode; className?: string; index?: string }) {
    return (
        <p className={cn('eyebrow flex items-center gap-3', className)}>
            {index && <span className="num text-[var(--site-accent)]">{index}</span>}
            <span className={cn(!index && 'eyebrow-dot')}>{children}</span>
        </p>
    );
}

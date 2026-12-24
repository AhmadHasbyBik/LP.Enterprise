import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import type { ComponentProps, ReactNode } from 'react';
import { Magnetic } from '@/components/motion/magnetic';
import { cn } from '@/lib/utils';

type Variant = 'primary' | 'accent' | 'outline' | 'ghost' | 'light';

const variants: Record<Variant, string> = {
    primary: 'bg-ink-950 text-paper-100 hover:bg-steel-700 on-dark:bg-paper-100 on-dark:text-ink-950 on-dark:hover:bg-signal-400',
    accent: 'bg-signal-500 text-ink-950 hover:bg-signal-400',
    outline: 'border border-current/25 text-current hover:border-current hover:bg-current/5',
    ghost: 'text-current hover:bg-current/5',
    light: 'bg-paper-100 text-ink-950 hover:bg-signal-400',
};

interface BaseProps {
    children: ReactNode;
    variant?: Variant;
    size?: 'md' | 'lg';
    icon?: boolean;
    magnetic?: boolean;
    className?: string;
    /** Label pelacakan cta_click (lokasi). */
    cta?: string;
}

function inner(children: ReactNode, icon: boolean) {
    return (
        <>
            <span className="relative">{children}</span>
            {icon && (
                <span className="relative grid h-6 w-6 place-items-center overflow-hidden rounded-full bg-current/10">
                    <ArrowUpRight className="h-3.5 w-3.5 transition-transform duration-500 ease-[var(--ease-brand-out)] group-hover:-translate-y-5 group-hover:translate-x-5" aria-hidden="true" />
                    <ArrowUpRight className="absolute h-3.5 w-3.5 -translate-x-5 translate-y-5 transition-transform duration-500 ease-[var(--ease-brand-out)] group-hover:translate-x-0 group-hover:translate-y-0" aria-hidden="true" />
                </span>
            )}
        </>
    );
}

function classes(variant: Variant, size: 'md' | 'lg', className?: string) {
    return cn(
        'btn-shine group relative inline-flex shrink-0 items-center justify-center gap-3 rounded-full font-medium whitespace-nowrap tracking-[-0.01em] transition-colors duration-300 ease-[var(--ease-brand-out)] focus-visible:outline-offset-4 disabled:pointer-events-none disabled:opacity-50',
        size === 'lg' ? 'h-14 px-7 text-[1.0625rem]' : 'h-11 px-5 text-[0.9375rem]',
        variants[variant],
        className,
    );
}

export function ButtonLink({ children, variant = 'primary', size = 'md', icon = true, magnetic = true, className, cta, external, ...props }: BaseProps & Omit<ComponentProps<typeof Link>, 'className' | 'children' | 'size'> & { external?: boolean }) {
    const cls = classes(variant, size, className);
    const data = cta !== undefined ? { 'data-cta': cta, 'data-cta-location': cta } : {};
    const el = external ? (
        <a href={String(props.href)} className={cls} target="_blank" rel="noopener noreferrer" {...data}>
            {inner(children, icon)}
        </a>
    ) : (
        <Link {...props} className={cls} {...data}>
            {inner(children, icon)}
        </Link>
    );

    return magnetic ? <Magnetic>{el}</Magnetic> : el;
}

export function Button({ children, variant = 'primary', size = 'md', icon = false, magnetic = false, className, cta, ...props }: BaseProps & Omit<ComponentProps<'button'>, 'className' | 'children' | 'size'>) {
    const el = (
        <button className={classes(variant, size, className)} {...(cta !== undefined ? { 'data-cta': cta, 'data-cta-location': cta } : {})} {...props}>
            {inner(children, icon)}
        </button>
    );

    return magnetic ? <Magnetic>{el}</Magnetic> : el;
}

/** Tautan teks dengan panah & garis bawah beranimasi. */
export function ArrowLink({ href, children, className, external }: { href: string; children: ReactNode; className?: string; external?: boolean }) {
    const cls = cn('group inline-flex items-center gap-2 font-medium', className);
    const content = (
        <>
            <span className="link-underline-static">{children}</span>
            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 ease-[var(--ease-brand-out)] group-hover:-translate-y-0.5 group-hover:translate-x-0.5" aria-hidden="true" />
        </>
    );

    return external ? (
        <a href={href} className={cls} target="_blank" rel="noopener noreferrer">
            {content}
        </a>
    ) : (
        <Link href={href} className={cls}>
            {content}
        </Link>
    );
}

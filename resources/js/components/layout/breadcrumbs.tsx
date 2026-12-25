import { Link, usePage } from '@inertiajs/react';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

/** Remah roti bergaya jalur berkas gambar kerja: mono huruf besar, pemisah garis miring oranye. */
export function Breadcrumbs({ className }: { className?: string }) {
    const { seo } = usePage<SharedProps>().props;
    const t = useT();
    const items = seo?.breadcrumbs ?? [];

    if (items.length < 2) {
        return null;
    }

    return (
        <nav aria-label={t('a11y.breadcrumb')} className={cn('font-mono text-[0.68rem] tracking-[0.14em] uppercase', className)}>
            <ol className="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                {items.map((item, i) => {
                    const last = i === items.length - 1;

                    return (
                        <li key={item.url} className="flex min-w-0 items-center gap-2.5">
                            {last ? (
                                <span aria-current="page" className="line-clamp-1 max-w-[42ch] text-[var(--site-fg)]">
                                    {item.name}
                                </span>
                            ) : (
                                <>
                                    <Link href={item.url} className="link-underline text-[var(--site-muted)] hover:text-[var(--site-fg)]">
                                        {item.name}
                                    </Link>
                                    <span aria-hidden="true" className="text-[var(--site-accent)]">
                                        /
                                    </span>
                                </>
                            )}
                        </li>
                    );
                })}
            </ol>
        </nav>
    );
}

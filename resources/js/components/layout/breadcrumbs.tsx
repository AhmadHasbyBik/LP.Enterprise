import { Link, usePage } from '@inertiajs/react';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

export function Breadcrumbs({ className }: { className?: string }) {
    const { seo } = usePage<SharedProps>().props;
    const t = useT();
    const items = seo?.breadcrumbs ?? [];

    if (items.length < 2) {
        return null;
    }

    return (
        <nav aria-label={t('a11y.breadcrumb')} className={cn('font-mono text-xs', className)}>
            <ol className="flex flex-wrap items-center gap-x-2 gap-y-1 opacity-70">
                {items.map((item, i) => {
                    const last = i === items.length - 1;

                    return (
                        <li key={item.url} className="flex items-center gap-2">
                            {last ? (
                                <span aria-current="page" className="line-clamp-1 max-w-[40ch]">
                                    {item.name}
                                </span>
                            ) : (
                                <>
                                    <Link href={item.url} className="link-underline">
                                        {item.name}
                                    </Link>
                                    <span aria-hidden="true">/</span>
                                </>
                            )}
                        </li>
                    );
                })}
            </ol>
        </nav>
    );
}

import { Link, usePage } from '@inertiajs/react';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

/** Remah roti sebagai titik henti rute: titik berongga untuk halaman induk, titik kuning untuk halaman ini. */
export function Breadcrumbs({ className }: { className?: string }) {
    const { seo } = usePage<SharedProps>().props;
    const t = useT();
    const items = seo?.breadcrumbs ?? [];

    if (items.length < 2) {
        return null;
    }

    return (
        <nav aria-label={t('a11y.breadcrumb')} className={cn('max-w-full font-mono text-[0.68rem] tracking-[0.06em]', className)}>
            <ol className="inline-flex max-w-full flex-wrap items-center justify-center gap-x-2.5 gap-y-1.5 rounded-[1.25rem] bg-paper-100/[0.06] px-3.5 py-2 ring-1 ring-paper-100/12 backdrop-blur">
                {items.map((item, i) => {
                    const last = i === items.length - 1;

                    return (
                        <li key={item.url} className="flex min-w-0 items-center gap-2.5">
                            {last ? (
                                <span aria-current="page" className="flex min-w-0 items-center gap-2 text-paper-50">
                                    <span aria-hidden="true" className="relative flex h-2 w-2 shrink-0">
                                        <span className="absolute inset-0 rounded-full bg-cargo-400 motion-safe:animate-ping motion-safe:opacity-60" />
                                        <span className="relative h-2 w-2 rounded-full bg-cargo-400" />
                                    </span>
                                    <span className="line-clamp-1 max-w-[30ch] text-left">{item.name}</span>
                                </span>
                            ) : (
                                <>
                                    <span aria-hidden="true" className="h-2 w-2 shrink-0 rounded-full ring-[1.5px] ring-violet-300/80" />
                                    <Link href={item.url} className="link-underline text-paper-100/70 hover:text-paper-50">
                                        {item.name}
                                    </Link>
                                    <span aria-hidden="true" className="w-5 border-t border-dashed border-paper-100/30" />
                                </>
                            )}
                        </li>
                    );
                })}
            </ol>
        </nav>
    );
}

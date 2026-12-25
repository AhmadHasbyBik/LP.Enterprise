import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PostCard as PostCardType, ServiceCard as ServiceCardType } from '@/types';
import { ProjectPanel } from './home/cases-showcase';
import { ArrowBox, CornerTicks, code } from './sheet';

/** Kartu studi kasus: panel proyek bersudut tajam dengan kode SK, strip industri, dan angka utama. */
export function CaseCard({ item, index = 0, className, sizes }: { item: CaseCardType; index?: number; className?: string; sizes?: string }) {
    return (
        <div className={cn('h-full', className)}>
            <ProjectPanel item={item} index={index + 1} sizes={sizes} />
        </div>
    );
}

/** Baris layanan ringkas (layanan lainnya): kode LY, ikon persegi, judul sempit, ringkasan. */
export function ServiceRow({ item, index }: { item: ServiceCardType; index: number }) {
    return (
        <Link href={item.url} className="group relative isolate grid grid-cols-[auto_1fr_auto] items-center gap-x-5 gap-y-3 border-b hairline py-6 md:grid-cols-12 md:gap-x-8 md:py-7">
            <span aria-hidden="true" className="absolute inset-y-0 -right-[var(--spacing-gutter)] -left-[var(--spacing-gutter)] -z-[1] origin-left scale-x-0 bg-paper-50 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:scale-x-100" />
            <span className="font-mono text-[0.66rem] tracking-[0.14em] text-signal-600 uppercase md:col-span-1">{code('LY', index + 1)}</span>
            <div className="flex min-w-0 items-center gap-4 md:col-span-5">
                <span className="hidden h-10 w-10 shrink-0 place-items-center bg-steel-50 text-steel-700 sm:grid">
                    <DynamicIcon name={item.icon} className="h-[18px] w-[18px]" />
                </span>
                <h3 className="display text-heading-lg uppercase [font-stretch:70%] transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-x-2">{item.title}</h3>
            </div>
            <ArrowBox className="row-span-2 md:order-last md:col-span-1 md:row-span-1 md:justify-self-end" />
            <p className="col-span-2 col-start-1 line-clamp-2 text-[0.9375rem] text-[var(--site-muted)] md:col-span-5 md:col-start-auto">{item.excerpt}</p>
        </Link>
    );
}

/** Kartu "catatan lapangan": garis atas tebal, kode CL, meta mono, gambar bersudut tajam. */
export function PostCard({ item, className, large = false, index }: { item: PostCardType; className?: string; large?: boolean; sharp?: boolean; index?: number }) {
    const t = useT();

    return (
        <article className={cn('group relative flex h-full flex-col border-t-2 border-ink-950 pt-3.5', className)}>
            <div className="flex items-center gap-3 font-mono text-[0.62rem] tracking-[0.14em] uppercase">
                <span className="shrink-0 text-[var(--site-fg)]">{code('CL', index !== undefined ? index + 1 : item.id)}</span>
                <span aria-hidden="true" className="h-3 w-px bg-[var(--site-line)]" />
                {item.category && <span className="truncate text-[var(--site-accent)]">{item.category.name}</span>}
                {item.dateLabel && (
                    <time dateTime={item.date ?? undefined} className="ml-auto shrink-0 text-[var(--site-muted)]">
                        {item.dateLabel}
                    </time>
                )}
            </div>
            <div className="relative mt-3.5 overflow-hidden">
                <Picture
                    image={item.image}
                    seed={item.id + 11}
                    sizes={large ? '(min-width:1024px) 60vw, 92vw' : '(min-width:1024px) 30vw, (min-width:768px) 46vw, 92vw'}
                    className={large ? 'aspect-[16/10]' : 'aspect-[4/3]'}
                    imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]"
                    alt={item.title}
                />
                <CornerTicks className="m-3 text-paper-50 opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
                <span aria-hidden="true" className="absolute bottom-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-full" />
            </div>
            <h3 className={cn('mt-5 text-balance', large ? 'display text-display-md' : 'font-display text-heading-md leading-[1.15] font-semibold tracking-tight [font-stretch:80%]')}>
                <Link href={item.url} className="after:absolute after:inset-0">
                    <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                </Link>
            </h3>
            {large && <p className="mt-4 max-w-[56ch] text-[var(--site-muted)]">{item.excerpt}</p>}
            <div className="mt-auto flex items-center justify-between gap-4 pt-5 font-mono text-[0.62rem] tracking-[0.14em] text-[var(--site-muted)] uppercase">
                <span>{t('common.minutes_read', { n: item.readingTime })}</span>
                <ArrowUpRight className="h-4 w-4 text-[var(--site-fg)] transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
            </div>
        </article>
    );
}

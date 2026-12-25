import { Link } from '@inertiajs/react';
import { ArrowUpRight, TrendingUp } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PostCard as PostCardType, ServiceCard as ServiceCardType } from '@/types';

/** Kartu studi kasus: gambar dengan panel hasil kaca, isi di kartu kabut. `featured` → melebar di desktop. */
export function CaseCard({ item, featured = false, className, sizes = '(min-width: 1024px) 30vw, 90vw' }: { item: CaseCardType; featured?: boolean; className?: string; sizes?: string }) {
    const t = useT();

    return (
        <Link
            href={item.url}
            data-cursor={t('common.view')}
            className={cn(
                'spotlight group relative flex h-full flex-col overflow-hidden rounded-[var(--radius-2xl)] bg-paper-50 text-ink-950 shadow-e2 ring-1 ring-ink-950/[0.06] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1.5 hover:shadow-e4',
                featured && 'lg:flex-row',
                className,
            )}
        >
            <div className={cn('relative overflow-hidden', featured && 'lg:w-[58%]')}>
                <Picture
                    image={item.image}
                    seed={item.id + 3}
                    sizes={featured ? '(min-width:1024px) 50vw, 92vw' : sizes}
                    className={cn('aspect-[4/3]', featured && 'lg:aspect-auto lg:h-full lg:min-h-[26rem]')}
                    imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]"
                    alt={item.title}
                />
                <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/75 via-ink-950/5 to-transparent" />
                {item.service && <span className="absolute top-4 left-4 max-w-[calc(100%-2rem)] truncate rounded-full bg-paper-50/90 px-3 py-1.5 font-mono text-[0.6rem] tracking-[0.12em] text-ink-950 uppercase shadow-e2 backdrop-blur">{item.service}</span>}
                {item.headline && (
                    <div className={cn('absolute right-4 bottom-4 left-4 rounded-[var(--radius-xl)] bg-ink-950/55 px-4 py-3.5 text-paper-50 ring-1 ring-paper-100/15 backdrop-blur-xl', featured && 'lg:right-6 lg:bottom-6 lg:left-6 lg:p-6')}>
                        <p className="flex items-center gap-2 font-mono text-[0.6rem] tracking-[0.14em] text-paper-100/60 uppercase">
                            <TrendingUp className="h-3.5 w-3.5 text-cargo-400" aria-hidden="true" />
                            {t('home.before_after')}
                        </p>
                        <Counter
                            className={cn('mt-2 block leading-none text-cargo-400', featured ? 'text-[1.9rem] lg:text-[clamp(2.5rem,4.5vw,3.75rem)]' : 'text-[1.9rem]')}
                            value={item.headline.value}
                            decimals={item.headline.decimals}
                            prefix={item.headline.prefix}
                            suffix={item.headline.suffix}
                        />
                        <p className="mt-2 line-clamp-2 text-xs text-paper-100/80">{item.headline.label}</p>
                    </div>
                )}
            </div>
            <div className={cn('flex flex-1 flex-col p-6 md:p-7', featured && 'lg:p-10')}>
                <p className="eyebrow text-[0.68rem]">
                    {item.industry}
                    {item.year ? ` · ${item.year}` : ''}
                </p>
                <h3 className={cn('mt-4 font-display font-semibold tracking-tight text-balance', featured ? 'text-[clamp(1.75rem,1.1rem+1.6vw,2.6rem)] leading-[1.04]' : 'line-clamp-4 text-heading-md')} style={{ fontStretch: '92%' }}>
                    {item.title}
                </h3>
                {featured && <p className="mt-5 line-clamp-4 text-stone-600">{item.summary}</p>}
                <div className="mt-auto flex items-center justify-between gap-4 pt-7">
                    <span className="text-sm font-medium">{item.client}</span>
                    <span className="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-cargo-400 group-hover:text-ink-950">
                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                    </span>
                </div>
            </div>
        </Link>
    );
}

/** Ubin layanan ringkas: ikon kuning, judul, ringkasan; menjadi gelap saat hover. */
export function ServiceTile({ item, index }: { item: ServiceCardType; index: number }) {
    const t = useT();

    return (
        <Link
            href={item.url}
            className="spotlight group relative flex h-full flex-col rounded-[var(--radius-2xl)] bg-paper-50 p-6 text-ink-950 shadow-e1 ring-1 ring-ink-950/[0.06] transition-[background-color,color,box-shadow,transform] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1 hover:bg-ink-950 hover:text-paper-100 hover:shadow-e4 md:p-7"
        >
            <div className="flex items-start justify-between gap-4">
                <span className="grid h-12 w-12 place-items-center rounded-2xl bg-violet-50 text-violet-700 transition-colors duration-500 group-hover:bg-cargo-400 group-hover:text-ink-950">
                    <DynamicIcon name={item.icon} className="h-5 w-5" />
                </span>
                <span aria-hidden="true" className="num text-[0.7rem] text-stone-500 group-hover:text-paper-100/50">
                    {String(index + 1).padStart(2, '0')}
                </span>
            </div>
            <h3 className="mt-8 font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                {item.title}
            </h3>
            <p className="mt-3 line-clamp-3 flex-1 text-sm text-stone-600 group-hover:text-paper-100/70">{item.excerpt}</p>
            <span className="mt-6 inline-flex items-center gap-2 text-sm font-medium">
                {t('common.learn_more')}
                <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
            </span>
        </Link>
    );
}

/** Kartu artikel: gambar membulat di dalam kartu kabut, kategori sebagai chip, judul dengan garis bawah hover. */
export function PostCard({ item, className, large = false }: { item: PostCardType; className?: string; large?: boolean }) {
    const t = useT();

    return (
        <article
            className={cn(
                'group relative flex h-full flex-col rounded-[var(--radius-2xl)] bg-paper-50 p-2.5 text-ink-950 shadow-e1 ring-1 ring-ink-950/[0.06] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1 hover:shadow-e3',
                large && 'lg:flex-row lg:items-stretch',
                className,
            )}
        >
            <div className={cn('relative', large && 'lg:w-[58%]')}>
                <Picture
                    image={item.image}
                    seed={item.id + 11}
                    sizes={large ? '(min-width:1024px) 55vw, 92vw' : '(min-width:1024px) 30vw, 92vw'}
                    className={cn('rounded-[calc(var(--radius-2xl)-0.5rem)]', large ? 'aspect-[16/10] lg:aspect-auto lg:h-full lg:min-h-[24rem]' : 'aspect-[16/10]')}
                    imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]"
                    alt={item.title}
                />
                {item.category && <span className="absolute top-3 left-3 rounded-full bg-paper-50/90 px-3 py-1.5 font-mono text-[0.6rem] tracking-[0.12em] text-violet-700 uppercase shadow-e1 backdrop-blur">{item.category.name}</span>}
            </div>
            <div className={cn('flex flex-1 flex-col px-3.5 pt-5 pb-4', large && 'lg:justify-center lg:px-10 lg:py-10')}>
                <div className="flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[0.68rem] text-stone-600">
                    {item.dateLabel && <time dateTime={item.date ?? undefined}>{item.dateLabel}</time>}
                    {item.dateLabel && <span aria-hidden="true" className="h-1 w-1 rounded-full bg-violet-400" />}
                    <span>{t('common.minutes_read', { n: item.readingTime })}</span>
                </div>
                <h3 className={cn('mt-3 font-display font-semibold tracking-tight text-balance', large ? 'text-[clamp(1.75rem,1.1rem+1.8vw,2.85rem)] leading-[1.04]' : 'text-heading-md leading-snug')} style={{ fontStretch: '92%' }}>
                    <Link href={item.url} className="after:absolute after:inset-0 after:rounded-[inherit]">
                        <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                    </Link>
                </h3>
                {large && <p className="mt-5 max-w-[52ch] text-stone-600">{item.excerpt}</p>}
                <div className="mt-auto flex items-center justify-between gap-4 pt-6">
                    {item.author ? <span className="truncate text-sm text-stone-600">{item.author}</span> : <span />}
                    <span aria-hidden="true" className="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-ink-950/[0.05] transition-colors duration-500 group-hover:bg-cargo-400">
                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
                    </span>
                </div>
            </div>
        </article>
    );
}

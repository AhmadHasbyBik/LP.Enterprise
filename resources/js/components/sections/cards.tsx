import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { pad, roman } from '@/components/sections/editorial';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PostCard as PostCardType, ServiceCard as ServiceCardType } from '@/types';

type Heading = 'h2' | 'h3';

const coverLink = 'after:absolute after:inset-0 focus-visible:outline-none [&:focus-visible]:after:outline-2 [&:focus-visible]:after:outline-offset-4 [&:focus-visible]:after:outline-saka-600';

/** Lembar perkara: kepala bernomor bergaris tebal, pelat "Gb.", angka hasil serif raksasa, judul & klien. */
export function CaseCard({ item, index = 0, className, sizes = '(min-width: 1024px) 40vw, 90vw', as: H = 'h3' }: { item: CaseCardType; index?: number; className?: string; sizes?: string; as?: Heading }) {
    const t = useT();

    return (
        <article className={cn('group relative', className)}>
            <p className="flex items-baseline justify-between gap-4 border-t-[1.5px] border-ink-950 pt-3 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">
                <span className="min-w-0 truncate">
                    <span className="text-[var(--site-accent-text)]">No. {pad(index + 1)}</span> · {item.industry}
                </span>
                {item.year && <span className="num shrink-0">{item.year}</span>}
            </p>
            <figure className="mt-5">
                <Picture image={item.image} seed={item.id + 3} sizes={sizes} className="aspect-[4/3] rounded-[4px] shadow-e2 ring-1 ring-ink-950/[0.06]" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-saka-out)] group-hover:scale-[1.04]" alt={item.title} />
            </figure>
            {item.headline && (
                <div className="mt-7 flex items-end justify-between gap-6 border-b hairline pb-6">
                    <Counter value={item.headline.value} decimals={item.headline.decimals} prefix={item.headline.prefix} suffix={item.headline.suffix} className="figure text-[clamp(2.9rem,1.6rem+3.6vw,5.25rem)] leading-[0.85] text-ink-950" />
                    <p className="max-w-[22ch] pb-1 text-right text-[0.85rem] leading-snug text-stone-600">{item.headline.label}</p>
                </div>
            )}
            <H className="mt-6 text-heading-md font-semibold tracking-[-0.02em] text-balance">
                <Link href={item.url} className={coverLink}>
                    <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                </Link>
            </H>
            <div className="mt-4 flex items-center justify-between gap-4">
                <p className="min-w-0 font-mono text-[0.7rem] tracking-[0.1em] text-stone-600 uppercase">
                    {t('common.client')} — <span className="text-ink-950">{item.client}</span>
                </p>
                <span aria-hidden="true" className="grid h-10 w-10 shrink-0 place-items-center rounded-full border hairline transition-colors duration-500 group-hover:border-transparent group-hover:bg-ink-950 group-hover:text-lime-300">
                    <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
                </span>
            </div>
        </article>
    );
}

/** Baris daftar isi (layanan lain): angka Romawi, judul serif, ringkasan, panah. */
export function ServiceRow({ item, index }: { item: ServiceCardType; index: number }) {
    return (
        <Link href={item.url} className="group relative grid grid-cols-[2.5rem_1fr_auto] items-start gap-x-4 border-b hairline py-7 focus-visible:outline-offset-[-2px] md:grid-cols-[4rem_minmax(0,5fr)_minmax(0,4fr)_3rem] md:gap-x-8 md:py-9">
            <span aria-hidden="true" className="absolute inset-y-0 -right-4 -left-4 -z-10 origin-left scale-x-0 rounded-[4px] bg-paper-50 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-x-100 md:-right-6 md:-left-6" />
            <span aria-hidden="true" className="serif-italic pt-1 text-[1.6rem] leading-none text-lime-700">
                {roman(index + 1)}
            </span>
            <h3 className="serif-display text-[clamp(1.6rem,1.2rem+1.4vw,2.5rem)] leading-[1.04] tracking-[-0.03em] transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-2">{item.title}</h3>
            <p className="col-start-2 mt-3 line-clamp-2 text-[0.975rem] text-[var(--site-muted)] md:col-start-3 md:row-start-1 md:mt-1">{item.excerpt}</p>
            <span aria-hidden="true" className="col-start-3 row-start-1 grid h-11 w-11 place-items-center rounded-full border hairline transition-colors duration-500 group-hover:border-transparent group-hover:bg-ink-950 group-hover:text-lime-300 md:col-start-4 md:justify-self-end">
                <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
            </span>
        </Link>
    );
}

/** Kepala metadata artikel: kategori (aksen), tanggal, waktu baca; huruf mono kecil. */
export function PostMeta({ item, className }: { item: PostCardType; className?: string }) {
    const t = useT();

    return (
        <p className={cn('flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase', className)}>
            {item.category && <span className="text-[var(--site-accent-text)]">{item.category.name}</span>}
            {item.dateLabel && (
                <>
                    <span aria-hidden="true">·</span>
                    <time dateTime={item.date ?? undefined}>{item.dateLabel}</time>
                </>
            )}
            <span aria-hidden="true">·</span>
            <span>{t('common.minutes_read', { n: item.readingTime })}</span>
        </p>
    );
}

/** Kartu jurnal: pelat bersudut kecil, metadata bergaris rambut, judul serif. */
export function PostCard({ item, className, large = false, as: H = 'h3' }: { item: PostCardType; className?: string; large?: boolean; as?: Heading }) {
    return (
        <article className={cn('group relative', className)}>
            <Picture image={item.image} seed={item.id + 11} sizes={large ? '(min-width:1024px) 60vw, 92vw' : '(min-width:1024px) 30vw, 92vw'} className={cn('rounded-[4px] ring-1 ring-ink-950/[0.06]', large ? 'aspect-[16/10]' : 'aspect-[4/3]')} imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-saka-out)] group-hover:scale-[1.04]" alt={item.title} />
            <PostMeta item={item} className="mt-5 border-t hairline pt-3" />
            <H className={cn('serif-display mt-4 tracking-[-0.03em] text-balance', large ? 'text-[clamp(2rem,1.3rem+2.4vw,3.6rem)] leading-[1.02]' : 'text-[clamp(1.45rem,1.2rem+0.8vw,1.95rem)] leading-[1.08]')}>
                <Link href={item.url} className={coverLink}>
                    <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                </Link>
            </H>
            {large && <p className="mt-4 max-w-[56ch] text-[var(--site-muted)]">{item.excerpt}</p>}
        </article>
    );
}

/** Entri jurnal dalam daftar: tanggal di kolom kiri, judul serif & ringkasan, kategori, thumbnail kecil. */
export function JournalRow({ item, index, as: H = 'h3' }: { item: PostCardType; index: number; as?: Heading }) {
    const t = useT();

    return (
        <article className="group relative grid grid-cols-[1fr_5.5rem] gap-x-5 gap-y-3 border-b hairline py-8 sm:grid-cols-[1fr_8rem] md:grid-cols-[9rem_minmax(0,1fr)_11rem] md:gap-x-10 md:py-10">
            <span aria-hidden="true" className="absolute inset-y-0 -right-4 -left-4 -z-10 origin-left scale-x-0 rounded-[4px] bg-paper-50 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-x-100 md:-right-6 md:-left-6" />
            <div className="col-span-2 flex items-baseline gap-3 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase md:col-span-1 md:flex-col md:gap-2 md:pt-1.5">
                <span className="num text-[var(--site-accent-text)]">{pad(index)}</span>
                {item.dateLabel && <time dateTime={item.date ?? undefined}>{item.dateLabel}</time>}
            </div>
            <div className="min-w-0">
                {item.category && <p className="mb-3 font-mono text-[0.68rem] tracking-[0.1em] text-[var(--site-accent-text)] uppercase">{item.category.name}</p>}
                <H className="serif-display text-[clamp(1.5rem,1.15rem+1.2vw,2.35rem)] leading-[1.06] tracking-[-0.03em] text-balance">
                    <Link href={item.url} className={coverLink}>
                        <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                    </Link>
                </H>
                <p className="mt-3 line-clamp-2 max-w-[60ch] text-[0.975rem] text-[var(--site-muted)] max-sm:hidden">{item.excerpt}</p>
                <p className="mt-4 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">
                    {t('common.minutes_read', { n: item.readingTime })}
                    {item.author ? ` · ${item.author}` : ''}
                </p>
            </div>
            <Picture image={item.image} seed={item.id + 11} sizes="(min-width:768px) 11rem, 6rem" className="aspect-[4/5] self-start rounded-[3px] ring-1 ring-ink-950/[0.06] md:aspect-[4/3]" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-saka-out)] group-hover:scale-[1.05]" alt={item.title} />
        </article>
    );
}

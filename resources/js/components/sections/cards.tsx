import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { TiltCard } from '@/components/motion/tilt-card';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, PostCard as PostCardType, ServiceCard as ServiceCardType } from '@/types';

export function CaseCard({ item, index = 0, className, sizes = '(min-width: 1024px) 40vw, 90vw' }: { item: CaseCardType; index?: number; className?: string; sizes?: string }) {
    const t = useT();

    return (
        <TiltCard className={className}>
            <Link href={item.url} data-cursor={t('common.view')} className="group block">
                <div className="relative">
                    <Picture image={item.image} seed={item.id + 3} sizes={sizes} className="aspect-[4/3] rounded-[var(--radius-xl)]" imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]" alt={item.title} />
                    {item.headline && (
                        <div className="absolute bottom-4 left-4 rounded-[var(--radius-sm)] bg-paper-50 px-4 py-3 text-ink-950 shadow-e2">
                            <Counter className="text-2xl font-medium" value={item.headline.value} decimals={item.headline.decimals} prefix={item.headline.prefix} suffix={item.headline.suffix} />
                            <p className="mt-0.5 max-w-[22ch] text-xs text-stone-600">{item.headline.label}</p>
                        </div>
                    )}
                </div>
                <div className="mt-5 flex items-start justify-between gap-6">
                    <div>
                        <p className="eyebrow">
                            <span className="num mr-2 text-[var(--site-accent)]">{String(index + 1).padStart(2, '0')}</span>
                            {item.industry}
                        </p>
                        <h3 className="mt-3 text-heading-md font-medium text-balance">{item.title}</h3>
                        <p className="mt-2 text-sm text-[var(--site-muted)]">{item.client}</p>
                    </div>
                    <ArrowUpRight className="mt-1 h-5 w-5 shrink-0 transition-transform duration-500 group-hover:-translate-y-1 group-hover:translate-x-1" aria-hidden="true" />
                </div>
            </Link>
        </TiltCard>
    );
}

export function ServiceRow({ item, index }: { item: ServiceCardType; index: number }) {
    return (
        <Link href={item.url} className="group relative grid grid-cols-[auto_1fr_auto] items-start gap-x-5 gap-y-2 border-b hairline py-8 md:grid-cols-12 md:gap-x-8 md:py-10">
            <span className="num pt-2 text-sm text-[var(--site-muted)] md:col-span-1">{String(index + 1).padStart(2, '0')}</span>
            <div className="md:col-span-6">
                <h3 className="display text-display-md transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-x-3">{item.title}</h3>
            </div>
            <span className="row-span-2 grid h-12 w-12 place-items-center rounded-full border hairline transition-colors duration-500 group-hover:border-transparent group-hover:bg-signal-500 group-hover:text-ink-950 md:order-last md:col-span-1 md:row-span-1 md:justify-self-end">
                <ArrowUpRight className="h-5 w-5 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
            </span>
            <div className="col-start-2 md:col-span-4 md:col-start-auto">
                <p className="text-[var(--site-muted)]">{item.excerpt}</p>
                <div className="mt-4 flex items-center gap-2 text-sm">
                    <DynamicIcon name={item.icon} className="h-4 w-4 text-[var(--site-accent)]" />
                    <span className="text-[var(--site-muted)]">{item.industries.slice(0, 3).join(' · ')}</span>
                </div>
            </div>
        </Link>
    );
}

/** `sharp`: sudut tajam untuk beranda bergaya lembar gambar. */
export function PostCard({ item, className, large = false, sharp = false }: { item: PostCardType; className?: string; large?: boolean; sharp?: boolean }) {
    const t = useT();

    return (
        <article className={cn('group relative', className)}>
            <Picture image={item.image} seed={item.id + 11} sizes={large ? '(min-width:1024px) 60vw, 92vw' : '(min-width:1024px) 30vw, 92vw'} className={cn(sharp ? 'rounded-none' : 'rounded-[var(--radius-xl)]', large ? 'aspect-[16/10]' : 'aspect-[4/3]')} imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]" alt={item.title} />
            <div className="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-xs text-[var(--site-muted)]">
                {item.category && <span className="text-[var(--site-accent)] uppercase tracking-[0.12em]">{item.category.name}</span>}
                {item.dateLabel && <time dateTime={item.date ?? undefined}>{item.dateLabel}</time>}
                <span>{t('common.minutes_read', { n: item.readingTime })}</span>
            </div>
            <h3 className={cn('mt-3 font-medium text-balance', large ? 'display text-display-md' : 'text-heading-md')}>
                <Link href={item.url} className="after:absolute after:inset-0">
                    <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{item.title}</span>
                </Link>
            </h3>
            {large && <p className="mt-4 max-w-[56ch] text-[var(--site-muted)]">{item.excerpt}</p>}
        </article>
    );
}

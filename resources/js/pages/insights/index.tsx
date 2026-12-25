import { Link, router } from '@inertiajs/react';
import { Rss, Search, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { PostCard } from '@/components/sections/cards';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowBox, CornerTicks, SheetLabel, code, pad } from '@/components/sections/sheet';
import { Picture } from '@/components/ui/picture';
import { useLocale, useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { Category, PageData, PostCard as Post } from '@/types';

interface Props {
    page: PageData<{ newsletter_title: string; newsletter_text: string }>;
    posts: { data: Post[]; currentPage: number; lastPage: number; total: number; prev: string | null; next: string | null };
    categories: Category[];
    filters: { category: string | null; q: string; param: string };
    rssUrl: string;
}

/** Catatan pilihan: panel lebar dengan gambar bertanda sudut dan tabel meta. */
function FeaturedNote({ item }: { item: Post }) {
    const t = useT();

    return (
        <article className="group relative grid bg-paper-50 ring-1 ring-ink-950/15 transition-shadow duration-500 hover:shadow-e4 lg:grid-cols-12">
            <div className="relative overflow-hidden lg:col-span-7">
                <Picture image={item.image} seed={item.id + 11} sizes="(min-width:1024px) 55vw, 92vw" className="aspect-[16/10] lg:aspect-auto lg:h-full lg:min-h-[28rem]" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]" alt={item.title} />
                <CornerTicks className="m-5 text-paper-50" size="h-5 w-5" />
                <span className="absolute top-5 left-5 ml-8 bg-signal-400 px-2.5 py-1.5 font-mono text-[0.64rem] tracking-[0.14em] text-ink-950 uppercase">{t('insights.featured')}</span>
            </div>
            <div className="flex flex-col border-t border-ink-950/15 p-7 md:p-10 lg:col-span-5 lg:border-t-0 lg:border-l">
                <p className="font-mono text-[0.66rem] tracking-[0.16em] text-signal-600 uppercase">{code('CL', 1)}</p>
                <h2 className="display mt-4 text-[clamp(1.875rem,1.2rem+1.6vw,2.75rem)] leading-[1.04] tracking-[-0.02em] text-balance">
                    <Link href={item.url} className="after:absolute after:inset-0">
                        {item.title}
                    </Link>
                </h2>
                <p className="mt-5 mb-8 text-[var(--site-muted)]">{item.excerpt}</p>
                <dl className="mt-auto grid grid-cols-3 border-t border-l border-ink-950/12 text-sm [&>div]:border-r [&>div]:border-b [&>div]:border-ink-950/12 [&>div]:px-3 [&>div]:py-2.5">
                    <div>
                        <dt className="font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('insights.categories')}</dt>
                        <dd className="mt-1 truncate font-medium">{item.category?.name ?? '—'}</dd>
                    </div>
                    <div>
                        <dt className="font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('insights.published')}</dt>
                        <dd className="mt-1 truncate font-medium">{item.dateLabel ?? '—'}</dd>
                    </div>
                    <div>
                        <dt className="font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('sheet.insights.read')}</dt>
                        <dd className="mt-1 font-medium">{t('common.minutes_read', { n: item.readingTime })}</dd>
                    </div>
                </dl>
                <span aria-hidden="true" className="mt-6 flex items-center gap-3 self-start font-medium">
                    {t('common.read')}
                    <ArrowBox />
                </span>
            </div>
        </article>
    );
}

export default function InsightsIndex({ page, posts, categories, filters, rssUrl }: Props) {
    const t = useT();
    const locale = useLocale();
    const [q, setQ] = useState(filters.q);
    const timer = useRef<number>(0);
    const base = window.location.pathname;

    const visit = (params: Record<string, string | null>) => {
        const query: Record<string, string> = {};

        if (params.category) {
            query[filters.param] = params.category;
        }

        if (params.q) {
            query.q = params.q;
        }

        router.get(base, query, { preserveState: true, preserveScroll: true, replace: true, only: ['posts', 'filters', 'seo'] });
    };

    useEffect(() => {
        if (q === filters.q) {
            return;
        }

        window.clearTimeout(timer.current);
        timer.current = window.setTimeout(() => visit({ category: filters.category, q }), 350);

        return () => window.clearTimeout(timer.current);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [q]);

    const [featured, ...rest] = posts.data;
    const showFeatured = !filters.q && !filters.category && posts.currentPage === 1 && featured;
    const offset = (posts.currentPage - 1) * Math.max(posts.data.length, 1);

    return (
        <>
            <PageHero
                eyebrow={t('nav.insights')}
                title={page.title}
                lead={page.subtitle}
                sheet="CL—00"
                art="section"
                meta={[
                    { label: t('sheet.insights.notes'), value: pad(posts.total) },
                    { label: t('insights.categories'), value: pad(categories.length) },
                    { label: t('sheet.insights.format'), value: t('sheet.insights.format_value') },
                ]}
            />

            <section className="section section-first">
                <div className="container-site">
                    <SheetLabel index={1} label={t('sheet.insights.log')} code="CL—01" as="h2" />

                    {/* Bilah alat: kategori, pencarian, RSS */}
                    <div className="mt-8 mb-14 flex flex-col gap-4 lg:flex-row lg:items-stretch lg:justify-between">
                        <div role="group" aria-label={t('insights.categories')} className="scrollbar-none -mx-[var(--spacing-gutter)] flex overflow-x-auto px-[var(--spacing-gutter)] lg:mx-0 lg:px-0">
                            <div className="flex border border-ink-950/15">
                                {[{ slug: null as string | null, name: t('common.all'), count: undefined as number | undefined }, ...categories.map((c) => ({ slug: c.slug, name: c.name, count: c.count }))].map((c) => (
                                    <button
                                        key={c.slug ?? 'all'}
                                        type="button"
                                        aria-pressed={filters.category === c.slug}
                                        onClick={() => visit({ category: c.slug, q })}
                                        className={cn('flex h-11 shrink-0 items-center gap-2.5 border-r border-ink-950/15 px-4 text-sm whitespace-nowrap transition-colors last:border-r-0', filters.category === c.slug ? 'bg-ink-950 text-paper-100' : 'bg-paper-50/60 hover:bg-paper-50')}
                                    >
                                        {c.name}
                                        {c.count !== undefined && <span className={cn('num text-[0.65rem]', filters.category === c.slug ? 'text-signal-400' : 'text-stone-500')}>{pad(c.count)}</span>}
                                    </button>
                                ))}
                            </div>
                        </div>
                        <div className="flex items-stretch gap-2">
                            <label className="relative flex h-11 w-full items-center border border-ink-950/15 bg-paper-50 transition-colors focus-within:border-ink-950 lg:w-96">
                                <span className="sr-only">{t('insights.search')}</span>
                                <Search className="pointer-events-none absolute left-3.5 h-4 w-4 opacity-50" aria-hidden="true" />
                                <input type="search" value={q} onChange={(e) => setQ(e.target.value)} placeholder={t('insights.search_placeholder')} className="h-full w-full bg-transparent pr-10 pl-10 text-sm outline-none" />
                                {q && (
                                    <button type="button" onClick={() => setQ('')} className="absolute right-2.5 grid h-6 w-6 place-items-center hover:bg-ink-950/5" aria-label={locale === 'id' ? 'Hapus pencarian' : 'Clear search'}>
                                        <X className="h-3.5 w-3.5" aria-hidden="true" />
                                    </button>
                                )}
                            </label>
                            <a href={rssUrl} className="grid h-11 w-11 shrink-0 place-items-center border border-ink-950/15 transition-colors hover:bg-ink-950 hover:text-paper-50" aria-label={t('insights.rss')} title={t('insights.rss')}>
                                <Rss className="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </div>

                    <p className="sr-only" aria-live="polite">
                        {filters.q ? t('insights.results_for', { n: posts.total, q: filters.q }) : ''}
                    </p>
                    {filters.q && <p className="mb-10 border-l-2 border-signal-500 pl-4 font-mono text-sm text-[var(--site-muted)]">{t('insights.results_for', { n: posts.total, q: filters.q })}</p>}

                    {posts.data.length === 0 ? (
                        <div className="border border-dashed border-ink-950/25 py-24 text-center">
                            <p className="font-mono text-[0.66rem] tracking-[0.16em] text-signal-600 uppercase">CL—∅</p>
                            <p className="mt-4 text-body-lg text-[var(--site-muted)]">{t('insights.no_results')}</p>
                        </div>
                    ) : (
                        <>
                            {showFeatured && (
                                <Reveal className="mb-16">
                                    <FeaturedNote item={featured} />
                                </Reveal>
                            )}
                            <div className="grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
                                {(showFeatured ? rest : posts.data).map((p, i) => (
                                    <Reveal key={p.id} delay={(i % 3) * 0.08} className="h-full">
                                        <PostCard item={p} index={offset + i + (showFeatured ? 1 : 0)} className="[&_h3]:text-[1.375rem]" />
                                    </Reveal>
                                ))}
                            </div>
                        </>
                    )}

                    {posts.lastPage > 1 && (
                        <nav className="mt-20 grid grid-cols-3 items-stretch border border-ink-950/15 font-mono text-[0.7rem] tracking-[0.12em] uppercase" aria-label={locale === 'id' ? 'Paginasi' : 'Pagination'}>
                            {posts.prev ? (
                                <Link href={posts.prev} className="flex items-center gap-2 px-4 py-4 transition-colors hover:bg-ink-950 hover:text-paper-50">
                                    ← {t('common.prev')}
                                </Link>
                            ) : (
                                <span />
                            )}
                            <span className="grid place-items-center border-x border-ink-950/15 text-[var(--site-muted)]">{t('common.page', { current: posts.currentPage, last: posts.lastPage })}</span>
                            {posts.next ? (
                                <Link href={posts.next} className="flex items-center justify-end gap-2 px-4 py-4 transition-colors hover:bg-ink-950 hover:text-paper-50">
                                    {t('common.next')} →
                                </Link>
                            ) : (
                                <span />
                            )}
                        </nav>
                    )}
                </div>
            </section>
        </>
    );
}

import { Link, router } from '@inertiajs/react';
import { Rss, Search, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { PostCard } from '@/components/sections/cards';
import { PageHero } from '@/components/sections/page-hero';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { Category, PageData, PostCard as Post } from '@/types';

interface Props {
    page: PageData<{ newsletter_title: string; newsletter_text: string }>;
    posts: { data: Post[]; currentPage: number; lastPage: number; total: number; prev: string | null; next: string | null };
    categories: Category[];
    filters: { category: string | null; q: string; param: string };
    rssUrl: string;
}

export default function InsightsIndex({ page, posts, categories, filters, rssUrl }: Props) {
    const t = useT();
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

    return (
        <>
            <PageHero eyebrow={t('nav.insights')} title={page.title} lead={page.subtitle} art={10} />

            <section className="pb-[var(--spacing-section)]">
                <div className="container-site">
                    <div className="mb-14 flex flex-col gap-6 border-y hairline py-5 lg:flex-row lg:items-center lg:justify-between">
                        <div role="group" aria-label={t('insights.categories')} className="scrollbar-none -mx-[var(--spacing-gutter)] flex gap-2 overflow-x-auto px-[var(--spacing-gutter)] lg:mx-0 lg:px-0">
                            {[{ slug: null as string | null, name: t('common.all'), count: undefined as number | undefined }, ...categories.map((c) => ({ slug: c.slug, name: c.name, count: c.count }))].map((c) => (
                                <button
                                    key={c.slug ?? 'all'}
                                    type="button"
                                    aria-pressed={filters.category === c.slug}
                                    onClick={() => visit({ category: c.slug, q })}
                                    className={cn('flex h-10 shrink-0 items-center gap-2 rounded-full border px-5 text-sm transition-colors', filters.category === c.slug ? 'border-ink-950 bg-ink-950 text-paper-100' : 'hairline hover:border-ink-950')}
                                >
                                    {c.name}
                                    {c.count !== undefined && <span className="num text-xs opacity-60">{c.count}</span>}
                                </button>
                            ))}
                        </div>
                        <div className="flex items-center gap-4">
                            <label className="relative flex h-11 w-full items-center lg:w-96">
                                <span className="sr-only">{t('insights.search')}</span>
                                <Search className="pointer-events-none absolute left-4 h-4 w-4 opacity-50" aria-hidden="true" />
                                <input
                                    type="search"
                                    value={q}
                                    onChange={(e) => setQ(e.target.value)}
                                    placeholder={t('insights.search_placeholder')}
                                    className="h-full w-full rounded-full border hairline bg-paper-50 pr-10 pl-11 text-sm outline-none focus:border-ink-950"
                                />
                                {q && (
                                    <button type="button" onClick={() => setQ('')} className="absolute right-3 grid h-6 w-6 place-items-center rounded-full hover:bg-ink-950/5" aria-label="Hapus pencarian">
                                        <X className="h-3.5 w-3.5" aria-hidden="true" />
                                    </button>
                                )}
                            </label>
                            <a href={rssUrl} className="grid h-11 w-11 shrink-0 place-items-center rounded-full border hairline hover:border-ink-950" aria-label={t('insights.rss')} title={t('insights.rss')}>
                                <Rss className="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </div>

                    <p className="sr-only" aria-live="polite">
                        {filters.q ? t('insights.results_for', { n: posts.total, q: filters.q }) : ''}
                    </p>
                    {filters.q && <p className="mb-10 font-mono text-sm text-[var(--site-muted)]">{t('insights.results_for', { n: posts.total, q: filters.q })}</p>}

                    {posts.data.length === 0 ? (
                        <p className="py-24 text-center text-body-lg text-[var(--site-muted)]">{t('insights.no_results')}</p>
                    ) : (
                        <>
                            {showFeatured && (
                                <Reveal className="mb-20">
                                    <PostCard item={featured} large />
                                </Reveal>
                            )}
                            <div className="grid gap-x-8 gap-y-14 md:grid-cols-2 lg:grid-cols-3">
                                {(showFeatured ? rest : posts.data).map((p, i) => (
                                    <Reveal key={p.id} delay={(i % 3) * 0.08}>
                                        <PostCard item={p} />
                                    </Reveal>
                                ))}
                            </div>
                        </>
                    )}

                    {posts.lastPage > 1 && (
                        <nav className="mt-20 flex items-center justify-between border-t hairline pt-8 font-mono text-sm" aria-label="Paginasi">
                            {posts.prev ? <Link href={posts.prev} className="link-underline-static">← {t('common.prev')}</Link> : <span />}
                            <span className="text-[var(--site-muted)]">{t('common.page', { current: posts.currentPage, last: posts.lastPage })}</span>
                            {posts.next ? <Link href={posts.next} className="link-underline-static">{t('common.next')} →</Link> : <span />}
                        </nav>
                    )}
                </div>
            </section>
        </>
    );
}

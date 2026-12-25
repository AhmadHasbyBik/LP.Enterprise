import { Link, router } from '@inertiajs/react';
import { Rss, Search, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { PostCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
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

    const chips = [{ slug: null as string | null, name: t('common.all'), count: undefined as number | undefined }, ...categories.map((c) => ({ slug: c.slug, name: c.name, count: c.count }))];

    return (
        <>
            <PageHero
                eyebrow={t('nav.insights')}
                title={page.title}
                lead={page.subtitle}
                bridge="bottom-[calc(var(--spacing-section-sm)+4.5rem)] lg:bottom-[calc(var(--spacing-section-sm)+2.5rem)]"
                panel={
                    <div className="rounded-[clamp(1.5rem,3vw,2.25rem)] bg-[linear-gradient(180deg,#1a1430,#0e0a1a)] p-3 text-paper-100 shadow-[0_50px_120px_-50px_rgb(84_41_196/0.75)] ring-1 ring-paper-100/10 md:p-4">
                        <div className="flex flex-col gap-3 lg:flex-row lg:items-center">
                            <label className="relative flex h-14 w-full shrink-0 items-center lg:w-auto lg:flex-1">
                                <span className="sr-only">{t('insights.search')}</span>
                                <Search className="pointer-events-none absolute left-5 h-5 w-5 text-cargo-400" aria-hidden="true" />
                                <input
                                    type="search"
                                    value={q}
                                    onChange={(e) => setQ(e.target.value)}
                                    placeholder={t('insights.search_placeholder')}
                                    className="h-full w-full rounded-full bg-paper-100/[0.06] pr-12 pl-14 text-[0.95rem] text-paper-50 ring-1 ring-paper-100/12 outline-none placeholder:text-paper-100/45 focus:bg-paper-100/[0.1] focus:ring-cargo-400/70"
                                />
                                {q && (
                                    <button type="button" onClick={() => setQ('')} className="absolute right-3 grid h-8 w-8 place-items-center rounded-full hover:bg-paper-100/10" aria-label={t('insights.clear_search')}>
                                        <X className="h-4 w-4" aria-hidden="true" />
                                    </button>
                                )}
                            </label>
                            <div className="flex min-w-0 items-center gap-2">
                                <div role="group" aria-label={t('insights.categories')} className="rail flex min-w-0 flex-1 gap-2 overflow-x-auto">
                                    {chips.map((c) => {
                                        const on = filters.category === c.slug;

                                        return (
                                            <button
                                                key={c.slug ?? 'all'}
                                                type="button"
                                                aria-pressed={on}
                                                onClick={() => visit({ category: c.slug, q })}
                                                className={cn('flex h-12 shrink-0 items-center gap-2 rounded-full px-5 text-sm ring-1 transition-colors duration-300', on ? 'bg-paper-100 text-ink-950 ring-paper-100' : 'text-paper-100/80 ring-paper-100/12 hover:bg-paper-100/[0.08]')}
                                            >
                                                {c.name}
                                                {c.count !== undefined && <span className={cn('num text-[0.65rem]', on ? 'text-violet-700' : 'text-paper-100/45')}>{c.count}</span>}
                                            </button>
                                        );
                                    })}
                                </div>
                                <a href={rssUrl} className="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-cargo-400 text-ink-950 transition-colors hover:bg-cargo-300" aria-label={t('insights.rss')} title={t('insights.rss')}>
                                    <Rss className="h-4 w-4" aria-hidden="true" />
                                </a>
                            </div>
                        </div>
                    </div>
                }
            />

            <section data-section="insights_list" className="pb-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <p className="sr-only" aria-live="polite">
                        {filters.q ? t('insights.results_for', { n: posts.total, q: filters.q }) : ''}
                    </p>
                    {filters.q && (
                        <p className="mb-10 inline-flex items-center gap-2 rounded-full bg-paper-50 px-4 py-2 font-mono text-xs text-stone-600 ring-1 ring-ink-950/[0.06]">
                            <Search className="h-3.5 w-3.5 text-violet-600" aria-hidden="true" />
                            {t('insights.results_for', { n: posts.total, q: filters.q })}
                        </p>
                    )}

                    {posts.data.length === 0 ? (
                        <div className="mx-auto max-w-md rounded-[var(--radius-2xl)] bg-paper-50 px-8 py-16 text-center shadow-e1 ring-1 ring-ink-950/[0.06]">
                            <span aria-hidden="true" className="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-violet-50 text-violet-700">
                                <Search className="h-5 w-5" />
                            </span>
                            <p className="mt-5 text-body-lg text-stone-600">{t('insights.no_results')}</p>
                        </div>
                    ) : (
                        <>
                            {showFeatured && (
                                <Reveal className="mb-5">
                                    <div className="relative">
                                        <span className="absolute -top-3 right-6 z-[2] rounded-full bg-cargo-400 px-3 py-1.5 font-mono text-[0.6rem] tracking-[0.12em] text-ink-950 uppercase shadow-e2">{t('insights.featured')}</span>
                                        <PostCard item={featured} large />
                                    </div>
                                </Reveal>
                            )}
                            <div className={cn('grid gap-5 md:grid-cols-2', (showFeatured ? rest : posts.data).length % 3 === 0 || (showFeatured ? rest : posts.data).length % 2 === 1 ? 'lg:grid-cols-3' : '')}>
                                {(showFeatured ? rest : posts.data).map((p, i) => (
                                    <Reveal key={p.id} delay={(i % 3) * 0.08}>
                                        <PostCard item={p} />
                                    </Reveal>
                                ))}
                            </div>
                        </>
                    )}

                    {posts.lastPage > 1 && (
                        <nav className="mt-16 flex items-center justify-between gap-4 rounded-full bg-paper-50 p-2 text-sm shadow-e1 ring-1 ring-ink-950/[0.06]" aria-label={t('common.pagination')}>
                            {posts.prev ? (
                                <Link href={posts.prev} className="inline-flex h-11 items-center rounded-full bg-ink-950 px-5 font-medium text-paper-100 transition-colors hover:bg-violet-700">
                                    ← {t('common.prev')}
                                </Link>
                            ) : (
                                <span />
                            )}
                            <span className="num text-xs text-stone-600">{t('common.page', { current: posts.currentPage, last: posts.lastPage })}</span>
                            {posts.next ? (
                                <Link href={posts.next} className="inline-flex h-11 items-center rounded-full bg-ink-950 px-5 font-medium text-paper-100 transition-colors hover:bg-violet-700">
                                    {t('common.next')} →
                                </Link>
                            ) : (
                                <span />
                            )}
                        </nav>
                    )}
                </div>
            </section>

            <CtaBand title={t('insights.cta_title')} text={t('insights.cta_text')} location="insights_cta" />
        </>
    );
}

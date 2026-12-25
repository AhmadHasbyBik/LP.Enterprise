import { Link, router } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Rss, Search, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { JournalRow, PostMeta } from '@/components/sections/cards';
import { pad, PlateCaption } from '@/components/sections/editorial';
import { PageHero } from '@/components/sections/page-hero';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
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
            <PageHero
                chapter={4}
                eyebrow={t('nav.insights')}
                title={page.title}
                lead={page.subtitle}
                meta={[
                    { label: t('editorial.journal.articles'), value: pad(posts.total) },
                    { label: t('insights.categories'), value: pad(categories.length) },
                    ...(posts.data[0]?.dateLabel ? [{ label: t('editorial.journal.latest'), value: posts.data[0].dateLabel }] : []),
                ]}
            />

            <section data-section="insights_list" className="pb-[var(--spacing-section)]">
                <div className="container-site">
                    {/* Indeks kategori + pencarian */}
                    <div className="mb-[clamp(3rem,6vw,5rem)] flex flex-col gap-4 border-b hairline lg:flex-row lg:items-end lg:justify-between lg:gap-10">
                        <div className="flex min-w-0 flex-col gap-1 md:flex-row md:items-end md:gap-8">
                            <p className="eyebrow shrink-0 pt-4 md:pb-3.5">{t('insights.categories')}</p>
                            <div role="group" aria-label={t('insights.categories')} className="scrollbar-none -mx-[var(--spacing-gutter)] flex gap-7 overflow-x-auto px-[var(--spacing-gutter)] md:mx-0 md:px-0">
                                {[{ slug: null as string | null, name: t('common.all'), count: posts.total as number | undefined }, ...categories.map((c) => ({ slug: c.slug, name: c.name, count: c.count }))].map((c) => (
                                    <button key={c.slug ?? 'all'} type="button" aria-pressed={filters.category === c.slug} onClick={() => visit({ category: c.slug, q })} className="index-tab">
                                        {c.name}
                                        {c.count !== undefined && <span className="num text-[0.7rem] opacity-70">{pad(c.count)}</span>}
                                    </button>
                                ))}
                            </div>
                        </div>
                        <div className="flex items-center gap-3 pb-3">
                            <label className="relative flex h-11 w-full items-center lg:w-80">
                                <span className="sr-only">{t('insights.search')}</span>
                                <Search className="pointer-events-none absolute left-0 h-4 w-4 opacity-60" aria-hidden="true" />
                                <input
                                    type="search"
                                    value={q}
                                    onChange={(e) => setQ(e.target.value)}
                                    placeholder={t('insights.search_placeholder')}
                                    className="h-full w-full border-b border-ink-950/25 bg-transparent pr-9 pl-7 text-[0.95rem] outline-none transition-colors placeholder:text-stone-500 focus:border-ink-950 [&::-webkit-search-cancel-button]:hidden"
                                />
                                {q && (
                                    <button type="button" onClick={() => setQ('')} className="absolute right-0 grid h-8 w-8 place-items-center rounded-full hover:bg-ink-950/5" aria-label={t('editorial.journal.clear')}>
                                        <X className="h-3.5 w-3.5" aria-hidden="true" />
                                    </button>
                                )}
                            </label>
                            <a href={rssUrl} className="grid h-11 w-11 shrink-0 place-items-center rounded-full border hairline transition-colors hover:border-ink-950 hover:bg-ink-950 hover:text-lime-300" aria-label={t('insights.rss')} title={t('insights.rss')}>
                                <Rss className="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </div>

                    <p className="sr-only" aria-live="polite">
                        {filters.q ? t('insights.results_for', { n: posts.total, q: filters.q }) : ''}
                    </p>
                    {filters.q && <p className="mb-10 font-mono text-[0.75rem] tracking-[0.08em] text-[var(--site-muted)] uppercase">{t('insights.results_for', { n: posts.total, q: filters.q })}</p>}

                    {posts.data.length === 0 ? (
                        <div className="border-y-[1.5px] border-ink-950 py-24 text-center">
                            <p className="serif-display text-[clamp(1.6rem,1.2rem+1.2vw,2.4rem)] tracking-[-0.03em]">{t('insights.no_results')}</p>
                        </div>
                    ) : (
                        <>
                            {showFeatured && (
                                <Reveal className="mb-[var(--spacing-section-sm)]">
                                    <article className="group relative grid gap-x-14 gap-y-8 lg:grid-cols-12">
                                        <figure className="lg:col-span-7">
                                            <Picture image={featured.image} seed={featured.id + 11} sizes="(min-width:1024px) 55vw, 92vw" className="aspect-[16/10] rounded-[6px] shadow-e3 ring-1 ring-ink-950/[0.06]" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-saka-out)] group-hover:scale-[1.04]" alt={featured.title} />
                                            <PlateCaption index={1} aside={featured.category?.name}>
                                                {t('insights.featured')}
                                            </PlateCaption>
                                        </figure>
                                        <div className="flex flex-col lg:col-span-5">
                                            <p className="eyebrow mb-6 flex items-center gap-3 text-ink-950">
                                                <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-500" />
                                                {t('insights.featured')}
                                            </p>
                                            <PostMeta item={featured} className="border-t-[1.5px] border-ink-950 pt-3" />
                                            <h2 className="serif-display mt-6 text-[clamp(2.1rem,1.3rem+2.6vw,3.9rem)] leading-[1.02] tracking-[-0.035em] text-balance">
                                                <Link href={featured.url} className="after:absolute after:inset-0 focus-visible:outline-none [&:focus-visible]:after:outline-2 [&:focus-visible]:after:outline-offset-4 [&:focus-visible]:after:outline-saka-600">
                                                    <span className="link-underline-static bg-[length:0%_1px] group-hover:bg-[length:100%_1px]">{featured.title}</span>
                                                </Link>
                                            </h2>
                                            <p className="drop-cap mt-6 max-w-[52ch] text-[1.02rem] leading-relaxed text-stone-700">{featured.excerpt}</p>
                                            <div className="mt-auto flex items-center justify-between gap-4 border-t hairline pt-5 max-lg:mt-8">
                                                {featured.author && (
                                                    <p className="font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">
                                                        {t('insights.written_by')} — <span className="text-ink-950">{featured.author}</span>
                                                    </p>
                                                )}
                                                <span aria-hidden="true" className="ml-auto text-sm font-medium">
                                                    <ArrowLinkLabel>{t('common.read')}</ArrowLinkLabel>
                                                </span>
                                            </div>
                                        </div>
                                    </article>
                                </Reveal>
                            )}

                            {(showFeatured ? rest : posts.data).length > 0 && (
                                <>
                                    <div className="flex items-baseline justify-between gap-6 pb-3">
                                        <h2 className="eyebrow text-ink-950">{t('editorial.journal.archive')}</h2>
                                        <p className="eyebrow">{t('common.page', { current: posts.currentPage, last: posts.lastPage })}</p>
                                    </div>
                                    <Stagger as="ol" className="isolate border-t-[1.5px] border-ink-950" gap={0.06}>
                                        {(showFeatured ? rest : posts.data).map((p, i) => (
                                            <m.li key={p.id} variants={staggerItem}>
                                                <JournalRow item={p} index={i + 1 + (showFeatured ? 1 : 0) + (posts.currentPage - 1) * posts.data.length} />
                                            </m.li>
                                        ))}
                                    </Stagger>
                                    <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                                </>
                            )}
                        </>
                    )}

                    {posts.lastPage > 1 && (
                        <nav className="mt-16 grid grid-cols-3 items-center font-mono text-[0.75rem] tracking-[0.08em] uppercase" aria-label={t('editorial.journal.pagination')}>
                            <span>{posts.prev && <Link href={posts.prev} className="link-underline-static">← {t('common.prev')}</Link>}</span>
                            <span className="text-center text-[var(--site-muted)]">{t('common.page', { current: posts.currentPage, last: posts.lastPage })}</span>
                            <span className="text-right">{posts.next && <Link href={posts.next} className="link-underline-static">{t('common.next')} →</Link>}</span>
                        </nav>
                    )}

                    {page.content.newsletter_title && (
                        <Reveal className="mt-[var(--spacing-section-sm)]">
                            <div data-tone="dark" className="grain relative grid gap-8 overflow-hidden rounded-[6px] bg-[linear-gradient(160deg,var(--color-ink-800)_0%,var(--color-ink-950)_60%,var(--color-saka-950)_100%)] px-8 py-12 text-paper-100 md:grid-cols-12 md:items-end md:px-14 md:py-14">
                                <span aria-hidden="true" className="pointer-events-none absolute inset-3 rounded-[3px] border border-lime-300/25" />
                                <div className="relative md:col-span-7">
                                    <p className="mb-5 font-mono text-[0.62rem] tracking-[0.2em] text-lime-300 uppercase">{t('editorial.journal.subscribe')}</p>
                                    <h2 className="serif-display text-[clamp(2rem,1.3rem+2.2vw,3.4rem)] leading-[1.02] tracking-[-0.035em]">{page.content.newsletter_title}</h2>
                                </div>
                                <div className="relative md:col-span-4 md:col-start-9">
                                    {page.content.newsletter_text && <p className="text-paper-100/75">{page.content.newsletter_text}</p>}
                                    <a href={rssUrl} className="group mt-6 inline-flex h-12 items-center gap-3 rounded-full bg-lime-400 pr-2 pl-6 font-medium text-ink-950 transition-colors hover:bg-lime-300">
                                        {t('insights.rss')}
                                        <span aria-hidden="true" className="grid h-8 w-8 place-items-center rounded-full bg-ink-950/10">
                                            <Rss className="h-4 w-4" />
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </Reveal>
                    )}
                </div>
            </section>
        </>
    );
}

/** Label "Baca ↗" dekoratif (tautan sebenarnya ada di judul). */
function ArrowLinkLabel({ children }: { children: string }) {
    return (
        <span className="inline-flex items-center gap-3">
            {children}
            <span className="grid h-10 w-10 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-lime-400 group-hover:text-ink-950">↗</span>
        </span>
    );
}

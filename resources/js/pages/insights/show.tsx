import { Link } from '@inertiajs/react';
import { m, useScroll, useSpring } from 'framer-motion';
import { Check, Link2, Linkedin, Mail } from 'lucide-react';
import { useEffect, useState } from 'react';
import { Breadcrumbs } from '@/components/layout/breadcrumbs';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { PostCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { scrollToTarget } from '@/lib/smooth-scroll';
import { cn } from '@/lib/utils';
import type { PostCard as Post, PostDetail } from '@/types';

function ShareButtons({ title }: { title: string }) {
    const t = useT();
    const [copied, setCopied] = useState(false);
    const url = typeof window !== 'undefined' ? window.location.href : '';
    const enc = encodeURIComponent;
    const links = [
        { name: 'LinkedIn', href: `https://www.linkedin.com/sharing/share-offsite/?url=${enc(url)}`, icon: <Linkedin className="h-4 w-4" aria-hidden="true" /> },
        { name: 'WhatsApp', href: `https://wa.me/?text=${enc(`${title} ${url}`)}`, icon: <WhatsAppIcon className="h-4 w-4" /> },
        { name: 'Email', href: `mailto:?subject=${enc(title)}&body=${enc(url)}`, icon: <Mail className="h-4 w-4" aria-hidden="true" /> },
    ];

    const copy = async () => {
        try {
            await navigator.clipboard.writeText(url);
            setCopied(true);
            track('share', { method: 'copy' });
            window.setTimeout(() => setCopied(false), 2200);
        } catch {
            /* abaikan */
        }
    };

    return (
        <div className="flex flex-wrap items-center gap-2">
            <span className="eyebrow mr-2">{t('common.share')}</span>
            {links.map((l) => (
                <a key={l.name} href={l.href} target="_blank" rel="noopener noreferrer" onClick={() => track('share', { method: l.name })} className="grid h-10 w-10 place-items-center rounded-full border hairline transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={t('insights.share_on', { network: l.name })}>
                    {l.icon}
                </a>
            ))}
            <button type="button" onClick={copy} className="grid h-10 w-10 place-items-center rounded-full border hairline transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={t('common.copy_link')}>
                {copied ? <Check className="h-4 w-4" aria-hidden="true" /> : <Link2 className="h-4 w-4" aria-hidden="true" />}
            </button>
            <span className="sr-only" aria-live="polite">
                {copied ? t('common.copied') : ''}
            </span>
        </div>
    );
}

export default function InsightShow({ post, related, preview }: { post: PostDetail; related: Post[]; preview?: boolean }) {
    const t = useT();
    const { scrollYProgress } = useScroll();
    const progress = useSpring(scrollYProgress, { stiffness: 120, damping: 24, mass: 0.3 });
    const [activeId, setActiveId] = useState<string | null>(post.toc[0]?.id ?? null);

    useEffect(() => {
        const headings = post.toc.map((h) => document.getElementById(h.id)).filter(Boolean) as HTMLElement[];
        const io = new IntersectionObserver(
            (entries) => {
                const visible = entries.filter((e) => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                if (visible[0]) {
                    setActiveId(visible[0].target.id);
                }
            },
            { rootMargin: '-15% 0px -70% 0px' },
        );
        headings.forEach((h) => io.observe(h));

        return () => io.disconnect();
    }, [post.toc]);

    return (
        <>
            <PreviewBanner show={preview} />
            <m.div aria-hidden="true" className="fixed inset-x-0 top-0 z-[60] h-[3px] origin-left bg-vermilion-500" style={{ scaleX: progress }} />

            <article>
                <header className="pt-[calc(var(--header-h)+clamp(2rem,5vw,5rem))]">
                    <div className="container-site">
                        <Breadcrumbs className="mb-10" />
                        <div className="mx-auto max-w-4xl text-center">
                            <div className="mb-8 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 font-mono text-xs text-[var(--site-muted)]">
                                {post.category && (
                                    <Link href={post.category.url} className="text-[var(--site-accent)] uppercase tracking-[0.12em]">
                                        {post.category.name}
                                    </Link>
                                )}
                                {post.dateLabel && <time dateTime={post.date ?? undefined}>{post.dateLabel}</time>}
                                <span>{t('common.minutes_read', { n: post.readingTime })}</span>
                            </div>
                            <SplitReveal text={post.title} as="h1" trigger="intro" className="display text-display-lg" />
                            <Reveal delay={0.3}>
                                <p className="mx-auto mt-8 max-w-[56ch] text-body-lg text-[var(--site-muted)]">{post.excerpt}</p>
                            </Reveal>
                        </div>
                        <Reveal delay={0.4} className="mx-auto mt-14 max-w-6xl">
                            <Picture image={post.image} seed={post.id + 11} priority sizes="(min-width:1280px) 72rem, 100vw" className="aspect-[16/8] rounded-[var(--radius-lg)]" alt={post.title} />
                        </Reveal>
                    </div>
                </header>

                <div className="container-site grid-12 gap-y-12 py-[var(--spacing-section-sm)]">
                    <aside className="col-span-4 md:col-span-3">
                        <div className="md:sticky md:top-[calc(var(--header-h)+1.5rem)]">
                            {post.toc.length > 0 && (
                                <nav aria-label={t('insights.toc')} className="mb-10">
                                    <p className="eyebrow mb-4">{t('insights.toc')}</p>
                                    <ol className="space-y-1 border-l hairline text-sm">
                                        {post.toc.filter((h) => h.level === 2).map((h) => (
                                            <li key={h.id}>
                                                <a
                                                    href={`#${h.id}`}
                                                    onClick={(e) => {
                                                        e.preventDefault();
                                                        scrollToTarget(`#${h.id}`);
                                                        history.replaceState(null, '', `#${h.id}`);
                                                    }}
                                                    className={cn('-ml-px block border-l py-1.5 pl-4 transition-colors', activeId === h.id ? 'border-vermilion-500 text-[var(--site-fg)]' : 'border-transparent text-[var(--site-muted)] hover:text-[var(--site-fg)]')}
                                                    aria-current={activeId === h.id ? 'location' : undefined}
                                                >
                                                    {h.text}
                                                </a>
                                            </li>
                                        ))}
                                    </ol>
                                </nav>
                            )}
                            <ShareButtons title={post.title} />
                        </div>
                    </aside>
                    <div className="col-span-4 md:col-span-7 md:col-start-5">
                        <RichText html={post.body} />
                        {post.authorDetail && (
                            <div className="mt-16 flex items-start gap-5 rounded-[var(--radius-md)] bg-paper-50 p-6 ring-1 ring-ink-950/6">
                                <span className="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-saka-700 font-mono text-paper-100">{post.authorDetail.initials}</span>
                                <div>
                                    <p className="eyebrow mb-1">{t('insights.written_by')}</p>
                                    <p className="font-medium">{post.authorDetail.name}</p>
                                    <p className="text-sm text-[var(--site-muted)]">{post.authorDetail.position}</p>
                                    <p className="mt-3 text-sm text-[var(--site-muted)]">{post.authorDetail.bio}</p>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </article>

            {related.length > 0 && (
                <section className="section border-t hairline">
                    <div className="container-site">
                        <h2 className="display mb-12 text-display-md">{t('insights.related')}</h2>
                        <div className="grid gap-x-8 gap-y-12 md:grid-cols-3">
                            {related.map((p, i) => (
                                <Reveal key={p.id} delay={i * 0.08}>
                                    <PostCard item={p} />
                                </Reveal>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            <CtaBand title={t('insights.cta_title')} text={t('insights.cta_text')} location="article_cta" />
        </>
    );
}

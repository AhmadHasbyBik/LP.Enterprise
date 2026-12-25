import { Link, usePage } from '@inertiajs/react';
import { m, useScroll, useSpring, useTransform } from 'framer-motion';
import { Check, Link2, Linkedin, Mail } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Breadcrumbs } from '@/components/layout/breadcrumbs';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { PostCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { lastWord, pad, PlateCaption, roman, Rule } from '@/components/sections/editorial';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { scrollToTarget } from '@/lib/smooth-scroll';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { PostCard as Post, PostDetail, SharedProps } from '@/types';

function ShareButtons({ title }: { title: string }) {
    const t = useT();
    const { edition, site } = usePage<SharedProps>().props;
    const [copied, setCopied] = useState(false);
    const url = typeof window !== 'undefined' ? window.location.href : '';
    const enc = encodeURIComponent;
    const links = [
        { name: 'LinkedIn', href: `https://www.linkedin.com/sharing/share-offsite/?url=${enc(url)}`, icon: <Linkedin className="h-4 w-4" aria-hidden="true" /> },
        { name: 'WhatsApp', href: `https://wa.me/?text=${enc(`${title} ${url}`)}`, icon: <WhatsAppIcon className="h-4 w-4" /> },
        { name: 'Email', href: `mailto:?subject=${enc(title)}&body=${enc(url)}`, icon: <Mail className="h-4 w-4" aria-hidden="true" /> },
        // Edisi internasional: WhatsApp hanya muncul bila nomornya diisi di Pengaturan.
    ].filter((l) => l.name !== 'WhatsApp' || edition === 'id' || site.whatsapp);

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
            <span className="eyebrow mr-2 w-full pb-1">{t('common.share')}</span>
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
    const { reduced, introReady } = useMotion();
    const body = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({ target: body, offset: ['start 30%', 'end 70%'] });
    const progress = useSpring(scrollYProgress, { stiffness: 120, damping: 24, mass: 0.3 });
    const percent = useTransform(scrollYProgress, (v) => `${Math.round(Math.min(1, Math.max(0, v)) * 100)}%`);
    const [activeId, setActiveId] = useState<string | null>(post.toc[0]?.id ?? null);
    const toc = post.toc.filter((h) => h.level === 2);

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

    const byline = [
        post.authorDetail ? { label: t('insights.written_by'), value: post.authorDetail.name, note: post.authorDetail.position } : post.author ? { label: t('insights.written_by'), value: post.author } : null,
        post.dateLabel ? { label: t('insights.published'), value: post.dateLabel } : null,
        { label: t('editorial.journal.reading'), value: t('common.minutes_read', { n: post.readingTime }) },
        post.category ? { label: t('insights.categories'), value: post.category.name, href: post.category.url } : null,
    ].filter(Boolean) as { label: string; value: string; note?: string; href?: string }[];

    return (
        <>
            <PreviewBanner show={preview} />

            <article>
                <header className="relative overflow-hidden bg-paper-100 text-ink-950">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="ledger-columns absolute inset-0 opacity-40 [mask-image:linear-gradient(to_bottom,transparent,#000_15%,#000_45%,transparent_70%)]" />
                        <div className="absolute top-[2%] right-[-14%] h-[60vh] w-[48vw] rounded-full bg-lime-300/20 blur-[140px]" />
                    </div>
                    <div className="container-site relative pt-[calc(var(--header-h)+clamp(2.25rem,4.5vw,4rem))]">
                        <Rule strong intro />
                        <div className="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                            <p className="eyebrow flex items-center gap-3 text-ink-950">
                                <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-500" />
                                <span className="num shrink-0 whitespace-nowrap text-[var(--site-accent-text)]">§ {roman(4)}</span>
                                {post.category ? (
                                    <Link href={post.category.url} className="link-underline">
                                        {post.category.name}
                                    </Link>
                                ) : (
                                    t('nav.insights')
                                )}
                            </p>
                            <Breadcrumbs className="text-[0.72rem] tracking-[0.04em] sm:text-right" />
                        </div>
                        <Rule delay={0.15} intro />

                        <div className="grid gap-y-8 pt-[clamp(2.5rem,5vw,4.5rem)] lg:grid-cols-12 lg:gap-x-10">
                            <SplitReveal text={post.title} as="h1" trigger="intro" delay={0.05} emphasis={[lastWord(post.title)]} emphasisMode="last" className="mark-lime serif-display text-[clamp(2.6rem,1.3rem+4.2vw,6.25rem)] leading-[0.98] tracking-[-0.045em] lg:col-span-10" />
                            <m.p
                                initial={reduced ? false : { y: 14 }}
                                animate={introReady ? { y: 0 } : undefined}
                                transition={{ duration: 0.9, ease: ease.out, delay: 0.4 }}
                                className="serif-display max-w-[40ch] text-[clamp(1.35rem,1.1rem+0.8vw,1.85rem)] leading-[1.3] tracking-[-0.015em] text-stone-700 lg:col-span-8 lg:col-start-5"
                            >
                                {post.excerpt}
                            </m.p>
                        </div>

                        {/* Kolofon artikel */}
                        <div className="mt-[clamp(2.5rem,5vw,4.5rem)]">
                            <Rule strong intro delay={0.35} />
                            <dl className={cn('grid grid-cols-2', byline.length >= 4 ? 'md:grid-cols-4' : 'md:grid-cols-3')}>
                                {byline.map((b, i) => (
                                    <div key={b.label} className={cn('min-w-0 border-ink-950/15 py-5', i % 2 === 1 ? 'border-l pl-5' : 'pr-5', i >= 2 && 'border-t md:border-t-0', i > 0 && 'md:border-l md:pl-6')}>
                                        <dt className="font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">{b.label}</dt>
                                        <dd className="mt-2 font-medium [overflow-wrap:anywhere]">
                                            {b.href ? (
                                                <Link href={b.href} className="link-underline-static">
                                                    {b.value}
                                                </Link>
                                            ) : (
                                                b.value
                                            )}
                                            {b.note && <span className="mt-0.5 block text-sm font-normal text-stone-600">{b.note}</span>}
                                        </dd>
                                    </div>
                                ))}
                            </dl>
                            <span aria-hidden="true" className="rule-double block text-ink-950/70" />
                        </div>

                        <Reveal delay={0.4} className="mt-[clamp(2.5rem,5vw,4rem)]">
                            <figure>
                                <Picture image={post.image} seed={post.id + 11} priority sizes="(min-width:1440px) 84rem, 100vw" className="aspect-[4/3] rounded-[6px] shadow-e3 ring-1 ring-ink-950/[0.06] md:aspect-[16/7]" alt={post.title} />
                                <PlateCaption index={1} aside={post.category?.name}>
                                    {post.title}
                                </PlateCaption>
                            </figure>
                        </Reveal>
                    </div>
                </header>

                <div className="container-site grid gap-y-12 py-[var(--spacing-section-sm)] lg:grid-cols-12 lg:gap-x-10">
                    <aside className="lg:col-span-3">
                        <div className="space-y-10 lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                            {toc.length > 0 && (
                                <nav aria-label={t('insights.toc')}>
                                    <p className="eyebrow mb-3 text-ink-950">{t('insights.toc')}</p>
                                    <ol className="border-t-[1.5px] border-ink-950 text-[0.92rem]">
                                        {toc.map((h, i) => (
                                            <li key={h.id} className="border-b hairline">
                                                <a
                                                    href={`#${h.id}`}
                                                    onClick={(e) => {
                                                        e.preventDefault();
                                                        scrollToTarget(`#${h.id}`);
                                                        history.replaceState(null, '', `#${h.id}`);
                                                    }}
                                                    className={cn('group relative flex gap-3 py-3 pr-2 leading-snug transition-colors', activeId === h.id ? 'text-[var(--site-fg)]' : 'text-[var(--site-muted)] hover:text-[var(--site-fg)]')}
                                                    aria-current={activeId === h.id ? 'location' : undefined}
                                                >
                                                    <span className={cn('num shrink-0 pt-[0.15em] text-[0.72rem]', activeId === h.id ? 'text-[var(--site-accent-text)]' : '')}>§{pad(i + 1)}</span>
                                                    <span>{h.text}</span>
                                                    <span aria-hidden="true" className={cn('absolute bottom-[-1px] left-0 h-[2px] w-full origin-left bg-lime-500 transition-transform duration-500 ease-[var(--ease-saka-out)]', activeId === h.id ? 'scale-x-100' : 'scale-x-0')} />
                                                </a>
                                            </li>
                                        ))}
                                    </ol>
                                </nav>
                            )}
                            <div aria-hidden="true" className="hidden lg:block">
                                <div className="flex items-baseline justify-between font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">
                                    <span>{t('editorial.journal.progress')}</span>
                                    <m.span className="num text-ink-950">{percent}</m.span>
                                </div>
                                <span className="mt-2 block h-[3px] overflow-hidden bg-ink-950/10">
                                    <m.span className="block h-full origin-left bg-lime-500" style={{ scaleX: progress }} />
                                </span>
                            </div>
                            <ShareButtons title={post.title} />
                        </div>
                    </aside>
                    <div ref={body} className="min-w-0 lg:col-span-7 lg:col-start-5">
                        <RichText html={post.body} className="prose-article" />
                        <p aria-hidden="true" className="mt-14 flex items-center gap-4 text-lime-600">
                            <span className="h-px flex-1 bg-[var(--site-line)]" />
                            <span className="h-2 w-2 rotate-45 bg-lime-500" />
                            <span className="h-px flex-1 bg-[var(--site-line)]" />
                        </p>
                        {post.authorDetail && (
                            <div className="mt-14 grid grid-cols-[4.5rem_1fr] gap-x-6 border-t-[1.5px] border-ink-950 pt-6">
                                <span data-tone="dark" aria-hidden="true" className="serif-italic grid aspect-[4/5] place-items-center rounded-[3px] bg-ink-950 text-[1.9rem] text-lime-300">
                                    {post.authorDetail.initials}
                                </span>
                                <div>
                                    <p className="eyebrow mb-2">{t('insights.written_by')}</p>
                                    <p className="serif-display text-[1.6rem] leading-tight tracking-[-0.02em]">{post.authorDetail.name}</p>
                                    <p className="mt-1 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">{post.authorDetail.position}</p>
                                    <p className="mt-4 text-[0.95rem] leading-relaxed text-[var(--site-muted)]">{post.authorDetail.bio}</p>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </article>

            {related.length > 0 && (
                <section data-section="related" className="section pt-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h2 className="eyebrow text-ink-950">{t('insights.related')}</h2>
                            <p className="eyebrow">{t('nav.insights')}</p>
                        </div>
                        <div className="grid gap-x-8 gap-y-14 border-t-[1.5px] border-ink-950 pt-10 md:grid-cols-3">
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

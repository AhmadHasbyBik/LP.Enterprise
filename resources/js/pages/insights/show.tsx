import { Link, usePage } from '@inertiajs/react';
import { m, useMotionValueEvent, useScroll, useSpring } from 'framer-motion';
import { Check, Link2, Linkedin, Mail } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { RefObject } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { SectionHead } from '@/components/sections/arus';
import { PostCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { scrollToTarget } from '@/lib/smooth-scroll';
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
            <span className="eyebrow mr-auto w-full pb-1">{t('common.share')}</span>
            {links.map((l) => (
                <a key={l.name} href={l.href} target="_blank" rel="noopener noreferrer" onClick={() => track('share', { method: l.name })} className="grid h-10 w-10 place-items-center rounded-full bg-ink-950/[0.05] transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={t('insights.share_on', { network: l.name })}>
                    {l.icon}
                </a>
            ))}
            <button type="button" onClick={copy} className="grid h-10 w-10 place-items-center rounded-full bg-ink-950/[0.05] transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={t('common.copy_link')}>
                {copied ? <Check className="h-4 w-4" aria-hidden="true" /> : <Link2 className="h-4 w-4" aria-hidden="true" />}
            </button>
            <span className="sr-only" aria-live="polite">
                {copied ? t('common.copied') : ''}
            </span>
        </div>
    );
}

/** Kartu kemajuan baca: cincin progres dan sisa menit, dihitung dari posisi gulir artikel. */
function ReadingProgress({ target, minutes }: { target: RefObject<HTMLElement | null>; minutes: number }) {
    const t = useT();
    const { scrollYProgress } = useScroll({ target, offset: ['start 30%', 'end 70%'] });
    const ring = useSpring(scrollYProgress, { stiffness: 120, damping: 24, mass: 0.3 });
    const [pct, setPct] = useState(0);

    useMotionValueEvent(scrollYProgress, 'change', (v) => {
        const next = Math.round(Math.min(1, Math.max(0, v)) * 100);
        setPct((p) => (p === next ? p : next));
    });

    const left = Math.max(0, Math.ceil(minutes * (1 - pct / 100)));

    return (
        <div className="flex items-center gap-4 rounded-[var(--radius-xl)] bg-ink-950 p-4 text-paper-100 shadow-e3">
            <svg viewBox="0 0 48 48" className="h-12 w-12 shrink-0 -rotate-90" aria-hidden="true">
                <circle cx="24" cy="24" r="20" fill="none" stroke="rgb(242 240 247 / 0.12)" strokeWidth="4" />
                <m.circle cx="24" cy="24" r="20" fill="none" stroke="url(#read-grad)" strokeWidth="4" strokeLinecap="round" style={{ pathLength: ring }} />
                <defs>
                    <linearGradient id="read-grad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stopColor="#8f6cf8" />
                        <stop offset="1" stopColor="#ffca1f" />
                    </linearGradient>
                </defs>
            </svg>
            <div className="min-w-0">
                <p className="num text-lg leading-none" aria-hidden="true">
                    {pct}%
                </p>
                <p className="mt-1.5 text-xs text-paper-100/60">{pct >= 100 ? t('insights.finished') : t('insights.minutes_left', { n: left })}</p>
            </div>
        </div>
    );
}

export default function InsightShow({ post, related, preview }: { post: PostDetail; related: Post[]; preview?: boolean }) {
    const t = useT();
    const body = useRef<HTMLDivElement>(null);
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

    const toc = post.toc.filter((h) => h.level === 2);
    const activeIdx = toc.findIndex((h) => h.id === activeId);

    return (
        <>
            <PreviewBanner show={preview} />

            <article>
                <PageHero
                    title={post.title}
                    lead={post.excerpt}
                    size="md"
                    kicker={
                        <div className="mb-7 flex flex-wrap items-center justify-center gap-2 font-mono text-[0.66rem] tracking-[0.08em]">
                            {post.category && (
                                <Link href={post.category.url} className="inline-flex items-center gap-2 rounded-full bg-cargo-400 px-3 py-1.5 tracking-[0.14em] text-ink-950 uppercase transition-colors hover:bg-cargo-300">
                                    {post.category.name}
                                </Link>
                            )}
                            {post.dateLabel && (
                                <time dateTime={post.date ?? undefined} className="rounded-full bg-paper-100/[0.06] px-3 py-1.5 text-paper-100/75 ring-1 ring-paper-100/12">
                                    {post.dateLabel}
                                </time>
                            )}
                            <span className="rounded-full bg-paper-100/[0.06] px-3 py-1.5 text-paper-100/75 ring-1 ring-paper-100/12">{t('common.minutes_read', { n: post.readingTime })}</span>
                        </div>
                    }
                    panel={
                        <div className="mx-auto max-w-6xl overflow-hidden rounded-[clamp(1.5rem,3vw,2.5rem)] shadow-[0_60px_140px_-50px_rgb(84_41_196/0.75)] ring-1 ring-paper-100/10">
                            <Picture image={post.image} seed={post.id + 11} priority sizes="(min-width:1280px) 72rem, 100vw" className="aspect-[16/10] md:aspect-[16/8]" alt={post.title} />
                        </div>
                    }
                />

                <div className="container-site grid gap-10 pb-[var(--spacing-section-sm)] lg:grid-cols-12 lg:gap-8">
                    <aside className="lg:col-span-3">
                        <div className="space-y-4 lg:sticky lg:top-[calc(var(--header-h)+1.5rem)]">
                            <div className="hidden lg:block">
                                <ReadingProgress target={body} minutes={post.readingTime} />
                            </div>
                            {toc.length > 0 && (
                                <nav aria-label={t('insights.toc')} className="rounded-[var(--radius-xl)] bg-paper-50 p-5 shadow-e1 ring-1 ring-ink-950/[0.06]">
                                    <p className="eyebrow mb-4">{t('insights.toc')}</p>
                                    <ol className="relative space-y-0.5 text-sm">
                                        <span aria-hidden="true" className="absolute top-3 bottom-3 left-[0.3125rem] w-px bg-ink-950/10" />
                                        {toc.map((h, i) => {
                                            const on = activeId === h.id;

                                            return (
                                                <li key={h.id} className="relative">
                                                    <a
                                                        href={`#${h.id}`}
                                                        onClick={(e) => {
                                                            e.preventDefault();
                                                            scrollToTarget(`#${h.id}`);
                                                            history.replaceState(null, '', `#${h.id}`);
                                                        }}
                                                        className={cn('flex items-start gap-3 rounded-lg py-1.5 pr-2 transition-colors', on ? 'text-ink-950' : 'text-stone-600 hover:text-ink-950')}
                                                        aria-current={on ? 'location' : undefined}
                                                    >
                                                        <span aria-hidden="true" className={cn('relative mt-[0.4rem] h-[0.625rem] w-[0.625rem] shrink-0 rounded-full transition-colors', on ? 'bg-cargo-400 ring-[3px] ring-cargo-400/30' : i < activeIdx ? 'bg-violet-600' : 'bg-paper-50 ring-[1.5px] ring-ink-950/25')} />
                                                        <span className={on ? 'font-medium' : ''}>{h.text}</span>
                                                    </a>
                                                </li>
                                            );
                                        })}
                                    </ol>
                                </nav>
                            )}
                            <div className="rounded-[var(--radius-xl)] bg-paper-50 p-5 shadow-e1 ring-1 ring-ink-950/[0.06]">
                                <ShareButtons title={post.title} />
                            </div>
                        </div>
                    </aside>
                    <div ref={body} className="lg:col-span-7 lg:col-start-5">
                        <RichText html={post.body} className="text-[1.0625rem] md:text-[1.125rem]" />
                        {post.authorDetail && (
                            <div className="mt-16 flex items-start gap-5 rounded-[var(--radius-2xl)] bg-paper-50 p-6 shadow-e2 ring-1 ring-ink-950/[0.06] md:p-7">
                                <span className="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-violet-700 font-mono text-paper-100 shadow-[0_12px_30px_-12px_rgb(71_33_166/0.8)]">{post.authorDetail.initials}</span>
                                <div>
                                    <p className="eyebrow mb-1">{t('insights.written_by')}</p>
                                    <p className="font-display text-[1.2rem] font-semibold tracking-tight">{post.authorDetail.name}</p>
                                    <p className="text-sm text-stone-600">{post.authorDetail.position}</p>
                                    <p className="mt-3 text-sm text-stone-600">{post.authorDetail.bio}</p>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </article>

            {related.length > 0 && (
                <section className="bg-gradient-to-b from-paper-100 via-paper-200/70 to-paper-100 py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <SectionHead eyebrow={t('nav.insights')} title={t('insights.related')} />
                        <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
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

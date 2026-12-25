import { Link, usePage } from '@inertiajs/react';
import { m, useMotionValueEvent, useScroll, useSpring } from 'framer-motion';
import { Check, Link2, Linkedin, Mail } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { PostCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { CornerTicks, SheetLabel, code, pad } from '@/components/sections/sheet';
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

    const btn = 'grid h-10 w-full place-items-center border-r border-ink-950/15 transition-colors last:border-r-0 hover:bg-ink-950 hover:text-paper-100';

    return (
        <div>
            <p className="mb-2 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase">{t('common.share')}</p>
            <div className="grid grid-cols-4 border border-ink-950/15">
                {links.map((l) => (
                    <a key={l.name} href={l.href} target="_blank" rel="noopener noreferrer" onClick={() => track('share', { method: l.name })} className={btn} aria-label={t('insights.share_on', { network: l.name })}>
                        {l.icon}
                    </a>
                ))}
                <button type="button" onClick={copy} className={btn} aria-label={t('common.copy_link')}>
                    {copied ? <Check className="h-4 w-4" aria-hidden="true" /> : <Link2 className="h-4 w-4" aria-hidden="true" />}
                </button>
            </div>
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
    const body = useRef<HTMLDivElement>(null);
    const { scrollYProgress: bodyProgress } = useScroll({ target: body, offset: ['start 30%', 'end 70%'] });
    const pct = useRef<HTMLSpanElement>(null);
    const [activeId, setActiveId] = useState<string | null>(post.toc[0]?.id ?? null);
    const sections = post.toc.filter((h) => h.level === 2);
    const sheet = code('CL', post.id);

    // Persentase baca ditulis langsung ke DOM (tanpa re-render per frame).
    useMotionValueEvent(bodyProgress, 'change', (v) => {
        if (pct.current) {
            pct.current.textContent = String(Math.round(Math.min(1, Math.max(0, v)) * 100)).padStart(3, '0');
        }
    });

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
            <m.div aria-hidden="true" className="fixed inset-x-0 top-0 z-[60] h-[3px] origin-left bg-signal-500" style={{ scaleX: progress }} />

            <article>
                <PageHero
                    eyebrow={post.category?.name ?? t('nav.insights')}
                    title={post.title}
                    lead={post.excerpt}
                    sheet={sheet}
                    className="pb-[clamp(6rem,14vw,12rem)]"
                    meta={[
                        {
                            label: t('insights.categories'),
                            value: post.category ? (
                                <Link href={post.category.url} className="link-underline-static">
                                    {post.category.name}
                                </Link>
                            ) : (
                                '—'
                            ),
                        },
                        { label: t('insights.published'), value: post.dateLabel ? <time dateTime={post.date ?? undefined}>{post.dateLabel}</time> : '—' },
                        { label: t('sheet.insights.read'), value: t('common.minutes_read', { n: post.readingTime }) },
                        ...(post.authorDetail ? [{ label: t('insights.written_by'), value: post.authorDetail.name }] : []),
                    ]}
                />

                {/* Gambar utama menumpang di batas hero */}
                <div className="container-site relative z-[3] -mt-[clamp(4.5rem,11vw,10rem)]">
                    <Reveal y={20}>
                        <figure>
                            <div className="relative">
                                <Picture image={post.image} seed={post.id + 11} priority sizes="(min-width:1440px) 84rem, 100vw" className="aspect-[16/9] md:aspect-[21/9]" alt={post.title} />
                                <CornerTicks className="m-4 text-paper-50" size="h-5 w-5" />
                            </div>
                            <figcaption className="flex items-center gap-4 border-x border-b border-ink-950/15 bg-paper-100 px-4 py-3 font-mono text-[0.62rem] tracking-[0.14em] text-stone-600 uppercase">
                                <span className="shrink-0 text-signal-600">{t('sheet.photo')} 01</span>
                                <span className="min-w-0 truncate">{post.title}</span>
                                <span className="ml-auto hidden shrink-0 sm:inline">{sheet}</span>
                            </figcaption>
                        </figure>
                    </Reveal>
                </div>

                <div className="container-site grid grid-cols-1 gap-x-10 gap-y-12 py-[var(--spacing-section-sm)] lg:grid-cols-12">
                    <aside className="lg:col-span-3">
                        <div className="space-y-8 lg:sticky lg:top-[calc(var(--header-h)+1.5rem)]">
                            {sections.length > 0 && (
                                <nav aria-label={t('insights.toc')}>
                                    <div className="flex items-end justify-between border-b-[3px] border-ink-950 pb-3 font-mono text-[0.62rem] tracking-[0.16em] uppercase">
                                        <p>{t('insights.toc')}</p>
                                        <p aria-hidden="true" className="text-stone-600">
                                            <span ref={pct}>000</span>%
                                        </p>
                                    </div>
                                    <ol className="text-sm">
                                        {sections.map((h, i) => (
                                            <li key={h.id}>
                                                <a
                                                    href={`#${h.id}`}
                                                    onClick={(e) => {
                                                        e.preventDefault();
                                                        scrollToTarget(`#${h.id}`);
                                                        history.replaceState(null, '', `#${h.id}`);
                                                    }}
                                                    className={cn('relative flex gap-3 border-b border-ink-950/10 py-3 pl-4 leading-snug transition-colors', activeId === h.id ? 'text-[var(--site-fg)]' : 'text-[var(--site-muted)] hover:text-[var(--site-fg)]')}
                                                    aria-current={activeId === h.id ? 'location' : undefined}
                                                >
                                                    <span aria-hidden="true" className={cn('absolute inset-y-2 left-0 w-[3px] transition-colors', activeId === h.id ? 'bg-signal-500' : 'bg-transparent')} />
                                                    <span className="num shrink-0 pt-px text-[0.68rem] text-signal-600">§{pad(i + 1)}</span>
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
                    <div ref={body} className="lg:col-span-8 lg:col-start-5">
                        <RichText html={post.body} className="prose-sheet max-w-[44rem]" />
                        {post.authorDetail && (
                            <div className="mt-16 max-w-[44rem] border border-ink-950/15 bg-paper-50">
                                <p className="flex items-center justify-between border-b border-ink-950/15 px-5 py-2.5 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase">
                                    {t('insights.written_by')}
                                    <span aria-hidden="true" className="text-signal-600">
                                        {sheet}
                                    </span>
                                </p>
                                <div className="flex items-start gap-5 p-5 md:p-6">
                                    <span className="display grid h-16 w-16 shrink-0 place-items-center bg-steel-800 text-2xl text-paper-100 [font-stretch:66%]">{post.authorDetail.initials}</span>
                                    <div>
                                        <p className="font-display text-heading-md font-semibold [font-stretch:80%]">{post.authorDetail.name}</p>
                                        <p className="text-sm text-[var(--site-muted)]">{post.authorDetail.position}</p>
                                        <p className="mt-3 text-sm leading-relaxed text-[var(--site-muted)]">{post.authorDetail.bio}</p>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </article>

            {related.length > 0 && (
                <section className="section border-t hairline bg-paper-200/60">
                    <div className="container-site">
                        <SheetLabel index={2} label={t('insights.related')} code="CL—00" as="h2" />
                        <div className="mt-12 grid gap-x-8 gap-y-12 md:grid-cols-3">
                            {related.map((p, i) => (
                                <Reveal key={p.id} delay={i * 0.08} className="h-full">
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

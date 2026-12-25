import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Parallax } from '@/components/motion/parallax';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { pad, PlateCaption, roman } from '@/components/sections/editorial';
import { Chapter } from '@/components/sections/home/chapter';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard, CaseDetail } from '@/types';

/** Pelat hasil utama di hero: panel tinta berbingkai foil dengan angka serif lime raksasa. */
function ResultPlate({ c }: { c: CaseDetail }) {
    const t = useT();

    if (!c.headline) {
        return null;
    }

    return (
        <Reveal delay={0.35} className="mx-auto w-full max-w-[24rem]">
            <div data-tone="dark" className="grain relative overflow-hidden rounded-[6px] bg-[linear-gradient(165deg,var(--color-ink-800)_0%,var(--color-ink-950)_60%,var(--color-saka-950)_100%)] px-9 pt-9 pb-8 text-paper-100 shadow-[0_50px_90px_-40px_rgb(10_11_8/0.55)]">
                <span aria-hidden="true" className="pointer-events-none absolute inset-3 rounded-[3px] border border-lime-300/25" />
                <p className="relative font-mono text-[0.62rem] tracking-[0.2em] text-lime-300 uppercase">{t('editorial.case.headline')}</p>
                <Counter value={c.headline.value} decimals={c.headline.decimals} prefix={c.headline.prefix} suffix={c.headline.suffix} className="figure relative mt-10 block text-[clamp(3.6rem,2rem+4vw,6.25rem)] leading-[0.85] text-lime-300" />
                <p className="relative mt-5 max-w-[26ch] text-[0.95rem] leading-snug text-paper-100/75">{c.headline.label}</p>
                <span aria-hidden="true" className="rule-double relative mt-8 block text-paper-100/35" />
                <p className="relative mt-4 font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/60 uppercase">
                    {t('common.client')} — <span className="text-paper-100">{c.client}</span>
                </p>
            </div>
        </Reveal>
    );
}

export default function CaseShow({ caseStudy: c, next, preview }: { caseStudy: CaseDetail; next: CaseCard | null; preview?: boolean }) {
    const t = useT();
    const meta = [
        { label: t('common.client'), value: c.client },
        { label: t('common.industry'), value: c.industry },
        { label: t('common.service'), value: c.service, href: c.serviceUrl },
        { label: t('common.duration'), value: c.duration },
        { label: t('common.year'), value: c.year ? String(c.year) : null },
    ].filter((m) => m.value);
    // Nomor bab mengikuti bagian yang tampil.
    const hasResults = c.results.length > 0;
    const ch = { results: 1, narrative: hasResults ? 2 : 1, story: hasResults ? 3 : 2 };

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero chapter={2} eyebrow={`${t('editorial.case.file')} · ${c.industry}`} title={c.title} lead={c.summary} aside={c.headline ? <ResultPlate c={c} /> : undefined} cover={false} />

            {/* Pelat utama + ikhtisar perkara */}
            <section className="pb-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <figure>
                        <ImageReveal className="aspect-[4/3] rounded-[6px] shadow-e3 ring-1 ring-ink-950/[0.06] md:aspect-[21/9]">
                            <Parallax speed={0.15} className="h-[120%] -translate-y-[8%]">
                                <Picture image={c.image} seed={c.id + 3} priority sizes="100vw" className="h-full" alt={c.title} />
                            </Parallax>
                        </ImageReveal>
                        <PlateCaption index={1} aside={c.service}>
                            {c.client}
                        </PlateCaption>
                    </figure>

                    <div className="mt-[clamp(3rem,6vw,5rem)]">
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h2 className="eyebrow text-ink-950">{t('editorial.case.summary')}</h2>
                            {c.year && <p className="eyebrow num">{c.year}</p>}
                        </div>
                        <dl className={cn('grid grid-cols-2 border-t-[1.5px] border-ink-950', meta.length >= 5 ? 'md:grid-cols-5' : meta.length === 4 ? 'md:grid-cols-4' : 'md:grid-cols-3')}>
                            {meta.map((m, i) => (
                                <div key={m.label} className={cn('min-w-0 border-ink-950/15 py-5 md:py-6', i % 2 === 1 ? 'border-l pl-5' : 'pr-5', i >= 2 && 'border-t md:border-t-0', i > 0 && 'md:border-l md:pl-6')}>
                                    <dt className="font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">{m.label}</dt>
                                    <dd className="serif-display mt-3 text-[clamp(1.2rem,1rem+0.6vw,1.6rem)] leading-tight tracking-[-0.02em] [overflow-wrap:anywhere]">
                                        {m.href ? (
                                            <Link href={m.href} className="link-underline-static">
                                                {m.value}
                                            </Link>
                                        ) : (
                                            m.value
                                        )}
                                    </dd>
                                </div>
                            ))}
                        </dl>
                        <span aria-hidden="true" className="rule-double block text-ink-950/70" />
                    </div>
                </div>
            </section>

            {/* Hasil: tabel angka di section gelap */}
            {c.results.length > 0 && (
                <section data-tone="dark" data-section="case_results" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="absolute -top-1/3 left-1/2 h-[70vh] w-[80vw] -translate-x-1/2 rounded-full bg-saka-500/20 blur-[140px]" />
                    </div>
                    <div className="container-site section relative z-[2]">
                        <Chapter number={ch.results} label={t('cases.results')} aside={t('editorial.case.results_note')} />
                        <SplitReveal text={t('editorial.case.results_title')} className="serif-display mt-[clamp(2.25rem,4.5vw,4rem)] mb-[clamp(2.5rem,5vw,4.5rem)] max-w-[18ch] text-[clamp(2.25rem,1.3rem+3.2vw,4.75rem)] leading-[1.02] tracking-[-0.04em]" />
                        <span aria-hidden="true" className="block h-[1.5px] bg-paper-100" />
                        <dl className={cn('grid', c.results.length >= 3 ? 'md:grid-cols-3' : 'md:grid-cols-2')}>
                            {c.results.map((r, i) => (
                                <Reveal key={r.label} delay={i * 0.1} className={cn('flex flex-col-reverse justify-end border-paper-100/[0.14] py-9 md:py-12 md:pr-10', i > 0 && 'border-t md:border-t-0 md:border-l md:pl-10')}>
                                    <dt className="mt-5 flex max-w-[30ch] items-baseline gap-3 text-paper-100/70">
                                        <span className="num text-[0.7rem] text-lime-400" aria-hidden="true">
                                            {pad(i + 1)}
                                        </span>
                                        {r.label}
                                    </dt>
                                    <dd>
                                        <Counter value={r.value} decimals={r.decimals} prefix={r.prefix} suffix={r.suffix} className="figure text-[clamp(3.25rem,1.8rem+4.4vw,6.5rem)] leading-[0.88] text-paper-50" />
                                    </dd>
                                </Reveal>
                            ))}
                        </dl>
                        <span aria-hidden="true" className="rule-double block text-paper-100/50" />
                    </div>
                </section>
            )}

            {/* Tantangan & solusi */}
            <section data-section="case_narrative" className="section">
                <div className="container-site">
                    <Chapter number={ch.narrative} label={t('editorial.case.narrative')} />
                    <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid gap-y-16 lg:grid-cols-12 lg:gap-x-10">
                        {[
                            { title: t('cases.challenge'), html: c.challenge, lead: true },
                            { title: t('cases.solution'), html: c.solution, lead: false },
                        ].map((b, i) => (
                            <Reveal key={b.title} delay={i * 0.1} amount={0.05} className={cn('min-w-0', i === 0 ? 'lg:col-span-5' : 'lg:col-span-6 lg:col-start-7 lg:border-l lg:hairline lg:pl-10')}>
                                <div className="mb-8 flex items-baseline gap-4 border-b hairline pb-5">
                                    <span aria-hidden="true" className="serif-italic text-[2.6rem] leading-none text-lime-700">
                                        {roman(i + 1)}
                                    </span>
                                    <h2 className="serif-display text-[clamp(1.9rem,1.3rem+1.8vw,3rem)] leading-none tracking-[-0.035em]">{b.title}</h2>
                                </div>
                                <RichText html={b.html} className={b.lead ? 'prose-lead' : undefined} />
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            {c.gallery.length > 0 && (
                <section aria-label={t('cases.gallery')} className="pb-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-x-8 gap-y-12 md:grid-cols-2">
                        {c.gallery.map((img, i) => (
                            <figure key={img.src} className={cn(i % 2 === 1 && 'md:mt-28')}>
                                <ImageReveal delay={i * 0.1} className="aspect-[4/5] rounded-[6px] shadow-e2 ring-1 ring-ink-950/[0.06]">
                                    <Picture image={img} sizes="(min-width:768px) 45vw, 92vw" className="h-full" />
                                </ImageReveal>
                                <PlateCaption index={i + 2}>{img.alt || c.client}</PlateCaption>
                            </figure>
                        ))}
                    </div>
                </section>
            )}

            {c.body && (
                <section data-section="case_story" className="section">
                    <div className="container-site">
                        <Chapter number={ch.story} label={t('cases.story')} />
                        <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid lg:grid-cols-12 lg:gap-x-10">
                            <p className="eyebrow mb-8 lg:col-span-3">{c.client}</p>
                            <div className="min-w-0 lg:col-span-7 lg:col-start-5">
                                <RichText html={c.body} className="prose-article" />
                            </div>
                        </div>
                    </div>
                </section>
            )}

            {c.testimonial && (
                <section data-section="case_testimonial" className="relative overflow-hidden bg-lime-300 text-ink-950">
                    <figure className="container-site section relative">
                        <div className="flex items-baseline justify-between gap-6 border-t-[1.5px] border-ink-950 pt-4">
                            <p className="font-mono text-[0.72rem] font-medium tracking-[0.16em] uppercase">{t('editorial.case.testimony')}</p>
                            <p className="font-mono text-[0.72rem] tracking-[0.16em] uppercase max-sm:hidden">{c.client}</p>
                        </div>
                        <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid lg:grid-cols-12">
                            <span aria-hidden="true" className="serif-italic text-[clamp(5rem,9vw,9rem)] leading-[0.7] lg:col-span-1">
                                “
                            </span>
                            <div className="lg:col-span-10">
                                <SplitReveal as="blockquote" text={c.testimonial.quote} className="serif-italic text-[clamp(1.9rem,1.2rem+2.6vw,4rem)] leading-[1.08] tracking-[-0.03em]" />
                                <figcaption className="mt-12 flex flex-wrap items-baseline gap-x-4 gap-y-1 border-t border-ink-950/25 pt-4">
                                    <span className="font-medium">{c.testimonial.name}</span>
                                    <span className="font-mono text-[0.72rem] tracking-[0.1em] uppercase">{c.testimonial.role}</span>
                                </figcaption>
                            </div>
                        </div>
                    </figure>
                </section>
            )}

            {next && (
                <section data-section="case_next" className="pt-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <Link href={next.url} data-cursor={t('common.view')} className="group relative grid gap-6 border-y-[1.5px] border-ink-950 py-10 md:grid-cols-[minmax(0,1fr)_auto] md:items-end md:py-14">
                            <div>
                                <p className="eyebrow mb-5 flex gap-3">
                                    <span className="text-[var(--site-accent-text)]">{t('cases.next')}</span>
                                    <span aria-hidden="true">·</span>
                                    {next.client}
                                </p>
                                <p className="serif-display max-w-[24ch] text-[clamp(2rem,1.3rem+2.6vw,4rem)] leading-[1.02] tracking-[-0.035em] transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-3">{next.title}</p>
                            </div>
                            <span className="flex items-center gap-6 md:flex-col md:items-end">
                                {next.headline && <Counter value={next.headline.value} decimals={next.headline.decimals} prefix={next.headline.prefix} suffix={next.headline.suffix} className="figure text-[clamp(2rem,1.4rem+1.6vw,3rem)] leading-none" />}
                                <span className="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-lime-400 group-hover:text-ink-950">
                                    <ArrowUpRight className="h-6 w-6 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                                </span>
                            </span>
                        </Link>
                        <div className="pt-6">
                            <ArrowLink href={next.url.replace(/\/[^/]+$/, '')}>{t('cases.all')}</ArrowLink>
                        </div>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="case_cta" />
        </>
    );
}

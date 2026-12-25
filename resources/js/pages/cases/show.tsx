import { Link } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowLeft, ArrowUpRight, Check, Quote, TrendingUp, Truck } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ControlPanel, SectionHead, StatRibbon, StatusChip } from '@/components/sections/arus';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard, CaseDetail } from '@/types';

export default function CaseShow({ caseStudy: c, next, preview }: { caseStudy: CaseDetail; next: CaseCard | null; preview?: boolean }) {
    const t = useT();
    const meta = [
        { label: t('common.client'), value: c.client },
        { label: t('common.industry'), value: c.industry },
        { label: t('common.service'), value: c.service, href: c.serviceUrl },
        { label: t('common.duration'), value: c.duration },
        { label: t('common.year'), value: c.year ? String(c.year) : null },
    ].filter((x) => x.value);

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero
                eyebrow={c.industry}
                title={c.title}
                lead={c.summary}
                size="md"
                panel={
                    <ControlPanel label={t('cases.report')} right={[c.client, c.year].filter(Boolean).join(' · ')}>
                        <div className="relative">
                            <Picture image={c.image} seed={c.id + 3} priority sizes="(min-width:1440px) 84rem, 100vw" className="aspect-[4/3] sm:aspect-[16/8] lg:aspect-[21/8]" alt={c.title} />
                            <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/80 via-transparent to-transparent" />
                            <div className="absolute inset-x-4 bottom-4 flex flex-wrap items-end justify-between gap-3 md:inset-x-7 md:bottom-7">
                                <StatusChip tone="emerald" className="bg-ink-950/60 backdrop-blur-md">
                                    <Check className="h-3 w-3" aria-hidden="true" />
                                    {t('home.status.delivered')}
                                </StatusChip>
                                {c.headline && (
                                    <div className="rounded-[var(--radius-xl)] bg-ink-950/55 px-4 py-3 text-paper-50 ring-1 ring-paper-100/15 backdrop-blur-xl md:px-5">
                                        <p className="flex items-center gap-2 font-mono text-[0.58rem] tracking-[0.14em] text-paper-100/60 uppercase">
                                            <TrendingUp className="h-3.5 w-3.5 text-cargo-400" aria-hidden="true" />
                                            {t('home.before_after')}
                                        </p>
                                        <p className="mt-1.5 flex items-baseline gap-3">
                                            <Counter value={c.headline.value} decimals={c.headline.decimals} prefix={c.headline.prefix} suffix={c.headline.suffix} className="text-[1.75rem] leading-none text-cargo-400" />
                                            <span className="max-w-[22ch] text-xs text-paper-100/75">{c.headline.label}</span>
                                        </p>
                                    </div>
                                )}
                            </div>
                        </div>
                        <StatRibbon
                            items={meta.map((x, i) => ({
                                label: x.label,
                                accent: i === 0,
                                value: x.href ? (
                                    <Link href={x.href} className="link-underline-static text-[1.05rem] font-medium">
                                        {x.value}
                                    </Link>
                                ) : (
                                    <span className="text-[1.05rem] font-medium">{x.value}</span>
                                ),
                            }))}
                        />
                    </ControlPanel>
                }
            />

            {/* Hasil: ubin angka seperti dasbor */}
            {c.results.length > 0 && (
                <section data-section="case_results" className="py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <SectionHead eyebrow={t('cases.results')} title={t('cases.results_title')} />
                        <Stagger className="grid gap-4 md:grid-cols-2 lg:grid-cols-12 lg:gap-5">
                            {c.results.map((r, i) => {
                                const lead = i === 0;
                                const tone = lead ? 'cargo' : i % 2 === 1 ? 'ink' : 'violet';

                                return (
                                    <m.div
                                        key={r.label}
                                        variants={staggerItem}
                                        data-tone={tone === 'cargo' ? undefined : 'dark'}
                                        className={cn(
                                            'relative flex flex-col justify-between overflow-hidden rounded-[var(--radius-2xl)] p-7 md:p-9',
                                            lead ? 'min-h-[18rem] bg-cargo-400 text-ink-950 md:col-span-2 lg:col-span-5 lg:row-span-2 lg:min-h-[26rem]' : 'min-h-[12rem] lg:col-span-7',
                                            tone === 'ink' && 'bg-ink-950 text-paper-100',
                                            tone === 'violet' && 'bg-violet-700 text-paper-50',
                                            c.results.length === 2 && !lead && 'lg:row-span-2',
                                        )}
                                    >
                                        {!lead && <div aria-hidden="true" className="aurora pointer-events-none absolute -top-1/2 -right-1/4 h-[120%] w-[60%] rounded-full bg-violet-500/30 blur-[90px]" />}
                                        <p className="relative flex items-center justify-between gap-3 font-mono text-[0.62rem] tracking-[0.14em] uppercase opacity-70">
                                            <span>{String(i + 1).padStart(2, '0')} / {String(c.results.length).padStart(2, '0')}</span>
                                            <TrendingUp className="h-4 w-4" aria-hidden="true" />
                                        </p>
                                        <div className="relative">
                                            <Counter value={r.value} decimals={r.decimals} prefix={r.prefix} suffix={r.suffix} className={cn('block leading-[0.9]', lead ? 'text-[clamp(4rem,9vw,8rem)]' : 'text-[clamp(3rem,6vw,5rem)]', tone === 'ink' && 'text-cargo-400')} />
                                            <p className={cn('mt-4 max-w-[34ch]', lead ? 'text-[1.05rem] text-ink-950/80' : 'text-paper-100/75')}>{r.label}</p>
                                        </div>
                                        {lead && (
                                            <svg aria-hidden="true" viewBox="0 0 300 70" className="relative mt-8 h-16 w-full" fill="none" preserveAspectRatio="none">
                                                <path d="M0 60 C 40 58, 60 40, 100 44 S 160 30, 200 24 S 260 10, 300 6" stroke="#0e0a1a" strokeWidth="2" vectorEffect="non-scaling-stroke" />
                                                <path d="M0 60 C 40 58, 60 40, 100 44 S 160 30, 200 24 S 260 10, 300 6 V70 H0Z" fill="#0e0a1a" fillOpacity="0.08" />
                                            </svg>
                                        )}
                                    </m.div>
                                );
                            })}
                        </Stagger>
                    </div>
                </section>
            )}

            {/* Tantangan → solusi sebagai dua titik rute */}
            <section data-section="case_story" className="py-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-4 lg:grid-cols-2 lg:gap-5">
                    <Reveal className="relative rounded-[var(--radius-2xl)] bg-paper-50 p-7 shadow-e2 ring-1 ring-ink-950/[0.06] md:p-10 lg:p-12">
                        <p className="mb-8 flex items-center gap-3">
                            <span className="grid h-9 w-9 place-items-center rounded-full font-mono text-xs text-violet-700 ring-2 ring-violet-600">A</span>
                            <span className="eyebrow">{t('cases.challenge')}</span>
                        </p>
                        <RichText html={c.challenge} />
                        <span aria-hidden="true" className="absolute top-1/2 -right-[1.6rem] z-[2] hidden h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-cargo-400 text-ink-950 shadow-[0_0_0_6px_var(--color-paper-100)] lg:grid">
                            <Truck className="h-4 w-4" />
                        </span>
                    </Reveal>
                    <Reveal delay={0.1} className="h-full">
                        <div data-tone="dark" className="grain relative h-full overflow-hidden rounded-[var(--radius-2xl)] bg-ink-950 p-7 text-paper-100 md:p-10 lg:p-12">
                            <div aria-hidden="true" className="aurora pointer-events-none absolute -top-1/3 -right-1/4 h-[80%] w-[70%] rounded-full bg-violet-600/35 blur-[100px]" />
                            <p className="relative mb-8 flex items-center gap-3">
                                <span className="grid h-9 w-9 place-items-center rounded-full bg-cargo-400 font-mono text-xs text-ink-950">B</span>
                                <span className="eyebrow">{t('cases.solution')}</span>
                            </p>
                            <RichText html={c.solution} className="relative text-paper-100/85" />
                        </div>
                    </Reveal>
                </div>
            </section>

            {c.gallery.length > 0 && (
                <section aria-label={t('cases.gallery')} className="py-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-4 md:grid-cols-12 md:gap-5">
                        {c.gallery.map((img, i) => (
                            <ImageReveal key={img.src} delay={i * 0.1} className={cn('rounded-[var(--radius-2xl)] shadow-e2', i % 3 === 0 ? 'aspect-[4/3] md:col-span-7' : 'aspect-[4/3] md:col-span-5 md:mt-16')}>
                                <Picture image={img} sizes="(min-width:768px) 55vw, 92vw" className="h-full" />
                            </ImageReveal>
                        ))}
                    </div>
                </section>
            )}

            {c.body && (
                <section className="py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <div className="mx-auto max-w-[var(--container-prose)]">
                            <p className="eyebrow eyebrow-dot mb-8">{t('cases.story')}</p>
                            <RichText html={c.body} className="text-[1.0625rem]" />
                        </div>
                    </div>
                </section>
            )}

            {c.testimonial && (
                <section className="py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <figure className="relative overflow-hidden rounded-[clamp(1.75rem,3.5vw,3rem)] bg-paper-50 px-6 py-14 shadow-e2 ring-1 ring-ink-950/[0.06] md:px-16 md:py-20">
                            <div aria-hidden="true" className="aurora pointer-events-none absolute -right-1/4 -bottom-1/2 h-[140%] w-[70%] rounded-full bg-violet-300/30 blur-[110px]" />
                            <div aria-hidden="true" className="pointer-events-none absolute inset-0 opacity-60 [background-image:radial-gradient(circle_at_1px_1px,var(--site-line)_1px,transparent_1.4px)] [background-size:1.75rem_1.75rem] [mask-image:linear-gradient(to_bottom,#000,transparent_70%)]" />
                            <div className="relative mx-auto max-w-4xl">
                                <span aria-hidden="true" className="grid h-14 w-14 place-items-center rounded-2xl bg-cargo-400 text-ink-950 shadow-[0_14px_30px_-10px_rgb(255_202_31/0.6)]">
                                    <Quote className="h-6 w-6" />
                                </span>
                                <SplitReveal as="blockquote" text={c.testimonial.quote} className="display mt-8 text-display-md text-balance" />
                                <figcaption className="mt-10 flex items-center gap-4">
                                    <span aria-hidden="true" className="grid h-12 w-12 place-items-center rounded-full bg-violet-700 font-mono text-sm text-paper-50">
                                        {c.testimonial.name
                                            .split(' ')
                                            .map((w) => w[0])
                                            .slice(0, 2)
                                            .join('')}
                                    </span>
                                    <span className="text-stone-600">
                                        <span className="block font-medium text-ink-950">{c.testimonial.name}</span>
                                        {c.testimonial.role}
                                    </span>
                                </figcaption>
                            </div>
                        </figure>
                    </div>
                </section>
            )}

            {next && (
                <section className="py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <Link href={next.url} data-cursor={t('common.view')} className="group relative grid overflow-hidden rounded-[var(--radius-2xl)] bg-ink-950 text-paper-100 shadow-e3 md:grid-cols-12">
                            <div className="relative overflow-hidden md:col-span-5">
                                <Picture image={next.image} seed={next.id + 3} sizes="(min-width:768px) 40vw, 92vw" className="aspect-[16/9] md:aspect-auto md:h-full" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]" alt={next.title} />
                            </div>
                            <div className="relative flex flex-col justify-between gap-10 p-7 md:col-span-7 md:p-12">
                                <div aria-hidden="true" className="aurora pointer-events-none absolute -top-1/2 right-0 h-[120%] w-[60%] rounded-full bg-violet-600/30 blur-[100px]" />
                                <p className="relative flex items-center gap-3 font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/60 uppercase">
                                    <span className="h-2 w-2 rounded-full bg-cargo-400" aria-hidden="true" />
                                    {t('cases.next')}
                                </p>
                                <div className="relative flex items-end justify-between gap-6">
                                    <p className="font-display text-[clamp(1.75rem,1.1rem+1.8vw,2.85rem)] leading-[1.04] font-semibold tracking-tight text-balance" style={{ fontStretch: '92%' }}>
                                        {next.title}
                                    </p>
                                    <span className="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-paper-100 text-ink-950 transition-colors duration-500 group-hover:bg-cargo-400">
                                        <ArrowUpRight className="h-6 w-6 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                                    </span>
                                </div>
                            </div>
                        </Link>
                        <Link href={next.url.replace(/\/[^/]+$/, '')} className="group mt-6 inline-flex items-center gap-2 text-sm font-medium">
                            <ArrowLeft className="h-4 w-4 transition-transform duration-300 group-hover:-translate-x-1" aria-hidden="true" />
                            <span className="link-underline-static">{t('cases.all')}</span>
                        </Link>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="case_cta" />
        </>
    );
}

import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Parallax } from '@/components/motion/parallax';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { CaseCard, CaseDetail } from '@/types';

export default function CaseShow({ caseStudy: c, next, preview }: { caseStudy: CaseDetail; next: CaseCard | null; preview?: boolean }) {
    const t = useT();
    const meta = [
        { label: t('common.client'), value: c.client },
        { label: t('common.industry'), value: c.industry },
        { label: t('common.service'), value: c.service, href: c.serviceUrl },
        { label: t('common.duration'), value: c.duration },
        { label: t('common.year'), value: c.year ? String(c.year) : null },
    ].filter((m) => m.value);

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero eyebrow={c.industry} title={c.title} lead={c.summary} />

            <section className="pb-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <ImageReveal className="aspect-[16/9] rounded-[var(--radius-lg)] md:aspect-[21/9]">
                        <Parallax speed={0.15} className="h-[120%] -translate-y-[8%]">
                            <Picture image={c.image} seed={c.id + 3} priority sizes="100vw" className="h-full" alt={c.title} />
                        </Parallax>
                    </ImageReveal>
                    <dl className="mt-10 grid grid-cols-2 gap-6 border-t hairline pt-8 md:grid-cols-5">
                        {meta.map((m) => (
                            <div key={m.label}>
                                <dt className="eyebrow mb-2">{m.label}</dt>
                                <dd className="font-medium">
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
                </div>
            </section>

            {/* Hasil: angka besar beranimasi */}
            <section data-tone="dark" data-section="case_results" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div className="container-site section relative z-[2]">
                    <p className="eyebrow eyebrow-dot mb-12">{t('cases.results')}</p>
                    <div className="grid gap-12 md:grid-cols-3">
                        {c.results.map((r, i) => (
                            <Reveal key={r.label} delay={i * 0.1} className="border-t border-paper-100/15 pt-6">
                                <Counter value={r.value} decimals={r.decimals} prefix={r.prefix} suffix={r.suffix} className="text-[clamp(3rem,8vw,7rem)] leading-[0.9] text-paper-100" />
                                <p className="mt-5 max-w-[26ch] text-paper-100/70">{r.label}</p>
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            <section className="section">
                <div className="container-site grid-12 gap-y-16">
                    <div className="col-span-4 md:col-span-5">
                        <p className="eyebrow mb-6 flex gap-3">
                            <span className="num text-[var(--site-accent)]">01</span>
                            {t('cases.challenge')}
                        </p>
                        <RichText html={c.challenge} />
                    </div>
                    <div className="col-span-4 md:col-span-6 md:col-start-7">
                        <p className="eyebrow mb-6 flex gap-3">
                            <span className="num text-[var(--site-accent)]">02</span>
                            {t('cases.solution')}
                        </p>
                        <RichText html={c.solution} />
                    </div>
                </div>
            </section>

            {c.gallery.length > 0 && (
                <section aria-label={t('cases.gallery')} className="pb-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-5 md:grid-cols-2">
                        {c.gallery.map((img, i) => (
                            <ImageReveal key={img.src} delay={i * 0.1} className={i === 0 ? 'aspect-[4/5] rounded-[var(--radius-md)]' : 'aspect-[4/5] rounded-[var(--radius-md)] md:mt-24'}>
                                <Picture image={img} sizes="(min-width:768px) 45vw, 92vw" className="h-full" />
                            </ImageReveal>
                        ))}
                    </div>
                </section>
            )}

            {c.body && (
                <section className="section border-t hairline">
                    <div className="container-site grid-12">
                        <p className="eyebrow col-span-4 mb-8 md:col-span-3">{t('cases.story')}</p>
                        <div className="col-span-4 md:col-span-7 md:col-start-5">
                            <RichText html={c.body} />
                        </div>
                    </div>
                </section>
            )}

            {c.testimonial && (
                <section data-tone="green" className="grain relative overflow-hidden bg-saka-800 text-paper-100">
                    <figure className="container-site section relative z-[2] max-w-5xl">
                        <span aria-hidden="true" className="display block text-[8rem] leading-[0.6] text-vermilion-400">“</span>
                        <SplitReveal as="blockquote" text={c.testimonial.quote} className="display mt-4 text-display-md" />
                        <figcaption className="mt-10 text-saka-100">
                            <span className="block font-medium text-paper-100">{c.testimonial.name}</span>
                            {c.testimonial.role}
                        </figcaption>
                    </figure>
                </section>
            )}

            {next && (
                <section className="border-t hairline">
                    <Link href={next.url} data-cursor={t('common.view')} className="group container-site flex flex-col gap-6 py-[var(--spacing-section-sm)] md:flex-row md:items-end md:justify-between">
                        <div>
                            <p className="eyebrow mb-5">{t('cases.next')}</p>
                            <p className="display max-w-[24ch] text-display-md transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-3">{next.title}</p>
                        </div>
                        <span className="grid h-20 w-20 shrink-0 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-vermilion-500 group-hover:text-ink-950">
                            <ArrowUpRight className="h-7 w-7 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                        </span>
                    </Link>
                    <div className="container-site pb-10">
                        <ArrowLink href={next.url.replace(/\/[^/]+$/, '')}>{t('cases.all')}</ArrowLink>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="case_cta" />
        </>
    );
}

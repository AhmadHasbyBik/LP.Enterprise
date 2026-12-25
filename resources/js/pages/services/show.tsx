import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { Counter } from '@/components/motion/counter';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { ServiceRow } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { pad, PlateCaption, SectionHead } from '@/components/sections/editorial';
import { FaqList } from '@/components/sections/faq-list';
import { RegisterRow } from '@/components/sections/home/cases-showcase';
import { Chapter } from '@/components/sections/home/chapter';
import { ProcessSteps } from '@/components/sections/home/process-steps';
import { PageHero } from '@/components/sections/page-hero';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { scrollToTarget } from '@/lib/smooth-scroll';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, ServiceCard, ServiceDetail, SharedProps } from '@/types';

/** Bagian dosir: kepala bab, judul serif di kolom kiri, isi di kolom kanan. */
function Block({ chapter, label, title, children, id, className }: { chapter: number; label: string; title: string; children: ReactNode; id: string; className?: string }) {
    return (
        <section id={id} data-section={id} className={cn('scroll-mt-24 py-[var(--spacing-section-sm)]', className)}>
            <div className="container-site">
                <Chapter number={chapter} label={label} />
                <div className="mt-10 grid gap-y-8 lg:grid-cols-12 lg:gap-x-10">
                    <h2 className="serif-display text-[clamp(2rem,1.3rem+2.2vw,3.5rem)] leading-[1.02] tracking-[-0.035em] lg:col-span-4">{title}</h2>
                    <div className="min-w-0 lg:col-span-7 lg:col-start-6">{children}</div>
                </div>
            </div>
        </section>
    );
}

export default function ServiceShow({ service, cases, others, preview }: { service: ServiceDetail; cases: CaseCardType[]; others: ServiceCard[]; preview?: boolean }) {
    const t = useT();
    const { nav } = usePage<SharedProps>().props;
    const contactHref = `${nav.routes.contact}?service=${service.id}`;

    // Nomor bab mengikuti bagian yang benar-benar tampil.
    const parts: { id: string; label: string }[] = [
        { id: 'problem', label: t('editorial.dossier.problem') },
        { id: 'approach', label: t('editorial.dossier.approach') },
        ...(service.process.length > 0 ? [{ id: 'service_process', label: t('editorial.dossier.process') }] : []),
        { id: 'outcome', label: t('editorial.dossier.outcome') },
        ...(service.highlights.length > 0 ? [{ id: 'service_proof', label: t('editorial.dossier.proof') }] : []),
        ...(cases.length > 0 ? [{ id: 'service_cases', label: t('editorial.dossier.cases') }] : []),
        ...(service.faqs.length > 0 ? [{ id: 'service_faq', label: t('editorial.dossier.faq') }] : []),
    ];
    const no = (id: string) => parts.findIndex((p) => p.id === id) + 1;

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero
                chapter={1}
                eyebrow={t('editorial.dossier.label')}
                title={service.title}
                lead={service.excerpt}
                meta={(
                    [
                        [t('editorial.meta.stages'), service.process.length],
                        [t('editorial.meta.deliverables'), service.deliverables.length],
                        [t('editorial.meta.industries'), service.industries.length],
                        [t('editorial.meta.cases'), cases.length],
                    ] as [string, number][]
                )
                    .filter(([, n]) => n > 0)
                    .map(([label, n]) => ({ label, value: pad(n) }))}
                aside={
                    <figure className="mx-auto w-full max-w-[22rem]">
                        <ImageReveal immediate delay={0.45} className="relative aspect-[4/3] w-full rounded-[6px] lg:aspect-[4/5] shadow-e3 ring-1 ring-ink-950/[0.06]">
                            <Picture image={service.image} seed={service.id + 3} sizes="(min-width: 1024px) 22rem, 90vw" priority className="h-full w-full" imgClassName="h-full w-full object-cover" alt={service.title} />
                        </ImageReveal>
                        <PlateCaption index={1} aside={<DynamicIcon name={service.icon} className="inline h-3.5 w-3.5 text-[var(--site-accent-text)]" />}>
                            {service.title}
                        </PlateCaption>
                    </figure>
                }
            >
                {service.industries.length > 0 && (
                    <p className="mt-8 max-w-[60ch] font-mono text-[0.7rem] leading-relaxed tracking-[0.1em] text-stone-600 uppercase">
                        <span className="text-ink-950">{t('services.industries')}</span> — {service.industries.join(' · ')}
                    </p>
                )}
            </PageHero>

            {/* Isi dosir */}
            <nav aria-label={t('editorial.dossier.contents')} className="border-b hairline">
                <div className="container-site">
                    <ol className="scrollbar-none -mx-[var(--spacing-gutter)] flex gap-x-8 overflow-x-auto px-[var(--spacing-gutter)] py-1">
                        {parts.map((p, i) => (
                            <li key={p.id} className="shrink-0">
                                <a
                                    href={`#${p.id}`}
                                    onClick={(e) => {
                                        e.preventDefault();
                                        scrollToTarget(`#${p.id}`);
                                    }}
                                    className="index-tab"
                                >
                                    <span className="num text-[0.75rem] text-[var(--site-accent-text)]">§&nbsp;{pad(i + 1)}</span>
                                    {p.label}
                                </a>
                            </li>
                        ))}
                    </ol>
                </div>
            </nav>

            <Block chapter={no('problem')} label={t('editorial.dossier.problem')} title={t('services.problem')} id="problem" className="pt-[var(--spacing-section)]">
                <Reveal amount={0.05}>
                    <RichText html={service.problem} className="prose-lead" />
                </Reveal>
            </Block>

            <Block chapter={no('approach')} label={t('editorial.dossier.approach')} title={t('services.approach')} id="approach" className="pb-[var(--spacing-section)]">
                <Reveal amount={0.05}>
                    <RichText html={service.approach} />
                </Reveal>
            </Block>

            {service.process.length > 0 && <ProcessSteps chapter={no('service_process')} eyebrow={t('editorial.dossier.process')} title={t('services.process')} steps={service.process} section="service_process" id="service_process" />}

            <Block chapter={no('outcome')} label={t('editorial.dossier.outcome')} title={t('services.outcome')} id="outcome" className="pt-[var(--spacing-section)]">
                <Reveal amount={0.05}>
                    <RichText html={service.outcome} />
                </Reveal>
                {service.deliverables.length > 0 && (
                    <div className="mt-14">
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h3 className="eyebrow text-ink-950">{t('services.deliverables')}</h3>
                            <p className="eyebrow">{t('editorial.items', { n: service.deliverables.length })}</p>
                        </div>
                        <Stagger as="ol" className="border-t-[1.5px] border-ink-950" gap={0.06}>
                            {service.deliverables.map((d, i) => (
                                <m.li key={d} variants={staggerItem} className="flex items-baseline gap-5 border-b hairline py-4">
                                    <span className="num w-7 shrink-0 text-[0.75rem] text-[var(--site-accent-text)]">{pad(i + 1)}</span>
                                    <span className="min-w-0">{d}</span>
                                    <span className="leader max-sm:hidden" aria-hidden="true" />
                                    <span aria-hidden="true" className="ml-auto font-mono text-[0.8rem] text-lime-700 sm:ml-0">
                                        ✓
                                    </span>
                                </m.li>
                            ))}
                        </Stagger>
                        <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                    </div>
                )}
            </Block>

            {service.highlights.length > 0 && (
                <section id="service_proof" data-section="service_proof" className="scroll-mt-24 bg-paper-200/55 py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <Chapter number={no('service_proof')} label={t('editorial.dossier.proof')} aside={t('home.highlights_note')} />
                        <h2 className="serif-display mt-10 mb-12 max-w-[22ch] text-[clamp(2rem,1.3rem+2.2vw,3.5rem)] leading-[1.02] tracking-[-0.035em]">{t('services.proof')}</h2>
                        <span aria-hidden="true" className="block h-[1.5px] bg-ink-950" />
                        <dl className={cn('grid', service.highlights.length >= 3 ? 'md:grid-cols-3' : 'md:grid-cols-2')}>
                            {service.highlights.map((h, i) => (
                                <Reveal key={h.label} delay={i * 0.08} className={cn('flex flex-col-reverse justify-end border-ink-950/15 py-8 md:py-10', i > 0 && 'border-t md:border-t-0 md:border-l md:pl-10', 'md:pr-10')}>
                                    <dt className="mt-4 flex items-baseline gap-3 text-[0.95rem] leading-snug text-stone-600">
                                        <span className="num text-[0.7rem] text-[var(--site-accent-text)]" aria-hidden="true">
                                            {pad(i + 1)}
                                        </span>
                                        <span className="max-w-[28ch]">{h.label}</span>
                                    </dt>
                                    <dd>
                                        <Counter value={h.value} decimals={h.decimals} prefix={h.prefix} suffix={h.suffix} className="figure text-[clamp(3rem,1.8rem+3.6vw,5.5rem)] leading-none text-ink-950" />
                                    </dd>
                                </Reveal>
                            ))}
                        </dl>
                        <span aria-hidden="true" className="rule-double block text-ink-950/70" />
                    </div>
                </section>
            )}

            {cases.length > 0 && (
                <section id="service_cases" data-section="service_cases" className="section scroll-mt-24">
                    <div className="container-site">
                        <SectionHead chapter={no('service_cases')} label={t('editorial.dossier.cases')} title={t('services.related_cases')} />
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h3 className="eyebrow text-ink-950">{t('home.register')}</h3>
                            <p className="eyebrow hidden md:block">{t('cases.results')}</p>
                        </div>
                        <Stagger as="ol" className="isolate border-t-[1.5px] border-ink-950" gap={0.07}>
                            {cases.map((c, i) => (
                                <m.li key={c.id} variants={staggerItem}>
                                    <RegisterRow item={c} index={i + 1} />
                                </m.li>
                            ))}
                        </Stagger>
                        <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                    </div>
                </section>
            )}

            {service.faqs.length > 0 && (
                <section id="service_faq" data-section="service_faq" className={cn('section scroll-mt-24', cases.length === 0 && 'border-t hairline')}>
                    <div className="container-site">
                        <Chapter number={no('service_faq')} label={t('editorial.dossier.faq')} />
                        <div className="mt-10 grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                            <h2 className="serif-display text-[clamp(2rem,1.3rem+2.2vw,3.5rem)] leading-[1.02] tracking-[-0.035em] lg:col-span-4">{t('services.faq')}</h2>
                            <div className="lg:col-span-7 lg:col-start-6">
                                <FaqList faqs={service.faqs} />
                            </div>
                        </div>
                    </div>
                </section>
            )}

            <CtaBand title={t('services.cta_title', { service: service.title.toLowerCase() })} text={t('services.cta_text')} href={contactHref} location="service_cta" />

            {others.length > 0 && (
                <section className="section pt-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <div className="flex items-baseline justify-between gap-6 pb-3">
                            <h2 className="eyebrow text-ink-950">{t('services.others')}</h2>
                            <p className="eyebrow hidden md:block">{t('home.contents')}</p>
                        </div>
                        <div className="isolate border-t-[1.5px] border-ink-950">
                            {others.map((s, i) => (
                                <ServiceRow key={s.id} item={s} index={i} />
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}

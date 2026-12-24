import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Counter } from '@/components/motion/counter';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CaseCard, ServiceRow } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { FaqList } from '@/components/sections/faq-list';
import { PageHero } from '@/components/sections/page-hero';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Picture } from '@/components/ui/picture';
import { DynamicIcon } from '@/components/ui/icon';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { CaseCard as CaseCardType, ServiceCard, ServiceDetail, SharedProps } from '@/types';

function Block({ index, title, children, id }: { index: string; title: string; children: React.ReactNode; id: string }) {
    return (
        <section id={id} data-section={id} className="border-t hairline py-[var(--spacing-section-sm)]">
            <div className="container-site grid-12 gap-y-8">
                <div className="col-span-4 md:col-span-4">
                    <p className="eyebrow flex items-center gap-3">
                        <span className="num text-[var(--site-accent)]">{index}</span>
                        {title}
                    </p>
                </div>
                <div className="col-span-4 md:col-span-7 md:col-start-6">{children}</div>
            </div>
        </section>
    );
}

export default function ServiceShow({ service, cases, others, preview }: { service: ServiceDetail; cases: CaseCardType[]; others: ServiceCard[]; preview?: boolean }) {
    const t = useT();
    const { nav } = usePage<SharedProps>().props;
    const contactHref = `${nav.routes.contact}?service=${service.id}`;

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero
                eyebrow={t('nav.services')}
                title={service.title}
                lead={service.excerpt}
                aside={
                    <Reveal delay={0.4} className="space-y-6 md:pl-8">
                        <ImageReveal immediate delay={0.45} className="relative aspect-[4/3] w-full rounded-[var(--radius-lg)] shadow-e2">
                            <Picture image={service.image} seed={service.id + 3} sizes="(min-width: 768px) 30vw, 90vw" priority className="h-full w-full" imgClassName="h-full w-full object-cover" />
                            <span className="absolute bottom-4 left-4 grid h-12 w-12 place-items-center rounded-full bg-paper-50 text-ink-950 shadow-e2">
                                <DynamicIcon name={service.icon} className="h-5 w-5" />
                            </span>
                        </ImageReveal>
                        <div>
                            <p className="eyebrow mb-3">{t('services.industries')}</p>
                            <ul className="flex flex-wrap gap-2">
                                {service.industries.map((ind) => (
                                    <li key={ind} className="rounded-full border hairline px-3 py-1 text-sm">
                                        {ind}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </Reveal>
                }
            />

            <Block index="01" title={t('services.problem')} id="problem">
                <RichText html={service.problem} className="[&>p:first-child]:display [&>p:first-child]:text-heading-lg [&>p:first-child]:leading-snug" />
            </Block>

            <Block index="02" title={t('services.approach')} id="approach">
                <RichText html={service.approach} />
            </Block>

            {service.process.length > 0 && (
                <section data-tone="dark" data-section="service_process" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                    <div className="container-site section relative z-[2]">
                        <h2 className="eyebrow mb-6 flex items-center gap-3">
                            <span className="num text-vermilion-400">03</span>
                            {t('services.process')}
                        </h2>
                        <Stagger className="mt-12 grid gap-px overflow-hidden rounded-[var(--radius-md)] bg-paper-100/10 md:grid-cols-2 lg:grid-cols-4">
                            {service.process.map((step, i) => (
                                <m.div key={step.title} variants={staggerItem} className="relative bg-ink-950 p-8">
                                    <span className="num text-[4rem] leading-none text-paper-100/15">{String(i + 1).padStart(2, '0')}</span>
                                    <h3 className="display mt-6 text-heading-lg">{step.title}</h3>
                                    <p className="mt-3 text-paper-100/70">{step.text}</p>
                                    {i < service.process.length - 1 && <span aria-hidden="true" className="absolute top-12 right-0 hidden h-px w-8 translate-x-1/2 bg-vermilion-400 lg:block" />}
                                </m.div>
                            ))}
                        </Stagger>
                    </div>
                </section>
            )}

            <Block index="04" title={t('services.outcome')} id="outcome">
                <RichText html={service.outcome} />
                {service.deliverables.length > 0 && (
                    <div className="mt-10 rounded-[var(--radius-md)] bg-paper-50 p-8 ring-1 ring-ink-950/6">
                        <p className="eyebrow mb-5">{t('services.deliverables')}</p>
                        <ul className="grid gap-3 sm:grid-cols-2">
                            {service.deliverables.map((d) => (
                                <li key={d} className="flex gap-3">
                                    <span aria-hidden="true" className="mt-2.5 h-px w-4 shrink-0 bg-vermilion-500" />
                                    {d}
                                </li>
                            ))}
                        </ul>
                    </div>
                )}
            </Block>

            {service.highlights.length > 0 && (
                <section data-tone="green" data-section="service_proof" className="grain relative overflow-hidden bg-saka-800 text-paper-100">
                    <div className="container-site relative z-[2] py-[var(--spacing-section-sm)]">
                        <p className="eyebrow mb-10">{t('services.proof')}</p>
                        <div className="grid gap-10 md:grid-cols-3">
                            {service.highlights.map((h, i) => (
                                <Reveal key={h.label} delay={i * 0.08} className="border-l border-paper-100/15 pl-6">
                                    <Counter value={h.value} decimals={h.decimals} prefix={h.prefix} suffix={h.suffix} className="text-[clamp(2.5rem,6vw,5rem)] leading-none" />
                                    <p className="mt-4 text-sm text-saka-100">{h.label}</p>
                                </Reveal>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {cases.length > 0 && (
                <section data-section="service_cases" className="section">
                    <div className="container-site">
                        <SplitReveal text={t('services.related_cases')} className="display mb-12 text-display-md" />
                        <div className="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
                            {cases.map((c, i) => (
                                <Reveal key={c.id} delay={i * 0.08}>
                                    <CaseCard item={c} index={i} sizes="(min-width:1024px) 30vw, 90vw" />
                                </Reveal>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {service.faqs.length > 0 && (
                <section data-section="service_faq" className="section border-t hairline">
                    <div className="container-site grid-12 gap-y-10">
                        <div className="col-span-4">
                            <p className="eyebrow mb-4 flex items-center gap-3">
                                <span className="num text-[var(--site-accent)]">05</span>
                                FAQ
                            </p>
                            <h2 className="display text-display-md">{t('services.faq')}</h2>
                        </div>
                        <div className="col-span-4 md:col-span-7 md:col-start-6">
                            <FaqList faqs={service.faqs} />
                        </div>
                    </div>
                </section>
            )}

            <CtaBand title={t('services.cta_title', { service: service.title.toLowerCase() })} text={t('services.cta_text')} href={contactHref} location="service_cta" />

            {others.length > 0 && (
                <section className="section">
                    <div className="container-site">
                        <p className="eyebrow eyebrow-dot mb-8">{t('services.others')}</p>
                        <div className="border-t hairline">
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

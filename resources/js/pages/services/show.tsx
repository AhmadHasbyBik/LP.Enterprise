import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowDown, ArrowRight, Check } from 'lucide-react';
import { useMemo } from 'react';
import { Counter } from '@/components/motion/counter';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ControlPanel, DarkPanel, RouteStops, SectionHead, StatRibbon } from '@/components/sections/arus';
import { CaseCard, ServiceTile } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { FaqList } from '@/components/sections/faq-list';
import { PageHero } from '@/components/sections/page-hero';
import { StopNav } from '@/components/sections/stop-nav';
import { ButtonLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, ServiceCard, ServiceDetail, SharedProps } from '@/types';

export default function ServiceShow({ service, cases, others, preview }: { service: ServiceDetail; cases: CaseCardType[]; others: ServiceCard[]; preview?: boolean }) {
    const t = useT();
    const { nav } = usePage<SharedProps>().props;
    const contactHref = `${nav.routes.contact}?service=${service.id}`;

    const stops = useMemo(
        () =>
            [
                { id: 'problem', label: t('services.stop_problem'), show: true },
                { id: 'process', label: t('services.stop_process'), show: service.process.length > 0 },
                { id: 'outcome', label: t('services.stop_outcome'), show: true },
                { id: 'cases', label: t('services.stop_cases'), show: cases.length > 0 },
                { id: 'faq', label: 'FAQ', show: service.faqs.length > 0 },
            ].filter((s) => s.show),
        [t, service.process.length, service.faqs.length, cases.length],
    );

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero
                eyebrow={t('nav.services')}
                title={service.title}
                lead={service.excerpt}
                panel={
                    <ControlPanel
                        label={t('services.route_plan')}
                        right={
                            <span className="flex items-center gap-2">
                                <DynamicIcon name={service.icon} className="h-3.5 w-3.5 text-cargo-400" />
                                <span className="hidden sm:inline">{service.title}</span>
                            </span>
                        }
                    >
                        <div className="relative">
                            <Picture image={service.image} seed={service.id + 5} priority sizes="(min-width:1440px) 84rem, 100vw" className="aspect-[4/3] sm:aspect-[16/8] lg:aspect-[21/8]" alt={service.title} />
                            <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/85 via-ink-950/10 to-transparent" />
                            {service.industries.length > 0 && (
                                <div className="absolute inset-x-4 bottom-4 md:inset-x-7 md:bottom-7">
                                    <p className="mb-2.5 font-mono text-[0.6rem] tracking-[0.14em] text-paper-100/60 uppercase">{t('services.industries')}</p>
                                    <ul className="flex max-w-[44rem] flex-wrap gap-1.5">
                                        {service.industries.map((ind, i) => (
                                            <li key={ind} className={i > 2 ? 'hidden rounded-full bg-ink-950/50 px-3 py-1.5 text-xs text-paper-100/90 ring-1 ring-paper-100/15 backdrop-blur-md sm:block' : 'rounded-full bg-ink-950/50 px-3 py-1.5 text-xs text-paper-100/90 ring-1 ring-paper-100/15 backdrop-blur-md'}>
                                                {ind}
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            )}
                        </div>
                        {service.highlights.length > 0 && (
                            <div data-section="service_proof">
                                <h2 className="sr-only">{t('services.proof')}</h2>
                                <StatRibbon
                                    items={service.highlights.map((h, i) => ({
                                        label: h.label,
                                        accent: i === 0,
                                        value: <Counter value={h.value} decimals={h.decimals} prefix={h.prefix} suffix={h.suffix} className="text-[clamp(1.6rem,2.8vw,2.6rem)] leading-none" />,
                                    }))}
                                />
                            </div>
                        )}
                    </ControlPanel>
                }
            >
                <div className="flex flex-wrap justify-center gap-3">
                    <ButtonLink href={contactHref} size="lg" variant="accent" cta="service_hero">
                        {t('nav.cta')}
                    </ButtonLink>
                    {service.process.length > 0 && (
                        <a href="#process" className="inline-flex h-14 items-center gap-2.5 rounded-full px-6 text-paper-100 ring-1 ring-paper-100/25 backdrop-blur transition-colors hover:bg-paper-100/10">
                            {t('services.see_process')}
                            <ArrowDown className="h-4 w-4" aria-hidden="true" />
                        </a>
                    )}
                </div>
            </PageHero>

            <div className="relative">
                <StopNav items={stops} label={t('services.route_plan')} />

                {/* A → B: masalah dan pendekatan sebagai dua titik rute */}
                <section id="problem" data-section="problem" className="scroll-mt-32 pt-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-4 lg:grid-cols-2 lg:gap-5">
                        <Reveal className="relative flex flex-col rounded-[var(--radius-2xl)] bg-paper-50 p-7 shadow-e2 ring-1 ring-ink-950/[0.06] md:p-10 lg:p-12">
                            <p className="mb-8 flex items-center gap-3">
                                <span className="grid h-9 w-9 place-items-center rounded-full font-mono text-xs ring-2 ring-violet-600 text-violet-700">A</span>
                                <span className="eyebrow">{t('services.problem')}</span>
                            </p>
                            <RichText html={service.problem} className="[&>p:first-child]:font-display [&>p:first-child]:text-heading-md [&>p:first-child]:leading-snug [&>p:first-child]:font-semibold [&>p:first-child]:tracking-tight [&>p:first-child]:text-ink-950" />
                            <svg aria-hidden="true" viewBox="0 0 400 60" className="mt-auto hidden h-14 w-full pt-8 lg:block" fill="none">
                                <path d="M8 40 C 70 40, 90 14, 150 16" stroke="#7246e8" strokeWidth="2.5" strokeLinecap="round" />
                                <path d="M196 26 C 240 40, 280 44, 330 30" stroke="#7246e8" strokeOpacity="0.35" strokeWidth="2.5" strokeDasharray="3 7" strokeLinecap="round" />
                                <circle cx="8" cy="40" r="6" fill="#5429c4" />
                                <circle cx="173" cy="21" r="9" fill="#ffca1f" />
                                <path d="M173 16v6M173 25v.5" stroke="#0e0a1a" strokeWidth="2" strokeLinecap="round" />
                                <circle cx="392" cy="22" r="6" stroke="#5429c4" strokeWidth="2" strokeDasharray="2 3" />
                            </svg>
                            <span aria-hidden="true" className="absolute top-1/2 -right-[1.6rem] z-[2] hidden h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-cargo-400 text-ink-950 shadow-[0_0_0_6px_var(--color-paper-100)] lg:grid">
                                <ArrowRight className="h-4 w-4" />
                            </span>
                        </Reveal>
                        <Reveal delay={0.1} className="h-full">
                            <div id="approach" data-section="approach" data-tone="dark" className="grain relative flex h-full flex-col overflow-hidden rounded-[var(--radius-2xl)] bg-violet-800 p-7 text-paper-100 md:p-10 lg:p-12">
                                <div aria-hidden="true" className="aurora pointer-events-none absolute -top-1/3 -right-1/4 h-[80%] w-[70%] rounded-full bg-violet-500/40 blur-[100px]" />
                                <p className="relative mb-8 flex items-center gap-3">
                                    <span className="grid h-9 w-9 place-items-center rounded-full bg-cargo-400 font-mono text-xs text-ink-950">B</span>
                                    <span className="eyebrow">{t('services.approach')}</span>
                                </p>
                                <RichText html={service.approach} className="relative text-paper-100/85" />
                            </div>
                        </Reveal>
                    </div>
                </section>

                {service.process.length > 0 && (
                    <DarkPanel id="process" section="service_process" labelledBy="service-process-title">
                        <SectionHead id="service-process-title" eyebrow={service.title} title={t('services.process')} center />
                        <RouteStops steps={service.process} />
                    </DarkPanel>
                )}

                <section id="outcome" data-section="outcome" className="scroll-mt-32 py-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-12 lg:grid-cols-12">
                        <div className="lg:col-span-6">
                            <p className="eyebrow eyebrow-dot mb-6">{t('services.stop_outcome')}</p>
                            <SplitReveal text={t('services.outcome')} className="display text-display-md text-balance" />
                            <Reveal delay={0.1}>
                                <RichText html={service.outcome} className="mt-8 text-[var(--site-muted)]" />
                            </Reveal>
                        </div>
                        {service.deliverables.length > 0 && (
                            <Reveal delay={0.15} className="lg:col-span-5 lg:col-start-8">
                                {/* Manifes: daftar yang Anda terima, seperti lembar muatan */}
                                <div className="overflow-hidden rounded-[var(--radius-2xl)] bg-paper-50 shadow-e3 ring-1 ring-ink-950/[0.06]">
                                    <div className="flex items-center justify-between gap-4 bg-ink-950 px-6 py-4 text-paper-100">
                                        <span className="font-mono text-[0.65rem] tracking-[0.14em] uppercase">{t('services.manifest')}</span>
                                        <span className="num rounded-full bg-cargo-400 px-2.5 py-1 text-[0.65rem] text-ink-950">{String(service.deliverables.length).padStart(2, '0')}</span>
                                    </div>
                                    <p className="px-6 pt-6 text-sm font-medium text-stone-600">{t('services.deliverables')}</p>
                                    <Stagger as="ul" gap={0.06} className="px-6 pt-2 pb-4">
                                        {service.deliverables.map((d, i) => (
                                            <m.li key={d} variants={staggerItem} className="flex items-start gap-4 border-b border-dashed border-ink-950/12 py-4 last:border-0">
                                                <span className="num pt-0.5 text-[0.68rem] text-stone-500">{String(i + 1).padStart(2, '0')}</span>
                                                <span className="flex-1">{d}</span>
                                                <span aria-hidden="true" className="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-violet-600 text-paper-50">
                                                    <Check className="h-3.5 w-3.5" strokeWidth={3} />
                                                </span>
                                            </m.li>
                                        ))}
                                    </Stagger>
                                </div>
                            </Reveal>
                        )}
                    </div>
                </section>

                {cases.length > 0 && (
                    <section id="cases" data-section="service_cases" className="scroll-mt-32 bg-gradient-to-b from-paper-100 via-paper-200/70 to-paper-100 py-[var(--spacing-section-sm)]">
                        <div className="container-site">
                            <SectionHead eyebrow={t('services.stop_cases')} title={t('services.related_cases')} />
                        </div>
                        {cases.length === 1 ? (
                            <Reveal className="container-site">
                                <CaseCard item={cases[0]} featured />
                            </Reveal>
                        ) : (
                            <ul className="rail flex snap-x snap-mandatory gap-5 overflow-x-auto px-[var(--spacing-gutter)] pb-6 md:mx-auto md:max-w-[var(--container-site)] md:grid md:grid-cols-2 md:overflow-visible lg:grid-cols-3">
                                {cases.map((c, i) => (
                                    <Reveal as="li" key={c.id} delay={i * 0.08} className="w-[min(85vw,24rem)] shrink-0 snap-start md:w-auto">
                                        <CaseCard item={c} />
                                    </Reveal>
                                ))}
                            </ul>
                        )}
                    </section>
                )}

                {service.faqs.length > 0 && (
                    <section id="faq" data-section="service_faq" className="scroll-mt-32 py-[var(--spacing-section-sm)]">
                        <div className="container-site grid gap-10 lg:grid-cols-12">
                            <div className="lg:col-span-4">
                                <div className="lg:sticky lg:top-[calc(var(--header-h)+5rem)]">
                                    <p className="eyebrow eyebrow-dot mb-6">FAQ</p>
                                    <h2 className="display text-display-md text-balance">{t('services.faq')}</h2>
                                </div>
                            </div>
                            <div className="lg:col-span-8">
                                <FaqList faqs={service.faqs} />
                            </div>
                        </div>
                    </section>
                )}
            </div>

            <CtaBand title={t('services.cta_title', { service: service.title.toLowerCase() })} text={t('services.cta_text')} href={contactHref} location="service_cta" />

            {others.length > 0 && (
                <section className="pt-[var(--spacing-section-sm)] pb-[var(--spacing-section)]">
                    <div className="container-site">
                        <SectionHead eyebrow={t('nav.services')} title={t('services.others')} />
                    </div>
                    <ul className={cn('rail flex snap-x snap-mandatory gap-4 overflow-x-auto px-[var(--spacing-gutter)] pb-4 md:mx-auto md:max-w-[var(--container-site)] md:grid md:grid-cols-3 md:overflow-visible', others.length === 4 && 'lg:grid-cols-4', others.length >= 5 && 'lg:grid-cols-5')}>
                        {others.map((s, i) => (
                            <Reveal as="li" key={s.id} delay={i * 0.06} className="w-[min(72vw,17rem)] shrink-0 snap-start md:w-auto">
                                <ServiceTile item={s} index={i} />
                            </Reveal>
                        ))}
                    </ul>
                </section>
            )}
        </>
    );
}

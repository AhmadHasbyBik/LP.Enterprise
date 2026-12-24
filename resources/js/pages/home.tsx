import { usePage } from '@inertiajs/react';
import { Counter } from '@/components/motion/counter';
import { Deferred } from '@/components/motion/deferred';
import { Marquee } from '@/components/motion/marquee';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { PostCard, ServiceRow } from '@/components/sections/cards';
import { CasesHorizontal } from '@/components/sections/home/cases-horizontal';
import { Hero } from '@/components/sections/home/hero';
import { ProcessPinned } from '@/components/sections/home/process-pinned';
import { Testimonials } from '@/components/sections/home/testimonials';
import { ArrowLink } from '@/components/ui/button';
import { m } from 'framer-motion';
import { useT } from '@/lib/i18n';
import type { CaseCard, ClientItem, Metric, PageData, PostCard as Post, ServiceCard, SharedProps, Testimonial } from '@/types';

interface HomeContent {
    hero: {
        eyebrow: string;
        headline: string[];
        lead: string;
        primary_cta: string;
        secondary_cta: string;
    };
    intro: { eyebrow: string; title: string; text: string };
    value_props: { title: string; text: string }[];
    stats: Metric[];
    process: {
        eyebrow: string;
        title: string;
        steps: { title: string; text: string }[];
    };
    cases: { eyebrow: string; title: string; text: string };
    services: { eyebrow: string; title: string; text: string };
    clients: { eyebrow: string };
    testimonials: { eyebrow: string; title: string };
    insights: { eyebrow: string; title: string };
    cta: {
        eyebrow: string;
        title: string;
        text: string;
        button: string;
        whatsapp: string;
    };
}

interface Props {
    page: PageData<HomeContent>;
    services: ServiceCard[];
    cases: CaseCard[];
    clients: ClientItem[];
    testimonials: Testimonial[];
    posts: Post[];
}

export default function Home({ page, services, cases, clients, testimonials, posts }: Props) {
    const c = page.content;
    const { nav } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <>
            <Hero content={c.hero} metric={c.stats?.[1]} />

            {/* Pernyataan nilai — tipografi editorial besar (di bawah hero 100svh, ikut antrean Deferred) */}
            <Deferred placeholder="60rem">
                <section id="intro" data-section="intro" className="section relative">
                    <div className="container-site grid-12 gap-y-12">
                        <div className="col-span-4 md:col-span-3">
                            <p className="eyebrow eyebrow-dot">{c.intro.eyebrow}</p>
                        </div>
                        <div className="col-span-4 md:col-span-9">
                            <SplitReveal text={c.intro.title} className="display text-display-lg" />
                            <Reveal delay={0.2}>
                                <p className="mt-8 max-w-[56ch] text-body-lg text-[var(--site-muted)]">{c.intro.text}</p>
                            </Reveal>
                        </div>
                    </div>
                    <div className="container-site mt-[var(--spacing-section-sm)]">
                        <Stagger className="grid gap-px overflow-hidden rounded-[var(--radius-md)] bg-ink-950/10 md:grid-cols-3">
                            {c.value_props.map((v, i) => (
                                <m.div key={v.title} variants={staggerItem} className="group relative bg-paper-100 p-8 transition-colors duration-500 hover:bg-paper-50 md:p-10">
                                    <span className="num text-sm text-[var(--site-accent)]">{String(i + 1).padStart(2, '0')}</span>
                                    <h3 className="mt-10 text-heading-md font-medium">{v.title}</h3>
                                    <p className="mt-3 text-[var(--site-muted)]">{v.text}</p>
                                    <span aria-hidden="true" className="absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0 bg-cargo-500 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:scale-x-100" />
                                </m.div>
                            ))}
                        </Stagger>
                    </div>
                </section>
            </Deferred>

            {/* Bagian di bawah lipatan dirender bertahap setelah hero dilukis (lihat Deferred). */}
            <Deferred placeholder="20rem">
                {/* Angka pencapaian */}
                <section data-tone="ocean" data-section="stats" className="grain relative overflow-hidden bg-ocean-700 text-paper-100">
                    <div className="container-site relative z-[2] grid grid-cols-2 gap-y-12 py-[var(--spacing-section-sm)] md:grid-cols-4">
                        {c.stats.map((s, i) => (
                            <Reveal key={s.label} delay={i * 0.08} className="border-l border-paper-100/15 pl-5 md:pl-8">
                                <Counter value={s.value} decimals={s.decimals} prefix={s.prefix} suffix={s.suffix} className="text-[clamp(1.875rem,4vw,3.75rem)] leading-none" />
                                <p className="mt-4 max-w-[20ch] text-sm text-ocean-100">{s.label}</p>
                            </Reveal>
                        ))}
                    </div>
                </section>
            </Deferred>

            <Deferred>
                {/* Layanan */}
                <section data-section="services" className="section">
                    <div className="container-site">
                        <div className="mb-14 flex flex-col justify-between gap-8 md:flex-row md:items-end">
                            <div className="max-w-[44rem]">
                                <p className="eyebrow eyebrow-dot mb-6">{c.services.eyebrow}</p>
                                <SplitReveal text={c.services.title} className="display text-display-lg" />
                            </div>
                            <div className="max-w-[34ch]">
                                <p className="text-[var(--site-muted)]">{c.services.text}</p>
                                <ArrowLink href={nav.routes['services.index']} className="mt-5">
                                    {t('nav.all_services')}
                                </ArrowLink>
                            </div>
                        </div>
                        <div className="border-t hairline">
                            {services.map((s, i) => (
                                <Reveal key={s.id} delay={i * 0.04} y={20}>
                                    <ServiceRow item={s} index={i} />
                                </Reveal>
                            ))}
                        </div>
                    </div>
                </section>
            </Deferred>

            <Deferred>
                <ProcessPinned eyebrow={c.process.eyebrow} title={c.process.title} steps={c.process.steps} />
            </Deferred>

            {cases.length > 0 && (
                <Deferred>
                    <CasesHorizontal eyebrow={c.cases.eyebrow} title={c.cases.title} text={c.cases.text} cases={cases} />
                </Deferred>
            )}

            {/* Klien */}
            {clients.length > 0 && (
                <Deferred placeholder="10rem">
                    <section data-section="clients" className="border-y hairline py-14">
                        <p className="eyebrow mb-8 text-center">{c.clients.eyebrow}</p>
                        <Marquee speed={45} label={c.clients.eyebrow}>
                            {clients.map((cl) => (
                                <span key={cl.id} className="mx-8 flex items-center gap-3 whitespace-nowrap md:mx-12">
                                    {cl.logo ? (
                                        <img src={cl.logo.src} alt={cl.logo.alt || cl.name} className="h-8 w-auto opacity-70 grayscale" loading="lazy" />
                                    ) : (
                                        <>
                                            <span aria-hidden="true" className="h-2.5 w-2.5 rotate-45 bg-ink-950/70" />
                                            <span className="display text-[clamp(1.4rem,2.4vw,2rem)] tracking-[-0.02em] text-ink-950/75">{cl.name.replace(/^(PT|CV)\s+/, '')}</span>
                                        </>
                                    )}
                                </span>
                            ))}
                        </Marquee>
                    </section>
                </Deferred>
            )}

            {testimonials.length > 0 && (
                <Deferred>
                    <Testimonials eyebrow={c.testimonials.eyebrow} title={c.testimonials.title} items={testimonials} />
                </Deferred>
            )}

            {/* Wawasan terbaru */}
            {posts.length > 0 && (
                <Deferred>
                    <section data-section="insights" className="section border-t hairline">
                        <div className="container-site">
                            <div className="mb-12 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                                <div>
                                    <p className="eyebrow eyebrow-dot mb-6">{c.insights.eyebrow}</p>
                                    <SplitReveal text={c.insights.title} className="display text-display-lg max-w-[18ch]" />
                                </div>
                                <ArrowLink href={nav.routes['insights.index']}>{t('common.view_all')}</ArrowLink>
                            </div>
                            <div className="grid gap-10 md:grid-cols-12">
                                {posts.map((p, i) => (
                                    <Reveal key={p.id} delay={i * 0.08} className={i === 0 ? 'md:col-span-6' : 'md:col-span-3'}>
                                        <PostCard item={p} large={i === 0} />
                                    </Reveal>
                                ))}
                            </div>
                        </div>
                    </section>
                </Deferred>
            )}

            <Deferred>
                <CtaBand eyebrow={c.cta.eyebrow} title={c.cta.title} text={c.cta.text} button={c.cta.button} whatsappLabel={c.cta.whatsapp} location="home_cta" />
            </Deferred>
        </>
    );
}

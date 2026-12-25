import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Deferred } from '@/components/motion/deferred';
import { Marquee } from '@/components/motion/marquee';
import { Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { PostCard } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { CasesShowcase } from '@/components/sections/home/cases-showcase';
import { Hero } from '@/components/sections/home/hero';
import { ProcessSteps } from '@/components/sections/home/process-steps';
import { ServicesGrid } from '@/components/sections/home/services-grid';
import { SheetLabel } from '@/components/sections/home/sheet-label';
import { Testimonials } from '@/components/sections/home/testimonials';
import { Why } from '@/components/sections/home/why';
import { ArrowLink } from '@/components/ui/button';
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
            <Hero content={c.hero} stats={c.stats ?? []} />

            {/* Bagian di bawah lipatan dirender bertahap setelah hero dilukis (lihat Deferred). */}
            {clients.length > 0 && (
                <Deferred placeholder="9rem">
                    <section data-section="clients" className="border-b hairline">
                        <div className="container-site flex flex-col items-stretch md:flex-row">
                            <p className="eyebrow flex shrink-0 items-center gap-3 border-b hairline py-5 text-[var(--site-fg)] md:border-r md:border-b-0 md:py-9 md:pr-10">
                                <span aria-hidden="true" className="h-2 w-2 bg-signal-500" />
                                {c.clients.eyebrow}
                            </p>
                            <Marquee speed={45} label={c.clients.eyebrow} className="w-full min-w-0 self-center py-7 md:w-auto md:flex-1 md:py-0">
                                {clients.map((cl) => (
                                    <span key={cl.id} className="mx-7 flex items-center gap-3 whitespace-nowrap md:mx-10">
                                        {cl.logo ? (
                                            <img src={cl.logo.src} alt={cl.logo.alt || cl.name} className="h-8 w-auto opacity-70 grayscale" loading="lazy" />
                                        ) : (
                                            <>
                                                <span aria-hidden="true" className="font-mono text-[0.7rem] text-signal-600">
                                                    +
                                                </span>
                                                <span className="display text-[clamp(1.125rem,1.8vw,1.5rem)] tracking-[-0.01em] text-ink-950/75 uppercase [font-stretch:70%]">{cl.name.replace(/^(PT|CV)\s+/, '')}</span>
                                            </>
                                        )}
                                    </span>
                                ))}
                            </Marquee>
                        </div>
                    </section>
                </Deferred>
            )}

            <Deferred placeholder="60rem">
                <Why eyebrow={c.intro.eyebrow} title={c.intro.title} text={c.intro.text} props={c.value_props} />
            </Deferred>

            <Deferred>
                <ServicesGrid eyebrow={c.services.eyebrow} title={c.services.title} text={c.services.text} services={services} />
            </Deferred>

            <Deferred>
                <ProcessSteps eyebrow={c.process.eyebrow} title={c.process.title} steps={c.process.steps} />
            </Deferred>

            {cases.length > 0 && (
                <Deferred>
                    <CasesShowcase eyebrow={c.cases.eyebrow} title={c.cases.title} text={c.cases.text} cases={cases} />
                </Deferred>
            )}

            {testimonials.length > 0 && (
                <Deferred placeholder="40rem">
                    <Testimonials eyebrow={c.testimonials.eyebrow} title={c.testimonials.title} items={testimonials} />
                </Deferred>
            )}

            {/* Wawasan terbaru */}
            {posts.length > 0 && (
                <Deferred>
                    <section data-section="insights" className="section">
                        <div className="container-site">
                            <SheetLabel index={7} label={c.insights.eyebrow} />
                            <div className="mt-[clamp(2.5rem,5vw,4.5rem)] mb-12 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                                <div>
                                    <SplitReveal text={c.insights.title} className="display text-display-lg max-w-[20ch]" />
                                </div>
                                <ArrowLink href={nav.routes['insights.index']}>{t('common.view_all')}</ArrowLink>
                            </div>
                            <Stagger className="grid gap-x-6 gap-y-12 md:grid-cols-3">
                                {posts.slice(0, 3).map((p) => (
                                    <m.div key={p.id} variants={staggerItem}>
                                        <PostCard item={p} sharp />
                                    </m.div>
                                ))}
                            </Stagger>
                        </div>
                    </section>
                </Deferred>
            )}

            <Deferred>
                <CtaBand eyebrow={c.cta.eyebrow} title={c.cta.title} text={c.cta.text} button={c.cta.button} whatsappLabel={c.cta.whatsapp} location="home_cta" sharp />
            </Deferred>
        </>
    );
}

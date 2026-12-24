import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { Reveal } from '@/components/motion/reveal';
import { TiltCard } from '@/components/motion/tilt-card';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { DynamicIcon } from '@/components/ui/icon';
import { useT } from '@/lib/i18n';
import type { PageData, ServiceCard } from '@/types';

export default function ServicesIndex({ page, services }: { page: PageData<{ intro_title: string; intro_text: string; industries_title: string }>; services: ServiceCard[] }) {
    const t = useT();
    const industries = Array.from(new Set(services.flatMap((s) => s.industries)));

    return (
        <>
            <PageHero eyebrow={t('home.services_count', { n: services.length })} title={page.title} lead={page.subtitle} art={3} />

            <section data-section="services_grid" className="pb-[var(--spacing-section)]">
                <div className="container-site grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    {services.map((s, i) => (
                        <Reveal key={s.id} delay={(i % 3) * 0.08}>
                            <TiltCard className="h-full">
                                <Link href={s.url} className="group relative flex h-full flex-col overflow-hidden rounded-[var(--radius-lg)] bg-paper-50 p-8 ring-1 ring-ink-950/6 transition-[background-color,color,box-shadow] duration-500 hover:bg-ink-950 hover:text-paper-100 hover:shadow-e4 md:p-10">
                                    <div className="flex items-start justify-between">
                                        <span className="num text-sm text-[var(--site-muted)] group-hover:text-paper-100/60">{String(i + 1).padStart(2, '0')}</span>
                                        <span className="grid h-14 w-14 place-items-center rounded-full bg-saka-50 text-saka-700 transition-colors duration-500 group-hover:bg-vermilion-500 group-hover:text-ink-950">
                                            <DynamicIcon name={s.icon} className="h-6 w-6" />
                                        </span>
                                    </div>
                                    <h2 className="display mt-14 text-heading-lg">{s.title}</h2>
                                    <p className="mt-4 flex-1 text-[var(--site-muted)] group-hover:text-paper-100/75">{s.excerpt}</p>
                                    {s.deliverables && s.deliverables.length > 0 && (
                                        <ul className="mt-6 space-y-1.5 border-t border-current/10 pt-5 text-sm">
                                            {s.deliverables.slice(0, 3).map((d) => (
                                                <li key={d} className="flex gap-2">
                                                    <span aria-hidden="true" className="mt-2 h-px w-3 shrink-0 bg-vermilion-500" />
                                                    {d}
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                    <span className="mt-8 inline-flex items-center gap-2 text-sm font-medium">
                                        {t('common.learn_more')}
                                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" aria-hidden="true" />
                                    </span>
                                </Link>
                            </TiltCard>
                        </Reveal>
                    ))}
                </div>
            </section>

            <section data-tone="dark" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div className="container-site section relative z-[2] grid-12 gap-y-10">
                    <div className="col-span-4 md:col-span-5">
                        <p className="eyebrow eyebrow-dot mb-6">{page.content.industries_title}</p>
                        <h2 className="display text-display-md">{page.content.intro_title}</h2>
                        <p className="mt-6 text-paper-100/75">{page.content.intro_text}</p>
                    </div>
                    <ul className="col-span-4 flex flex-wrap content-start gap-3 md:col-span-6 md:col-start-7">
                        {industries.map((ind, i) => (
                            <Reveal as="li" key={ind} delay={i * 0.03} y={10} className="rounded-full border border-paper-100/20 px-5 py-2.5 text-sm">
                                {ind}
                            </Reveal>
                        ))}
                    </ul>
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="services_cta" />
        </>
    );
}

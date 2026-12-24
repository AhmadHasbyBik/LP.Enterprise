import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight, MapPin } from 'lucide-react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { PageHero } from '@/components/sections/page-hero';
import { DynamicIcon } from '@/components/ui/icon';
import { useT } from '@/lib/i18n';
import type { JobCard, PageData, SharedProps } from '@/types';

interface CareersContent {
    culture: { eyebrow: string; title: string; text: string };
    benefits: { title: string; text: string; icon: string }[];
    values_title: string;
    openings_title: string;
    empty_text: string;
    process: { title: string; text: string }[];
}

export default function CareersIndex({ page, jobs }: { page: PageData<CareersContent>; jobs: JobCard[] }) {
    const c = page.content;
    const t = useT();
    const { site } = usePage<SharedProps>().props;

    return (
        <>
            <PageHero eyebrow={t('nav.careers')} title={page.title} lead={page.subtitle} art={5} />

            <section className="pb-[var(--spacing-section)]">
                <div className="container-site grid-12 gap-y-10">
                    <div className="col-span-4 md:col-span-5">
                        <p className="eyebrow eyebrow-dot mb-6">{c.culture.eyebrow}</p>
                        <SplitReveal text={c.culture.title} className="display text-display-md" />
                    </div>
                    <Reveal className="col-span-4 md:col-span-6 md:col-start-7 md:pt-16">
                        <p className="text-body-lg text-[var(--site-muted)]">{c.culture.text}</p>
                    </Reveal>
                </div>
            </section>

            <section data-tone="dark" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div className="container-site section relative z-[2]">
                    <h2 className="display mb-14 text-display-md">{t('careers.benefits')}</h2>
                    <Stagger className="grid gap-px overflow-hidden rounded-[var(--radius-md)] bg-paper-100/10 sm:grid-cols-2 lg:grid-cols-3">
                        {c.benefits.map((b) => (
                            <m.div key={b.title} variants={staggerItem} className="bg-ink-950 p-8">
                                <DynamicIcon name={b.icon} className="h-7 w-7 text-vermilion-400" />
                                <h3 className="mt-8 text-heading-md font-medium">{b.title}</h3>
                                <p className="mt-3 text-paper-100/70">{b.text}</p>
                            </m.div>
                        ))}
                    </Stagger>
                </div>
            </section>

            <section id="lowongan" data-section="openings" className="section">
                <div className="container-site">
                    <SplitReveal text={c.openings_title || t('careers.openings')} className="display mb-12 text-display-lg" />
                    {jobs.length === 0 ? (
                        <p className="max-w-[52ch] text-body-lg text-[var(--site-muted)]">{c.empty_text || t('careers.no_openings', { email: site.email ?? '' })}</p>
                    ) : (
                        <ul className="border-t hairline">
                            {jobs.map((job, i) => (
                                <Reveal as="li" key={job.id} delay={i * 0.06} y={16}>
                                    <Link href={job.url} className="group grid gap-4 border-b hairline py-8 md:grid-cols-12 md:items-center">
                                        <div className="md:col-span-6">
                                            <p className="eyebrow mb-2">{job.department}</p>
                                            <h3 className="display text-heading-lg transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-2">{job.title}</h3>
                                        </div>
                                        <div className="flex flex-wrap gap-2 text-sm md:col-span-5">
                                            {job.location && (
                                                <span className="inline-flex items-center gap-1.5 rounded-full border hairline px-3 py-1">
                                                    <MapPin className="h-3.5 w-3.5" aria-hidden="true" />
                                                    {job.location}
                                                </span>
                                            )}
                                            <span className="rounded-full border hairline px-3 py-1">{job.type}</span>
                                            <span className="rounded-full border hairline px-3 py-1">{job.mode}</span>
                                            {job.closesAt && <span className="px-1 py-1 font-mono text-xs text-[var(--site-muted)]">{t('careers.deadline')}: {job.closesAt}</span>}
                                        </div>
                                        <span className="grid h-12 w-12 place-items-center justify-self-start rounded-full border hairline transition-colors group-hover:border-transparent group-hover:bg-vermilion-500 md:col-span-1 md:justify-self-end">
                                            <ArrowUpRight className="h-5 w-5" aria-hidden="true" />
                                        </span>
                                    </Link>
                                </Reveal>
                            ))}
                        </ul>
                    )}
                </div>
            </section>

            {c.process.length > 0 && (
                <section className="section border-t hairline bg-paper-200">
                    <div className="container-site">
                        <h2 className="display mb-12 text-display-md">{t('careers.process')}</h2>
                        <ol className="grid gap-8 md:grid-cols-4">
                            {c.process.map((p, i) => (
                                <Reveal as="li" key={p.title} delay={i * 0.08} className="border-t-2 border-ink-950 pt-6">
                                    <span className="num text-sm text-[var(--site-accent)]">{String(i + 1).padStart(2, '0')}</span>
                                    <h3 className="mt-3 text-heading-md font-medium">{p.title}</h3>
                                    <p className="mt-2 text-sm text-[var(--site-muted)]">{p.text}</p>
                                </Reveal>
                            ))}
                        </ol>
                    </div>
                </section>
            )}
        </>
    );
}

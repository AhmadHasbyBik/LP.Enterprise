import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowDown, ArrowUpRight, CalendarClock, MapPin } from 'lucide-react';
import { useMemo, useState } from 'react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ControlPanel, DarkPanel, RouteStops, SectionHead, StatRibbon } from '@/components/sections/arus';
import { PageHero } from '@/components/sections/page-hero';
import { DynamicIcon } from '@/components/ui/icon';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { JobCard, PageData, SharedProps } from '@/types';

interface CareersContent {
    culture: { eyebrow: string; title: string; text: string };
    benefits: { title: string; text: string; icon: string }[];
    values_title: string;
    openings_title: string;
    empty_text: string;
    process: { title: string; text: string }[];
}

const uniq = (xs: (string | null)[]) => Array.from(new Set(xs.filter(Boolean))) as string[];

export default function CareersIndex({ page, jobs }: { page: PageData<CareersContent>; jobs: JobCard[] }) {
    const c = page.content;
    const t = useT();
    const { site } = usePage<SharedProps>().props;
    const [dept, setDept] = useState<string | null>(null);
    const departments = useMemo(() => uniq(jobs.map((j) => j.department)), [jobs]);
    const list = dept ? jobs.filter((j) => j.department === dept) : jobs;

    return (
        <>
            <PageHero
                eyebrow={t('nav.careers')}
                title={page.title}
                lead={page.subtitle}
                panel={
                    jobs.length > 0 ? (
                        <ControlPanel label={c.openings_title || t('careers.openings')} right={`${jobs.length}`}>
                            <StatRibbon
                                items={[
                                    { label: t('careers.openings'), value: <span className="num text-[clamp(1.6rem,2.8vw,2.6rem)] leading-none text-cargo-400">{jobs.length}</span>, accent: true },
                                    { label: t('careers.department'), value: <span className="num text-[clamp(1.6rem,2.8vw,2.6rem)] leading-none">{departments.length}</span> },
                                    { label: t('careers.location'), value: <span className="block truncate text-[1.05rem] font-medium">{uniq(jobs.map((j) => j.location?.replace(/, [A-Z]{2}$/, '') ?? null)).join(' · ')}</span> },
                                    { label: t('careers.mode'), value: <span className="block truncate text-[1.05rem] font-medium">{uniq(jobs.map((j) => j.mode)).join(' · ')}</span> },
                                ]}
                            />
                        </ControlPanel>
                    ) : undefined
                }
            >
                {jobs.length > 0 && (
                    <a href="#lowongan" className="btn-shine group relative inline-flex h-14 items-center gap-3 rounded-full bg-cargo-400 pr-2 pl-7 font-medium text-ink-950 transition-colors hover:bg-cargo-300">
                        {t('careers.see_openings', { n: jobs.length })}
                        <span aria-hidden="true" className="grid h-10 w-10 place-items-center rounded-full bg-ink-950 text-paper-100">
                            <ArrowDown className="h-4 w-4 transition-transform duration-300 group-hover:translate-y-0.5" />
                        </span>
                    </a>
                )}
            </PageHero>

            <section data-section="culture" className="py-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-10 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <p className="eyebrow eyebrow-dot mb-6">{c.culture.eyebrow}</p>
                        <SplitReveal text={c.culture.title} className="display text-display-lg text-balance" />
                    </div>
                    <Reveal className="lg:col-span-4 lg:col-start-9">
                        <p className="text-body-lg text-[var(--site-muted)]">{c.culture.text}</p>
                    </Reveal>
                </div>
            </section>

            {c.benefits.length > 0 && (
                <DarkPanel section="benefits">
                    <SectionHead eyebrow={c.values_title || t('nav.careers')} title={t('careers.benefits')} />
                    <Stagger className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                        {c.benefits.map((b, i) => (
                            <m.div key={b.title} variants={staggerItem} className="group rounded-[var(--radius-2xl)] bg-paper-100/[0.04] p-6 ring-1 ring-paper-100/10 backdrop-blur-md transition-colors duration-500 hover:bg-paper-100/[0.08] md:p-8">
                                <div className="flex items-start justify-between">
                                    <span className={cn('grid h-12 w-12 place-items-center rounded-2xl', i === 0 ? 'bg-cargo-400 text-ink-950 shadow-[0_12px_30px_-10px_rgb(255_202_31/0.6)]' : 'bg-violet-600/40 text-paper-50 ring-1 ring-violet-300/30')}>
                                        <DynamicIcon name={b.icon} className="h-5 w-5" />
                                    </span>
                                    <span aria-hidden="true" className="num text-[0.65rem] text-paper-100/35">
                                        {String(i + 1).padStart(2, '0')}
                                    </span>
                                </div>
                                <h3 className="mt-10 font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                    {b.title}
                                </h3>
                                <p className="mt-3 text-paper-100/70">{b.text}</p>
                            </m.div>
                        ))}
                    </Stagger>
                </DarkPanel>
            )}

            <section id="lowongan" data-section="openings" className="scroll-mt-24 py-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <SectionHead eyebrow={t('careers.openings')} title={c.openings_title || t('careers.openings')} />
                    {jobs.length === 0 ? (
                        <p className="max-w-[52ch] rounded-[var(--radius-2xl)] bg-paper-50 p-8 text-body-lg text-stone-600 shadow-e1 ring-1 ring-ink-950/[0.06]">{c.empty_text || t('careers.no_openings', { email: site.email ?? '' })}</p>
                    ) : (
                        <>
                            {departments.length > 1 && (
                                <div role="group" aria-label={t('careers.department')} className="rail -mx-[var(--spacing-gutter)] mb-8 flex gap-2 overflow-x-auto px-[var(--spacing-gutter)] pb-1">
                                    {[null, ...departments].map((d) => {
                                        const on = dept === d;
                                        const n = d ? jobs.filter((j) => j.department === d).length : jobs.length;

                                        return (
                                            <button
                                                key={d ?? 'all'}
                                                type="button"
                                                aria-pressed={on}
                                                onClick={() => setDept(d)}
                                                className={cn('flex h-11 shrink-0 items-center gap-2.5 rounded-full pr-2 pl-5 text-sm ring-1 transition-colors duration-300', on ? 'bg-ink-950 text-paper-100 ring-ink-950' : 'bg-paper-50 ring-ink-950/[0.08] hover:ring-ink-950/30')}
                                            >
                                                {d ?? t('common.all')}
                                                <span className={cn('num grid h-7 min-w-7 place-items-center rounded-full px-1.5 text-[0.62rem]', on ? 'bg-cargo-400 text-ink-950' : 'bg-ink-950/[0.06]')}>{n}</span>
                                            </button>
                                        );
                                    })}
                                </div>
                            )}
                            <ul className="grid gap-4 md:grid-cols-2 lg:gap-5">
                                {list.map((job, i) => (
                                    <Reveal as="li" key={job.id} delay={(i % 2) * 0.06} y={16}>
                                        <Link href={job.url} className="spotlight group flex h-full flex-col rounded-[var(--radius-2xl)] bg-paper-50 p-6 shadow-e1 ring-1 ring-ink-950/[0.06] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1 hover:shadow-e4 md:p-8">
                                            <div className="flex items-start justify-between gap-4">
                                                <span className="inline-flex items-center gap-2 rounded-full bg-violet-50 px-3 py-1.5 font-mono text-[0.6rem] tracking-[0.12em] text-violet-700 uppercase">
                                                    <span aria-hidden="true" className="h-1.5 w-1.5 rounded-full bg-violet-600" />
                                                    {job.department}
                                                </span>
                                                <span className="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors duration-500 group-hover:bg-cargo-400 group-hover:text-ink-950">
                                                    <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                                                </span>
                                            </div>
                                            <h3 className="mt-6 font-display text-heading-lg font-semibold tracking-tight text-balance" style={{ fontStretch: '92%' }}>
                                                {job.title}
                                            </h3>
                                            {job.summary && <p className="mt-3 line-clamp-2 text-stone-600">{job.summary}</p>}
                                            <div className="mt-auto flex flex-wrap items-center gap-2 pt-7 text-sm">
                                                {job.location && (
                                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-ink-950/[0.05] px-3 py-1.5">
                                                        <MapPin className="h-3.5 w-3.5 text-violet-600" aria-hidden="true" />
                                                        {job.location}
                                                    </span>
                                                )}
                                                <span className="rounded-full bg-ink-950/[0.05] px-3 py-1.5">{job.type}</span>
                                                <span className="rounded-full bg-ink-950/[0.05] px-3 py-1.5">{job.mode}</span>
                                                {job.closesAt && (
                                                    <span className="ml-auto inline-flex items-center gap-1.5 font-mono text-[0.68rem] text-stone-600">
                                                        <CalendarClock className="h-3.5 w-3.5" aria-hidden="true" />
                                                        {t('careers.deadline')}: {job.closesAt}
                                                    </span>
                                                )}
                                            </div>
                                        </Link>
                                    </Reveal>
                                ))}
                            </ul>
                        </>
                    )}
                </div>
            </section>

            {c.process.length > 0 && (
                <section data-section="hiring_process" className="bg-gradient-to-b from-paper-100 via-paper-200/70 to-paper-100 py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <SectionHead eyebrow={t('nav.careers')} title={t('careers.process')} center />
                        <RouteStops steps={c.process} />
                    </div>
                </section>
            )}
        </>
    );
}

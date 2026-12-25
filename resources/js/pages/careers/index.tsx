import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowBox, SectionIntro, SheetLabel, Tag, code, pad } from '@/components/sections/sheet';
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
    const departments = new Set(jobs.map((j) => j.department)).size;
    const locations = new Set(jobs.map((j) => j.location).filter(Boolean)).size;

    return (
        <>
            <PageHero
                eyebrow={t('nav.careers')}
                title={page.title}
                lead={page.subtitle}
                sheet="KR—00"
                art="crane"
                meta={[
                    { label: t('careers.openings'), value: pad(jobs.length) },
                    { label: t('careers.department'), value: pad(departments) },
                    { label: t('careers.location'), value: pad(locations) },
                    { label: t('careers.process'), value: `${pad(c.process.length)} ${t('sheet.careers.stages')}` },
                ]}
            />

            <section className="section section-first">
                <div className="container-site">
                    <SectionIntro index={1} label={c.culture.eyebrow} sheet="KR—01" title={c.culture.title} text={c.culture.text} />
                </div>
            </section>

            <section data-tone="dark" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem] [mask-image:linear-gradient(to_bottom,#000,transparent_80%)]" />
                <div className="container-site section relative z-[2]">
                    <SheetLabel index={2} label={t('careers.benefits')} code="KR—02" />
                    <h2 className="sr-only">{t('careers.benefits')}</h2>
                    <Stagger className="mt-12 grid border-t border-l border-paper-100/15 sm:grid-cols-2 lg:grid-cols-3">
                        {c.benefits.map((b, i) => (
                            <m.div key={b.title} variants={staggerItem} className="group relative border-r border-b border-paper-100/15 p-7 transition-colors duration-500 hover:bg-paper-100/[0.04] md:p-8">
                                <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-400 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-full" />
                                <div className="flex items-start justify-between">
                                    <span className="grid h-11 w-11 place-items-center bg-paper-100/[0.07] text-signal-400 transition-colors duration-500 group-hover:bg-signal-400 group-hover:text-ink-950">
                                        <DynamicIcon name={b.icon} className="h-5 w-5" />
                                    </span>
                                    <span aria-hidden="true" className="font-mono text-[0.62rem] tracking-[0.14em] text-paper-100/45">
                                        B-{pad(i + 1)}
                                    </span>
                                </div>
                                <h3 className="display mt-8 text-heading-lg uppercase [font-stretch:70%]">{b.title}</h3>
                                <p className="mt-3 text-[0.9375rem] leading-relaxed text-paper-100/68">{b.text}</p>
                            </m.div>
                        ))}
                    </Stagger>
                </div>
            </section>

            <section id="lowongan" data-section="openings" className="section">
                <div className="container-site">
                    <SheetLabel index={3} label={t('sheet.careers.register')} code="KR—03" />
                    <SplitReveal text={c.openings_title || t('careers.openings')} className="display mt-[clamp(2rem,4vw,3.75rem)] text-display-lg" />
                    {jobs.length === 0 ? (
                        <p className="mt-10 max-w-[52ch] border-l-2 border-signal-500 pl-5 text-body-lg text-[var(--site-muted)]">{c.empty_text || t('careers.no_openings', { email: site.email ?? '' })}</p>
                    ) : (
                        <div className="mt-12">
                            <div className="flex items-end justify-between gap-4 border-b-[3px] border-ink-950 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">
                                <p>{t('sheet.careers.list')}</p>
                                <p aria-hidden="true" className="text-stone-600">
                                    {pad(jobs.length)} {t('sheet.items')}
                                </p>
                            </div>
                            <div aria-hidden="true" className="hidden grid-cols-12 gap-x-6 border-b border-ink-950/15 py-3 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase lg:grid">
                                <span className="col-span-1">No.</span>
                                <span className="col-span-4">{t('sheet.careers.position')}</span>
                                <span className="col-span-2">{t('careers.location')}</span>
                                <span className="col-span-2">{t('careers.type')}</span>
                                <span className="col-span-2">{t('careers.deadline')}</span>
                                <span className="col-span-1" />
                            </div>
                            <ul>
                                {jobs.map((job, i) => (
                                    <Reveal as="li" key={job.id} delay={i * 0.06} y={16}>
                                        <Link href={job.url} className="group relative isolate grid grid-cols-[auto_1fr_auto] items-center gap-x-5 gap-y-3 border-b border-ink-950/15 py-6 lg:grid-cols-12 lg:gap-x-6 lg:py-7">
                                            <span aria-hidden="true" className="absolute inset-y-0 -right-[var(--spacing-gutter)] -left-[var(--spacing-gutter)] -z-[1] origin-left scale-x-0 bg-paper-50 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:scale-x-100" />
                                            <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-32" />
                                            <span className="num self-start pt-1 text-[0.7rem] text-signal-600 lg:col-span-1 lg:self-center lg:pt-0">{code('KR', i + 1)}</span>
                                            <div className="min-w-0 lg:col-span-4">
                                                <p className="font-mono text-[0.62rem] tracking-[0.14em] text-stone-600 uppercase">{job.department}</p>
                                                <h3 className="display mt-1.5 text-heading-lg uppercase [font-stretch:70%] transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-x-2">{job.title}</h3>
                                            </div>
                                            <ArrowBox className="row-span-2 self-start lg:order-last lg:col-span-1 lg:row-span-1 lg:self-center lg:justify-self-end" />
                                            <div className="col-start-2 flex flex-wrap items-center gap-1.5 lg:col-span-4 lg:col-start-auto lg:grid lg:grid-cols-2 lg:gap-x-6">
                                                <span className="text-sm lg:block">{job.location ?? '—'}</span>
                                                <span className="flex flex-wrap gap-1.5">
                                                    <Tag>{job.type}</Tag>
                                                    <Tag>{job.mode}</Tag>
                                                </span>
                                            </div>
                                            <span className="col-start-2 font-mono text-[0.7rem] text-[var(--site-muted)] lg:col-span-2 lg:col-start-auto">
                                                {job.closesAt ? (
                                                    <>
                                                        <span className="lg:sr-only">{t('careers.deadline')}: </span>
                                                        {job.closesAt}
                                                    </>
                                                ) : (
                                                    '—'
                                                )}
                                            </span>
                                        </Link>
                                    </Reveal>
                                ))}
                            </ul>
                        </div>
                    )}
                </div>
            </section>

            {c.process.length > 0 && (
                <section className="section border-t hairline bg-paper-200/60">
                    <div className="container-site">
                        <SheetLabel index={4} label={t('careers.process')} code="KR—04" />
                        <h2 className="display mt-[clamp(2rem,4vw,3.75rem)] text-display-md">{t('careers.process')}</h2>
                        <ol className="relative mt-12 grid gap-y-10 md:grid-cols-4 md:gap-x-6">
                            <span aria-hidden="true" className="absolute top-[7px] right-0 left-0 hidden h-px bg-ink-950/25 md:block" />
                            {c.process.map((p, i) => (
                                <Reveal as="li" key={p.title} delay={i * 0.08} className="relative pl-8 md:pl-0">
                                    <span aria-hidden="true" className="absolute top-0 left-0 h-3.5 w-3.5 rotate-45 border-2 border-paper-200 bg-signal-500 md:relative md:block" />
                                    {i < c.process.length - 1 && <span aria-hidden="true" className="absolute top-4 bottom-[-2.5rem] left-[6px] w-px bg-ink-950/20 md:hidden" />}
                                    <p className="font-mono text-[0.64rem] tracking-[0.14em] text-signal-600 uppercase md:mt-6">
                                        {t('home.step')} {pad(i + 1)}
                                    </p>
                                    <h3 className="mt-2 font-display text-heading-md font-semibold [font-stretch:80%]">{p.title}</h3>
                                    <p className="mt-2 text-sm leading-relaxed text-[var(--site-muted)]">{p.text}</p>
                                </Reveal>
                            ))}
                        </ol>
                    </div>
                </section>
            )}
        </>
    );
}

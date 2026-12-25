import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { pad, roman, SectionHead } from '@/components/sections/editorial';
import { Chapter } from '@/components/sections/home/chapter';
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

const COLS = 'md:grid-cols-[3rem_minmax(0,5fr)_minmax(0,2.4fr)_minmax(0,2.4fr)_minmax(0,2.6fr)_3rem]';

export default function CareersIndex({ page, jobs }: { page: PageData<CareersContent>; jobs: JobCard[] }) {
    const c = page.content;
    const t = useT();
    const { site } = usePage<SharedProps>().props;
    const departments = new Set(jobs.map((j) => j.department)).size;
    const ch = { culture: 1, benefits: 2, openings: 3, process: 4 };

    return (
        <>
            <PageHero
                chapter={5}
                eyebrow={t('nav.careers')}
                title={page.title}
                lead={page.subtitle}
                meta={[
                    { label: t('careers.openings'), value: pad(jobs.length) },
                    ...(departments > 0 ? [{ label: t('editorial.careers.departments'), value: pad(departments) }] : []),
                    ...(c.benefits.length > 0 ? [{ label: t('careers.benefits'), value: pad(c.benefits.length) }] : []),
                    ...(c.process.length > 0 ? [{ label: t('editorial.careers.stages'), value: pad(c.process.length) }] : []),
                ]}
            >
                {jobs.length > 0 && (
                    <a href="#lowongan" className="group mt-9 inline-flex items-center gap-3 font-medium">
                        <span className="link-underline-static">{t('editorial.careers.see_openings')}</span>
                        <span aria-hidden="true" className="grid h-9 w-9 place-items-center rounded-full bg-ink-950 text-paper-100 transition-colors group-hover:bg-lime-400 group-hover:text-ink-950">
                            ↓
                        </span>
                    </a>
                )}
            </PageHero>

            {/* Budaya: pernyataan serif + paragraf berhuruf awal besar */}
            <section data-section="culture" className="section">
                <div className="container-site">
                    <Chapter number={ch.culture} label={c.culture.eyebrow} />
                    <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                        <div className="relative lg:col-span-10 lg:col-start-2">
                            <span aria-hidden="true" className="serif-italic absolute top-[-0.08em] -left-[0.5em] hidden text-[clamp(4rem,7vw,7.5rem)] leading-none text-lime-500 lg:block">
                                “
                            </span>
                            <SplitReveal text={c.culture.title} className="serif-display text-[clamp(2rem,1.2rem+3vw,4.25rem)] leading-[1.06] tracking-[-0.03em] text-balance" />
                        </div>
                        <Reveal delay={0.1} className="lg:col-span-7 lg:col-start-6">
                            <p className={cn('drop-cap text-[1.0625rem] leading-[1.75] text-stone-700', c.culture.text.length > 420 ? 'md:columns-2 md:gap-10' : 'max-w-[58ch]')}>{c.culture.text}</p>
                        </Reveal>
                    </div>
                </div>
            </section>

            {/* Manfaat: tabel buku besar gelap */}
            {c.benefits.length > 0 && (
                <section data-tone="dark" data-section="benefits" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="absolute -top-1/3 left-1/2 h-[70vh] w-[80vw] -translate-x-1/2 rounded-full bg-saka-500/20 blur-[140px]" />
                    </div>
                    <div className="container-site section relative z-[2]">
                        <SectionHead chapter={ch.benefits} label={t('careers.benefits')} title={c.values_title || t('careers.benefits')} />
                        <span aria-hidden="true" className="block h-[1.5px] bg-paper-100" />
                        <Stagger as="ol" className="grid sm:grid-cols-2 lg:grid-cols-3">
                            {c.benefits.map((b, i) => (
                                <m.li key={b.title} variants={staggerItem} className={cn('group border-b border-paper-100/[0.14] py-9 sm:px-8 lg:py-11', i % 2 === 0 ? 'sm:border-l-0 sm:pl-0' : 'sm:border-l', i % 3 === 0 ? 'lg:border-l-0 lg:pl-0' : 'lg:border-l lg:pl-8')}>
                                    <div className="flex items-baseline justify-between gap-4">
                                        <span aria-hidden="true" className="serif-italic text-[clamp(2.4rem,3vw,3.2rem)] leading-none text-lime-300">
                                            {roman(i + 1)}
                                        </span>
                                        <DynamicIcon name={b.icon} className="h-5 w-5 text-paper-100/50" />
                                    </div>
                                    <h3 className="serif-display mt-8 text-[clamp(1.5rem,1.25rem+0.8vw,2rem)] leading-[1.08] tracking-[-0.025em]">{b.title}</h3>
                                    <p className="mt-3 max-w-[40ch] text-paper-100/70">{b.text}</p>
                                </m.li>
                            ))}
                        </Stagger>
                        <span aria-hidden="true" className="rule-double mt-px block text-paper-100/50" />
                    </div>
                </section>
            )}

            {/* Lowongan: tabel daftar */}
            <section id="lowongan" data-section="openings" className="section scroll-mt-24">
                <div className="container-site">
                    <SectionHead chapter={ch.openings} label={t('careers.openings')} aside={t('editorial.items', { n: jobs.length })} title={c.openings_title || t('careers.openings')} />
                    {jobs.length === 0 ? (
                        <div className="border-y-[1.5px] border-ink-950 py-16">
                            <p className="serif-display max-w-[34ch] text-[clamp(1.5rem,1.2rem+1vw,2.2rem)] leading-[1.2] tracking-[-0.02em]">{c.empty_text || t('careers.no_openings', { email: site.email ?? '' })}</p>
                        </div>
                    ) : (
                        <>
                            <div aria-hidden="true" className={cn('hidden gap-x-6 pb-3 md:grid', COLS)}>
                                <span className="eyebrow">No.</span>
                                <span className="eyebrow">{t('editorial.careers.position')}</span>
                                <span className="eyebrow">{t('careers.location')}</span>
                                <span className="eyebrow">{t('careers.type')}</span>
                                <span className="eyebrow">{t('careers.deadline')}</span>
                                <span />
                            </div>
                            <Stagger as="ul" className="isolate border-t-[1.5px] border-ink-950" gap={0.07}>
                                {jobs.map((job, i) => (
                                    <m.li key={job.id} variants={staggerItem}>
                                        <Link href={job.url} className={cn('group relative grid grid-cols-[2.25rem_1fr_auto] items-baseline gap-x-4 gap-y-2 border-b hairline py-7 focus-visible:outline-offset-[-2px] md:gap-x-6 md:py-9', COLS)}>
                                            <span aria-hidden="true" className="absolute inset-y-0 -right-4 -left-4 -z-10 origin-left scale-x-0 rounded-[4px] bg-paper-50 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-x-100 md:-right-6 md:-left-6" />
                                            <span className="num text-[0.75rem] text-[var(--site-accent-text)]">{pad(i + 1)}</span>
                                            <div className="min-w-0">
                                                <h3 className="serif-display text-[clamp(1.55rem,1.2rem+1.2vw,2.35rem)] leading-[1.06] tracking-[-0.03em] transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-1.5">{job.title}</h3>
                                                <p className="mt-2 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">{job.department}</p>
                                            </div>
                                            <span className="col-start-2 text-[0.95rem] md:col-start-3 md:row-start-1">{job.location}</span>
                                            <span className="col-start-2 text-[0.95rem] text-[var(--site-muted)] md:col-start-4 md:row-start-1 md:text-[var(--site-fg)]">
                                                {job.type}
                                                <span className="text-[var(--site-muted)]"> · {job.mode}</span>
                                            </span>
                                            <span className="col-start-2 font-mono text-[0.75rem] tracking-[0.04em] text-stone-600 md:col-start-5 md:row-start-1">{job.closesAt ?? '—'}</span>
                                            <span aria-hidden="true" className="col-start-3 row-start-1 grid h-11 w-11 place-items-center self-start rounded-full border hairline transition-colors duration-500 group-hover:border-transparent group-hover:bg-ink-950 group-hover:text-lime-300 md:col-start-6 md:justify-self-end">
                                                <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
                                            </span>
                                        </Link>
                                    </m.li>
                                ))}
                            </Stagger>
                            <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                        </>
                    )}
                </div>
            </section>

            {/* Proses rekrutmen */}
            {c.process.length > 0 && (
                <section data-section="hiring_process" className="section bg-paper-200/55">
                    <div className="container-site">
                        <SectionHead chapter={ch.process} label={t('careers.process')} aside={t('home.ledger')} title={t('careers.process')} />
                        <span aria-hidden="true" className="block h-[1.5px] bg-ink-950" />
                        <ol className={cn('grid', c.process.length >= 4 ? 'md:grid-cols-4' : 'md:grid-cols-3')}>
                            {c.process.map((p, i) => (
                                <Reveal as="li" key={p.title} delay={i * 0.1} className={cn('grid grid-cols-[4rem_1fr] gap-x-4 border-ink-950/15 py-9 md:flex md:flex-col md:px-7 md:py-11', i > 0 && 'border-t md:border-t-0 md:border-l', i === 0 && 'md:pl-0')}>
                                    <span aria-hidden="true" className="serif-italic text-[clamp(2.4rem,3vw,3.4rem)] leading-none text-lime-700">
                                        {roman(i + 1)}
                                    </span>
                                    <div className="md:mt-10">
                                        <h3 className="serif-display text-[clamp(1.45rem,1.2rem+0.7vw,1.9rem)] leading-[1.08] tracking-[-0.025em]">{p.title}</h3>
                                        <p className="mt-3 text-[0.95rem] text-[var(--site-muted)]">{p.text}</p>
                                    </div>
                                </Reveal>
                            ))}
                        </ol>
                        <span aria-hidden="true" className="rule-double block text-ink-950/60" />
                    </div>
                </section>
            )}
        </>
    );
}

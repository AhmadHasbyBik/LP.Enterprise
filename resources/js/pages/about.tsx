import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useMotion } from '@/components/motion/motion-context';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { pad, PlateCaption, roman, SectionHead } from '@/components/sections/editorial';
import { Chapter } from '@/components/sections/home/chapter';
import { PageHero } from '@/components/sections/page-hero';
import { TeamCard } from '@/components/sections/team-card';
import { Timeline } from '@/components/sections/timeline';
import { Picture } from '@/components/ui/picture';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { ClientItem, PageData, SharedProps, TeamMember } from '@/types';

interface AboutContent {
    story: { eyebrow: string; title: string; body: string };
    vision: string;
    mission: string[];
    values: { title: string; text: string }[];
    milestones: { year: string; title: string; text: string }[];
    team: { eyebrow: string; title: string; text: string };
    recognition: { eyebrow: string; title: string };
}

/** Paraf para partner yang tergambar di kaki surat. */
function Signature() {
    const { reduced } = useMotion();
    const { site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <div className="mt-12 flex flex-wrap items-end gap-x-6 gap-y-3 border-t hairline pt-6">
            <svg viewBox="0 0 200 48" className="h-12 w-40 text-ink-950" fill="none" aria-hidden="true">
                <m.path
                    d="M4 34 C 20 8, 30 40, 44 22 S 66 8, 72 28 S 94 40, 108 18 S 134 12, 140 28 C 150 40, 160 14, 172 24 L 196 22"
                    stroke="currentColor"
                    strokeWidth="1.6"
                    strokeLinecap="round"
                    initial={reduced ? false : { pathLength: 0 }}
                    whileInView={{ pathLength: 1 }}
                    viewport={{ once: true, amount: 0.8 }}
                    transition={{ duration: 2, ease: 'easeInOut' }}
                />
            </svg>
            <p className="pb-1 font-mono text-[0.68rem] tracking-[0.14em] text-stone-600 uppercase">
                {t('editorial.about.signed')} <span className="text-ink-950">{site.name}</span>
            </p>
        </div>
    );
}

export default function About({ page, team, recognition }: { page: PageData<AboutContent>; team: TeamMember[]; recognition: ClientItem[] }) {
    const c = page.content;
    const t = useT();
    const founded = c.milestones[0]?.year;
    const ch = { story: 1, vision: 2, values: 3, milestones: 4, team: 5, recognition: 6 };

    return (
        <>
            <PageHero
                chapter={3}
                eyebrow={t('nav.about')}
                title={page.title}
                lead={page.subtitle}
                meta={[
                    ...(founded ? [{ label: t('editorial.about.founded'), value: founded }] : []),
                    { label: t('editorial.about.team'), value: pad(team.length) },
                    { label: t('editorial.about.milestones'), value: pad(c.milestones.length) },
                    ...(recognition.length > 0 ? [{ label: t('editorial.about.recognition'), value: pad(recognition.length) }] : []),
                ]}
            />

            {/* Surat dari para partner */}
            <section data-section="story" className="section">
                <div className="container-site">
                    <Chapter number={ch.story} label={c.story.eyebrow} aside={t('editorial.about.letter')} />
                    <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid gap-y-12 lg:grid-cols-12 lg:gap-x-10">
                        <figure className="lg:col-span-5">
                            <div className="lg:sticky lg:top-[calc(var(--header-h)+2.5rem)]">
                                <ImageReveal className="aspect-[4/5] rounded-[6px] shadow-e3 ring-1 ring-ink-950/[0.06]">
                                    <Picture image={page.image} seed={7} className="h-full" alt={c.story.title} />
                                </ImageReveal>
                                <PlateCaption index={1}>{c.story.eyebrow}</PlateCaption>
                            </div>
                        </figure>
                        <div className="min-w-0 lg:col-span-6 lg:col-start-7">
                            <SplitReveal text={c.story.title} className="serif-display text-[clamp(2.1rem,1.3rem+2.8vw,4rem)] leading-[1.04] tracking-[-0.035em]" />
                            <Reveal delay={0.15} amount={0.05}>
                                <RichText html={c.story.body} className="prose-article mt-10" />
                                <Signature />
                            </Reveal>
                        </div>
                    </div>
                </div>
            </section>

            {/* Visi & misi */}
            <section data-tone="dark" data-section="vision" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                    <div className="absolute -top-1/3 left-1/2 h-[70vh] w-[80vw] -translate-x-1/2 rounded-full bg-saka-500/20 blur-[140px]" />
                </div>
                <div className="container-site section relative z-[2]">
                    <Chapter number={ch.vision} label={t('about.vision')} />
                    <div className="relative mt-[clamp(2.5rem,5vw,4.5rem)] lg:pl-[8%]">
                        <span aria-hidden="true" className="serif-italic absolute top-[-0.05em] left-0 hidden text-[clamp(4rem,7vw,7.5rem)] leading-none text-lime-400 lg:block">
                            “
                        </span>
                        <SplitReveal text={c.vision} className="serif-display max-w-[24ch] text-[clamp(2.2rem,1.3rem+3.4vw,5rem)] leading-[1.04] tracking-[-0.035em]" />
                    </div>
                    <span aria-hidden="true" className="mt-[var(--spacing-section-sm)] block h-[1.5px] bg-paper-100" />
                    <ol className={cn('grid', c.mission.length >= 3 ? 'md:grid-cols-3' : 'md:grid-cols-2')}>
                        {c.mission.map((mi, i) => (
                            <Reveal as="li" key={mi} delay={i * 0.1} className={cn('border-paper-100/[0.14] py-9 md:py-12 md:pr-10', i > 0 && 'border-t md:border-t-0 md:border-l md:pl-10')}>
                                <span aria-hidden="true" className="serif-italic text-[clamp(2.6rem,3.4vw,3.6rem)] leading-none text-lime-300">
                                    {roman(i + 1)}
                                </span>
                                <p className="mt-6 text-[1.05rem] leading-relaxed text-paper-100/85">{mi}</p>
                            </Reveal>
                        ))}
                    </ol>
                    <span aria-hidden="true" className="rule-double block text-paper-100/50" />
                </div>
            </section>

            {/* Prinsip kerja */}
            <section data-section="values" className="section">
                <div className="container-site">
                    <SectionHead chapter={ch.values} label={t('editorial.about.values')} title={t('editorial.about.values_title')} />
                    <Stagger as="ol" className="grid border-t-[1.5px] border-ink-950 md:grid-cols-2">
                        {c.values.map((v, i) => (
                            <m.li key={v.title} variants={staggerItem} className={cn('group grid grid-cols-[3.5rem_1fr] gap-x-5 border-b hairline py-9 md:py-11', i % 2 === 1 ? 'md:border-l md:pl-10' : 'md:pr-10')}>
                                <span aria-hidden="true" className="serif-italic text-[2.6rem] leading-none text-lime-700 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:-translate-y-1">
                                    {String.fromCharCode(97 + i)}.
                                </span>
                                <div>
                                    <h3 className="serif-display text-[clamp(1.6rem,1.3rem+1vw,2.3rem)] leading-[1.05] tracking-[-0.03em]">{v.title}</h3>
                                    <p className="mt-3 max-w-[46ch] text-[var(--site-muted)]">{v.text}</p>
                                </div>
                            </m.li>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Perjalanan: buku besar */}
            <section data-section="milestones" className="section bg-paper-200/55">
                <div className="container-site">
                    <SectionHead chapter={ch.milestones} label={t('about.milestones')} aside={t('home.ledger')} title={t('editorial.about.milestones_title')} />
                    <Timeline items={c.milestones} />
                </div>
            </section>

            {/* Indeks partner */}
            <section data-section="team" className="section">
                <div className="container-site">
                    <SectionHead chapter={ch.team} label={c.team.eyebrow} aside={t('editorial.about.index')} title={c.team.title}>
                        <p>{c.team.text}</p>
                    </SectionHead>
                    <div className="grid grid-cols-1 gap-x-8 gap-y-16 sm:grid-cols-2 lg:grid-cols-4">
                        {team.map((member, i) => (
                            <Reveal key={member.id} delay={(i % 4) * 0.08}>
                                <TeamCard member={member} index={i} />
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            {recognition.length > 0 && (
                <section data-section="recognition" className="section pt-0">
                    <div className="container-site">
                        <SectionHead chapter={ch.recognition} label={c.recognition.eyebrow} title={c.recognition.title} />
                        <div aria-hidden="true" className="hidden grid-cols-[3.5rem_minmax(0,4fr)_minmax(0,5fr)_minmax(0,2fr)_4rem] gap-x-6 pb-3 md:grid">
                            <span className="eyebrow">No.</span>
                            <span className="eyebrow">{t('editorial.about.recognition')}</span>
                            <span className="eyebrow">{t('editorial.about.note')}</span>
                            <span className="eyebrow">{t('editorial.about.type')}</span>
                            <span className="eyebrow text-right">{t('common.year')}</span>
                        </div>
                        <ul className="border-t-[1.5px] border-ink-950">
                            {recognition.map((r, i) => (
                                <Reveal as="li" key={r.id} delay={i * 0.03} y={14} className="grid grid-cols-[2.5rem_1fr_auto] items-baseline gap-x-4 gap-y-1.5 border-b hairline py-6 md:grid-cols-[3.5rem_minmax(0,4fr)_minmax(0,5fr)_minmax(0,2fr)_4rem] md:gap-x-6">
                                    <span className="num text-[0.75rem] text-[var(--site-accent-text)]">{pad(i + 1)}</span>
                                    <p className="serif-display text-[1.35rem] leading-tight tracking-[-0.02em]">{r.name}</p>
                                    <p className="col-start-2 row-start-2 text-[0.92rem] text-[var(--site-muted)] md:col-start-3 md:row-start-1">{r.description}</p>
                                    <p className="col-start-2 row-start-3 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase md:col-start-4 md:row-start-1">{t(`editorial.about.types.${r.type}`)}</p>
                                    <p className="figure col-start-3 row-start-1 text-right text-[1.35rem] leading-none md:col-start-5">{r.year}</p>
                                </Reveal>
                            ))}
                        </ul>
                        <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="about_cta" />
        </>
    );
}

import { m } from 'framer-motion';
import { Award, BadgeCheck, Link2 } from 'lucide-react';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { CornerTicks, SectionIntro, SheetLabel, code, pad } from '@/components/sections/sheet';
import { TeamCard } from '@/components/sections/team-card';
import { Timeline } from '@/components/sections/timeline';
import { Picture } from '@/components/ui/picture';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import type { ClientItem, PageData, TeamMember } from '@/types';

interface AboutContent {
    story: { eyebrow: string; title: string; body: string };
    vision: string;
    mission: string[];
    values: { title: string; text: string }[];
    milestones: { year: string; title: string; text: string }[];
    team: { eyebrow: string; title: string; text: string };
    recognition: { eyebrow: string; title: string };
}

const typeIcon = { certification: BadgeCheck, award: Award, partner: Link2, client: Link2 };

/** Gelembung as untuk bingkai gambar & kolom nilai. */
function Axis({ label, className }: { label: string; className?: string }) {
    return (
        <span aria-hidden="true" className={`grid h-7 w-7 shrink-0 place-items-center rounded-full border border-current font-mono text-[0.65rem] ${className ?? ''}`}>
            {label}
        </span>
    );
}

export default function About({ page, team, recognition }: { page: PageData<AboutContent>; team: TeamMember[]; recognition: ClientItem[] }) {
    const c = page.content;
    const t = useT();
    const firstYear = c.milestones.map((x) => parseInt(x.year, 10)).filter((y) => !Number.isNaN(y));

    return (
        <>
            <PageHero
                eyebrow={t('nav.about')}
                title={page.title}
                lead={page.subtitle}
                sheet="TK—00"
                art="plan"
                meta={[
                    { label: t('sheet.about.since'), value: firstYear.length ? Math.min(...firstYear) : '—' },
                    { label: t('sheet.about.milestones'), value: pad(c.milestones.length) },
                    { label: t('sheet.about.team'), value: pad(team.length) },
                    { label: t('sheet.about.recognition'), value: pad(recognition.length) },
                ]}
            />

            {/* Cerita: gambar di dalam as grid */}
            <section data-section="story" className="section section-first">
                <div className="container-site grid grid-cols-1 gap-x-10 gap-y-12 lg:grid-cols-12">
                    <div className="relative text-stone-500 lg:col-span-5">
                        <div aria-hidden="true" className="mb-3 flex items-center gap-3">
                            <Axis label="A" />
                            <span className="h-px flex-1 border-t border-dashed border-ink-950/25" />
                            <Axis label="B" />
                        </div>
                        <div className="flex gap-3">
                            <div aria-hidden="true" className="flex flex-col items-center gap-3">
                                <Axis label="1" />
                                <span className="w-px flex-1 border-l border-dashed border-ink-950/25" />
                                <Axis label="2" />
                            </div>
                            <figure className="min-w-0 flex-1">
                                <ImageReveal className="relative aspect-[4/5]">
                                    <Picture image={page.image} seed={7} className="h-full" alt={c.story.title} />
                                    <CornerTicks className="m-3 text-paper-50" size="h-4 w-4" />
                                </ImageReveal>
                                <figcaption className="flex gap-3 border-x border-b border-ink-950/15 px-4 py-2.5 font-mono text-[0.62rem] tracking-[0.14em] text-stone-600 uppercase">
                                    <span className="text-signal-600">{t('sheet.photo')} 01</span>
                                    <span className="min-w-0 truncate">{c.story.eyebrow}</span>
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                    <div className="lg:col-span-6 lg:col-start-7 lg:pt-10">
                        <SheetLabel index={1} label={c.story.eyebrow} code="TK—01" />
                        <SplitReveal text={c.story.title} className="display mt-8 text-display-md" />
                        <Reveal delay={0.15}>
                            <RichText html={c.story.body} className="mt-8 text-[var(--site-muted)]" />
                        </Reveal>
                    </div>
                </div>
            </section>

            {/* Visi & misi */}
            <section data-tone="dark" data-section="vision" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem] [mask-image:linear-gradient(to_bottom,#000,transparent_75%)]" />
                <div aria-hidden="true" className="pointer-events-none absolute -top-1/4 right-0 h-[60vh] w-[55vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.3),transparent)]" />
                <div className="container-site section relative z-[2]">
                    <SheetLabel index={2} label={t('about.vision')} code="TK—02" />
                    <SplitReveal text={c.vision} className="display mt-[clamp(2rem,4vw,3.75rem)] max-w-[24ch] text-display-lg" />
                    <div className="mt-[var(--spacing-section-sm)]">
                        <p className="border-b-[3px] border-paper-100 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">{t('sheet.about.mission')}</p>
                        <ol className="grid md:grid-cols-3">
                            {c.mission.map((mi, i) => (
                                <Reveal as="li" key={mi} delay={i * 0.08} className="group relative border-b border-paper-100/15 py-7 md:border-r md:border-b-0 md:px-7 md:first:pl-0 md:last:border-r-0">
                                    <span className="font-mono text-[0.68rem] tracking-[0.14em] text-signal-400">M-{pad(i + 1)}</span>
                                    <p className="mt-4 text-[1.0625rem] leading-relaxed text-paper-100/85">{mi}</p>
                                </Reveal>
                            ))}
                        </ol>
                    </div>
                </div>
            </section>

            {/* Nilai sebagai as struktur: setiap nilai satu kolom dengan gelembung as */}
            <section data-section="values" className="section">
                <div className="container-site">
                    <SheetLabel index={3} label={t('sheet.about.values')} code="TK—03" />
                    <Stagger className="mt-12 grid sm:grid-cols-2 lg:grid-cols-4">
                        {c.values.map((v, i) => (
                            <m.div key={v.title} variants={staggerItem} className="group relative pb-2">
                                <div aria-hidden="true" className="flex items-center text-ink-950">
                                    <span className="grid h-10 w-10 shrink-0 place-items-center rounded-full border-2 border-current font-mono text-[0.75rem] font-medium transition-colors duration-500 group-hover:border-signal-500 group-hover:bg-signal-500">
                                        {'ABCDEFGH'[i] ?? i + 1}
                                    </span>
                                    <span className="h-px flex-1 border-t border-dashed border-ink-950/25" />
                                </div>
                                <div className="ml-5 border-l border-dashed border-ink-950/25 pt-6 pr-6 pb-4 pl-6">
                                    <span aria-hidden="true" className="flex h-14 items-end gap-1.5">
                                        {Array.from({ length: i + 1 }, (_, k) => (
                                            <span key={k} className={k === i ? 'block w-2.5 bg-signal-500' : 'block w-2.5 bg-steel-700'} style={{ height: `${40 + k * 18}%` }} />
                                        ))}
                                    </span>
                                    <h3 className="display mt-6 text-heading-lg uppercase [font-stretch:70%]">{v.title}</h3>
                                    <p className="mt-3 text-[0.9375rem] leading-relaxed text-[var(--site-muted)]">{v.text}</p>
                                </div>
                            </m.div>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Perjalanan sebagai jadwal konstruksi */}
            <section data-section="milestones" className="section border-t hairline bg-paper-200/60">
                <div className="container-site">
                    <SectionIntro index={4} label={t('sheet.about.schedule')} sheet="TK—04" title={t('about.milestones')} />
                    <div className="mt-12">
                        <Timeline items={c.milestones} />
                    </div>
                </div>
            </section>

            {/* Register personel */}
            <section data-section="team" className="section">
                <div className="container-site">
                    <SectionIntro index={5} label={c.team.eyebrow} sheet="TK—05" title={c.team.title} text={c.team.text} />
                    <div className="mt-12 flex items-end justify-between gap-4 border-b-[3px] border-ink-950 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">
                        <p>{t('sheet.about.personnel')}</p>
                        <p aria-hidden="true" className="text-stone-600">
                            {pad(team.length)} {t('sheet.about.people')}
                        </p>
                    </div>
                    <div className={`mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 ${team.length % 4 !== 0 && team.length % 3 === 0 ? 'lg:grid-cols-3' : 'lg:grid-cols-4'}`}>
                        {team.map((member, i) => (
                            <Reveal key={member.id} delay={(i % 4) * 0.08} className="h-full">
                                <TeamCard member={member} index={i} />
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            {recognition.length > 0 && (
                <section data-section="recognition" className="section border-t hairline">
                    <div className="container-site">
                        <SectionIntro index={6} label={c.recognition.eyebrow} sheet="TK—06" title={c.recognition.title} />
                        <div className="mt-12">
                            <div aria-hidden="true" className="hidden grid-cols-12 gap-x-6 border-b-[3px] border-ink-950 pb-3 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase md:grid">
                                <span className="col-span-1">No.</span>
                                <span className="col-span-2">{t('sheet.about.type')}</span>
                                <span className="col-span-4">{t('sheet.about.name')}</span>
                                <span className="col-span-4">{t('sheet.about.note')}</span>
                                <span className="col-span-1 text-right">{t('common.year')}</span>
                            </div>
                            <ul className="border-t-[3px] border-ink-950 md:border-t-0">
                                {recognition.map((r, i) => {
                                    const Icon = typeIcon[r.type] ?? BadgeCheck;

                                    return (
                                        <Reveal as="li" key={r.id} delay={i * 0.03} y={14} className="grid grid-cols-[auto_1fr_auto] items-start gap-x-5 gap-y-1.5 border-b border-ink-950/15 py-5 transition-colors hover:bg-paper-50/80 md:grid-cols-12 md:gap-x-6">
                                            <span className="num pt-0.5 text-[0.7rem] text-signal-600 md:col-span-1">{code('RK', i + 1)}</span>
                                            <span className="col-start-2 row-start-2 flex items-center gap-2 font-mono text-[0.62rem] tracking-[0.12em] text-stone-600 uppercase md:col-span-2 md:col-start-auto md:row-start-auto">
                                                <Icon className="h-4 w-4 text-steel-600" strokeWidth={1.5} aria-hidden="true" />
                                                {t(`sheet.about.types.${r.type}`)}
                                            </span>
                                            <p className="font-medium md:col-span-4">{r.name}</p>
                                            <p className="col-start-2 text-sm text-[var(--site-muted)] md:col-span-4 md:col-start-auto">{r.description}</p>
                                            <p className="num col-start-3 row-start-1 text-sm text-[var(--site-muted)] md:col-span-1 md:col-start-auto md:row-start-auto md:text-right">{r.year}</p>
                                        </Reveal>
                                    );
                                })}
                            </ul>
                        </div>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="about_cta" />
        </>
    );
}

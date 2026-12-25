import { m } from 'framer-motion';
import { Award, BadgeCheck, Link2 } from 'lucide-react';
import { NetworkMap } from '@/components/art/network-map';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ControlPanel, DarkPanel, SectionHead } from '@/components/sections/arus';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { TeamCard } from '@/components/sections/team-card';
import { Timeline } from '@/components/sections/timeline';
import { Picture } from '@/components/ui/picture';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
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

export default function About({ page, team, recognition }: { page: PageData<AboutContent>; team: TeamMember[]; recognition: ClientItem[] }) {
    const c = page.content;
    const t = useT();
    const first = c.milestones[0];
    const last = c.milestones[c.milestones.length - 1];

    return (
        <>
            <PageHero
                eyebrow={t('nav.about')}
                title={page.title}
                lead={page.subtitle}
                panel={
                    <ControlPanel
                        label={t('about.network')}
                        right={
                            <span className="flex items-center gap-3">
                                <span className="flex items-center gap-1.5">
                                    <span className="h-[2px] w-4 rounded-full bg-gradient-to-r from-violet-400 to-cargo-400" />
                                    {t('home.modes.road')}
                                </span>
                                <span className="flex items-center gap-1.5">
                                    <span className="w-4 border-t-2 border-dotted border-violet-300/70" />
                                    {t('home.modes.sea')}
                                </span>
                                <span className="hidden items-center gap-1.5 sm:flex">
                                    <span className="w-4 border-t border-dashed border-cargo-400/70" />
                                    {t('home.modes.air')}
                                </span>
                            </span>
                        }
                    >
                        <div className="relative overflow-hidden bg-[radial-gradient(ellipse_at_50%_60%,rgb(84_41_196/0.32),transparent_70%)] px-2 pt-6 pb-20 md:px-6 md:pt-10 md:pb-24">
                            <div aria-hidden="true" className="absolute inset-0 opacity-50 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.14)_1px,transparent_1.4px)] [background-size:1.25rem_1.25rem]" />
                            <div className="relative -mx-[30%] aspect-[1200/440] sm:mx-0">
                                <NetworkMap />
                            </div>
                            {first && last && first !== last && (
                                <div className="absolute inset-x-4 bottom-4 flex justify-center md:bottom-6">
                                    {/* Rute perjalanan: tahun pertama → tahun terakhir */}
                                    <p className="flex items-center gap-3 rounded-full bg-ink-950/70 py-2 pr-5 pl-2 text-paper-100 ring-1 ring-paper-100/15 backdrop-blur-xl">
                                        <span className="num rounded-full bg-paper-100/10 px-3 py-1.5 text-sm">{first.year}</span>
                                        <span aria-hidden="true" className="h-[3px] w-16 rounded-full bg-gradient-to-r from-violet-400 to-cargo-400 sm:w-28" />
                                        <span className="num rounded-full bg-cargo-400 px-3 py-1.5 text-sm text-ink-950">{last.year}</span>
                                        <span className="hidden text-sm text-paper-100/75 sm:inline">{t('about.milestones')}</span>
                                    </p>
                                </div>
                            )}
                        </div>
                    </ControlPanel>
                }
            />

            <section data-section="story" className="py-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-10 lg:grid-cols-12 lg:gap-12">
                    <div className="lg:col-span-5">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                            <p className="eyebrow eyebrow-dot mb-6">{c.story.eyebrow}</p>
                            <SplitReveal text={c.story.title} className="display text-display-lg text-balance" />
                            {page.image && (
                                <ImageReveal className="mt-10 aspect-[4/3] rounded-[var(--radius-2xl)] shadow-e2">
                                    <Picture image={page.image} seed={7} className="h-full" alt={c.story.title} />
                                </ImageReveal>
                            )}
                        </div>
                    </div>
                    <Reveal delay={0.15} className="lg:col-span-6 lg:col-start-7">
                        <RichText html={c.story.body} className="text-[1.0625rem] text-[var(--site-muted)] [&>p:first-child]:font-display [&>p:first-child]:text-heading-md [&>p:first-child]:leading-snug [&>p:first-child]:font-semibold [&>p:first-child]:tracking-tight [&>p:first-child]:text-[var(--site-fg)]" />
                    </Reveal>
                </div>
            </section>

            <DarkPanel section="vision">
                <div className="mx-auto max-w-[60rem] text-center">
                    <p className="eyebrow eyebrow-dot mb-8 justify-center">{t('about.vision')}</p>
                    <SplitReveal text={c.vision} className="display text-display-lg text-balance" />
                </div>
                {c.mission.length > 0 && (
                    <div className="relative mt-14 md:mt-20">
                        <Stagger as="ol" className="relative grid gap-4 md:grid-cols-3 md:gap-5">
                            {c.mission.map((mi, i) => (
                                <m.li key={mi} variants={staggerItem} className="relative rounded-[var(--radius-xl)] bg-paper-100/[0.05] p-6 ring-1 ring-paper-100/10 backdrop-blur-md md:p-7">
                                    <span aria-hidden="true" className={cn('relative z-[1] grid h-10 w-10 place-items-center rounded-full font-mono text-[0.7rem] md:mx-auto', i === c.mission.length - 1 ? 'bg-cargo-400 text-ink-950' : 'bg-violet-600 text-paper-50')}>
                                        {String(i + 1).padStart(2, '0')}
                                    </span>
                                    <p className="mt-5 text-paper-100/85 md:text-center">{mi}</p>
                                </m.li>
                            ))}
                        </Stagger>
                    </div>
                )}
            </DarkPanel>

            <section data-section="values" className="py-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <Stagger className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                        {c.values.map((v, i) => {
                            const tone = i === 0 ? 'cargo' : i === c.values.length - 1 && c.values.length > 2 ? 'violet' : 'paper';

                            return (
                                <m.div
                                    key={v.title}
                                    variants={staggerItem}
                                    data-tone={tone === 'violet' ? 'dark' : undefined}
                                    className={cn(
                                        'flex min-h-[20rem] flex-col rounded-[var(--radius-2xl)] p-7 md:p-8',
                                        tone === 'cargo' && 'bg-cargo-400 text-ink-950',
                                        tone === 'violet' && 'bg-violet-700 text-paper-50',
                                        tone === 'paper' && 'bg-paper-50 shadow-e2 ring-1 ring-ink-950/[0.06]',
                                    )}
                                >
                                    <span aria-hidden="true" className="flex h-16 items-end gap-1.5">
                                        {Array.from({ length: i + 1 }, (_, k) => (
                                            <span key={k} className={cn('block w-3 rounded-full', k === i ? (tone === 'cargo' ? 'bg-ink-950' : 'bg-cargo-400') : tone === 'cargo' ? 'bg-ink-950/30' : tone === 'violet' ? 'bg-paper-100/35' : 'bg-violet-600')} style={{ height: `${40 + k * 18}%` }} />
                                        ))}
                                    </span>
                                    <h3 className="mt-auto pt-10 font-display text-heading-lg font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                        {v.title}
                                    </h3>
                                    <p className={cn('mt-3', tone === 'cargo' ? 'text-ink-950/75' : tone === 'violet' ? 'text-paper-100/80' : 'text-stone-600')}>{v.text}</p>
                                </m.div>
                            );
                        })}
                    </Stagger>
                </div>
            </section>

            <section data-section="milestones" className="py-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <SectionHead eyebrow={c.story.eyebrow} title={t('about.milestones')} center />
                    <Timeline items={c.milestones} />
                </div>
            </section>

            <DarkPanel section="team">
                <SectionHead eyebrow={c.team.eyebrow} title={c.team.title} text={c.team.text} />
                <div className={cn('grid grid-cols-1 gap-4 sm:grid-cols-2 lg:gap-5', team.length % 4 !== 0 && team.length % 3 === 0 ? 'lg:grid-cols-3' : 'lg:grid-cols-4')}>
                    {team.map((member, i) => (
                        <Reveal key={member.id} delay={(i % 4) * 0.08}>
                            <TeamCard member={member} />
                        </Reveal>
                    ))}
                </div>
            </DarkPanel>

            {recognition.length > 0 && (
                <section data-section="recognition" className="py-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <SectionHead eyebrow={c.recognition.eyebrow} title={c.recognition.title} />
                        <Stagger as="ul" gap={0.05} className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {recognition.map((r) => {
                                const Icon = typeIcon[r.type] ?? BadgeCheck;

                                return (
                                    <m.li key={r.id} variants={staggerItem} className="group flex h-full gap-5 rounded-[var(--radius-2xl)] bg-paper-50 p-6 shadow-e1 ring-1 ring-ink-950/[0.06] transition-shadow duration-500 hover:shadow-e3">
                                        <span aria-hidden="true" className="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-violet-50 text-violet-700 transition-colors duration-500 group-hover:bg-cargo-400 group-hover:text-ink-950">
                                            <Icon className="h-5 w-5" strokeWidth={1.75} />
                                        </span>
                                        <div className="min-w-0 flex-1">
                                            <div className="flex items-start justify-between gap-3">
                                                <p className="font-medium">{r.name}</p>
                                                {r.year && <span className="num shrink-0 rounded-full bg-ink-950/[0.05] px-2.5 py-1 text-[0.65rem] text-stone-600">{r.year}</span>}
                                            </div>
                                            {r.description && <p className="mt-2 text-sm text-stone-600">{r.description}</p>}
                                        </div>
                                    </m.li>
                                );
                            })}
                        </Stagger>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="about_cta" />
        </>
    );
}

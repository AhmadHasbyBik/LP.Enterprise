import { m } from 'framer-motion';
import { Award, BadgeCheck, Link2 } from 'lucide-react';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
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

export default function About({ page, team, recognition }: { page: PageData<AboutContent>; team: TeamMember[]; recognition: ClientItem[] }) {
    const c = page.content;
    const t = useT();

    return (
        <>
            <PageHero eyebrow={t('nav.about')} title={page.title} lead={page.subtitle} art={2} />

            <section data-section="story" className="pb-[var(--spacing-section)]">
                <div className="container-site grid-12 gap-y-12">
                    <ImageReveal className="col-span-4 aspect-[4/5] rounded-[var(--radius-md)] md:col-span-5">
                        <Picture image={page.image} seed={7} className="h-full" alt={c.story.title} />
                    </ImageReveal>
                    <div className="col-span-4 md:col-span-6 md:col-start-7 md:pt-24">
                        <p className="eyebrow eyebrow-dot mb-6">{c.story.eyebrow}</p>
                        <SplitReveal text={c.story.title} className="display text-display-md" />
                        <Reveal delay={0.15}>
                            <RichText html={c.story.body} className="mt-8 text-[var(--site-muted)]" />
                        </Reveal>
                    </div>
                </div>
            </section>

            <section data-tone="dark" data-section="vision" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div className="container-site section relative z-[2]">
                    <p className="eyebrow eyebrow-dot mb-8">{t('about.vision')}</p>
                    <SplitReveal text={c.vision} className="display text-display-lg max-w-[22ch]" />
                    <ol className="mt-16 grid gap-8 md:grid-cols-3">
                        {c.mission.map((mi, i) => (
                            <Reveal as="li" key={mi} delay={i * 0.08} className="border-t border-paper-100/15 pt-6">
                                <span className="num text-sm text-vermilion-400">{String(i + 1).padStart(2, '0')}</span>
                                <p className="mt-4 text-paper-100/85">{mi}</p>
                            </Reveal>
                        ))}
                    </ol>
                </div>
            </section>

            <section data-section="values" className="section">
                <div className="container-site">
                    <Stagger className="grid gap-px overflow-hidden rounded-[var(--radius-md)] bg-ink-950/10 sm:grid-cols-2 lg:grid-cols-4">
                        {c.values.map((v, i) => (
                            <m.div key={v.title} variants={staggerItem} className="bg-paper-100 p-8">
                                <span aria-hidden="true" className="flex h-16 items-end gap-1.5">
                                    {Array.from({ length: i + 1 }, (_, k) => (
                                        <span key={k} className={k === i ? 'block w-2.5 bg-vermilion-500' : 'block w-2.5 bg-saka-700'} style={{ height: `${40 + k * 18}%` }} />
                                    ))}
                                </span>
                                <h3 className="display mt-8 text-heading-lg">{v.title}</h3>
                                <p className="mt-3 text-[var(--site-muted)]">{v.text}</p>
                            </m.div>
                        ))}
                    </Stagger>
                </div>
            </section>

            <section data-section="milestones" className="section border-t hairline">
                <div className="container-site">
                    <SplitReveal text={t('about.milestones')} className="display mb-20 text-display-lg md:text-center" />
                    <Timeline items={c.milestones} />
                </div>
            </section>

            <section data-section="team" className="section bg-paper-200">
                <div className="container-site">
                    <div className="mb-14 grid-12 gap-y-6">
                        <div className="col-span-4 md:col-span-7">
                            <p className="eyebrow eyebrow-dot mb-6">{c.team.eyebrow}</p>
                            <SplitReveal text={c.team.title} className="display text-display-lg" />
                        </div>
                        <p className="col-span-4 self-end text-[var(--site-muted)] md:col-start-9">{c.team.text}</p>
                    </div>
                    <div className="grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                        {team.map((member, i) => (
                            <Reveal key={member.id} delay={(i % 4) * 0.08}>
                                <TeamCard member={member} />
                            </Reveal>
                        ))}
                    </div>
                </div>
            </section>

            {recognition.length > 0 && (
                <section data-section="recognition" className="section">
                    <div className="container-site">
                        <p className="eyebrow eyebrow-dot mb-6">{c.recognition.eyebrow}</p>
                        <SplitReveal text={c.recognition.title} className="display mb-14 text-display-md max-w-[20ch]" />
                        <ul className="border-t hairline">
                            {recognition.map((r, i) => {
                                const Icon = typeIcon[r.type] ?? BadgeCheck;

                                return (
                                    <Reveal as="li" key={r.id} delay={i * 0.03} y={14} className="grid grid-cols-[auto_1fr] items-start gap-x-6 gap-y-1 border-b hairline py-6 md:grid-cols-12">
                                        <Icon className="mt-1 h-5 w-5 text-[var(--site-accent)] md:col-span-1" strokeWidth={1.5} aria-hidden="true" />
                                        <p className="font-medium md:col-span-5">{r.name}</p>
                                        <p className="col-start-2 text-sm text-[var(--site-muted)] md:col-span-5 md:col-start-auto">{r.description}</p>
                                        <p className="num col-start-2 text-sm text-[var(--site-muted)] md:col-span-1 md:col-start-auto md:text-right">{r.year}</p>
                                    </Reveal>
                                );
                            })}
                        </ul>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="about_cta" />
        </>
    );
}

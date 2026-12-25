import type { ReactNode } from 'react';
import { GenerativeArt } from '@/components/art/generative-art';
import { ImageReveal } from '@/components/motion/image-reveal';
import { Breadcrumbs } from '@/components/layout/breadcrumbs';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { cn } from '@/lib/utils';

interface PageHeroProps {
    eyebrow?: string;
    title: string;
    lead?: string | null;
    tone?: 'light' | 'dark' | 'ocean';
    children?: ReactNode;
    aside?: ReactNode;
    /** Seed komposisi generatif dekoratif di sisi kanan (desktop) bila tidak ada aside. */
    art?: number;
    className?: string;
}

/** Hero halaman dalam: breadcrumb, judul besar split-reveal, lead, slot tambahan. */
export function PageHero({ eyebrow, title, lead, tone = 'light', children, aside, art, className }: PageHeroProps) {
    const side =
        aside ??
        (art !== undefined ? (
            <ImageReveal immediate delay={0.5} className="hidden aspect-[3/4] max-h-[26rem] w-full rounded-[var(--radius-2xl)] shadow-e3 ring-1 ring-ink-950/[0.06] md:block">
                <GenerativeArt seed={art} className="h-full w-full" />
            </ImageReveal>
        ) : null);

    return (
        <section
            data-tone={tone === 'light' ? undefined : tone}
            className={cn('grain relative overflow-hidden pt-[calc(var(--header-h)+clamp(2.5rem,6vw,6rem))] pb-[var(--spacing-section-sm)]', tone === 'dark' && 'bg-ink-950 text-paper-100', tone === 'ocean' && 'bg-violet-700 text-paper-100', className)}
        >
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                {tone === 'light' ? (
                    <>
                        <div className="aurora absolute -top-1/3 right-[-10%] h-[70vh] w-[60vw] rounded-full bg-violet-300/30 blur-[110px]" />
                        <div className="aurora-slow absolute top-1/4 left-[-15%] h-[40vh] w-[40vw] rounded-full bg-cargo-200/30 blur-[110px]" />
                    </>
                ) : (
                    <div className="aurora absolute -top-1/3 right-[-10%] h-[70vh] w-[60vw] rounded-full bg-violet-500/30 blur-[110px]" />
                )}
                <div className="absolute inset-0 [background-image:radial-gradient(circle_at_1px_1px,var(--site-line)_1px,transparent_1.4px)] [background-size:1.75rem_1.75rem] [mask-image:linear-gradient(to_bottom,#000,transparent_85%)]" />
            </div>
            <div className="container-site relative z-[2]">
                <Breadcrumbs className="mb-10 md:mb-14" />
                <div className="grid-12 items-end gap-y-10">
                    <div className={cn('col-span-4', side ? 'md:col-span-8' : 'md:col-span-11')}>
                        {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                        <SplitReveal text={title} as="h1" trigger="intro" className="display text-display-xl max-w-[18ch]" />
                        {lead && (
                            <Reveal delay={0.35}>
                                <p className="mt-8 max-w-[52ch] text-body-lg text-[var(--site-muted)]">{lead}</p>
                            </Reveal>
                        )}
                        {children}
                    </div>
                    {side && <div className={cn('col-span-4', !aside && 'md:col-span-3 md:col-start-10')}>{side}</div>}
                </div>
            </div>
        </section>
    );
}

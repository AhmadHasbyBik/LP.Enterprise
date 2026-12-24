import { usePage } from '@inertiajs/react';
import { useLayoutEffect, useRef, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CaseCard } from '@/components/sections/cards';
import { ArrowLink } from '@/components/ui/button';
import { loadGsap } from '@/lib/gsap';
import { useT } from '@/lib/i18n';
import type { CaseCard as CaseCardType, SharedProps } from '@/types';

/**
 * Studi kasus dalam horizontal scroll yang digerakkan scroll vertikal (desktop, GSAP pin).
 * Di ponsel/reduced-motion menjadi carousel geser (scroll-snap).
 */
export function CasesHorizontal({ eyebrow, title, text, cases }: { eyebrow: string; title: string; text: string; cases: CaseCardType[] }) {
    const { nav } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const t = useT();
    const section = useRef<HTMLElement>(null);
    const track = useRef<HTMLDivElement>(null);
    const progress = useRef<HTMLSpanElement>(null);
    const [horizontal, setHorizontal] = useState(false);

    // useLayoutEffect: revert() GSAP (melepas pin-spacer) berjalan sebelum React menghapus DOM saat pindah halaman.
    useLayoutEffect(() => {
        if (reduced || !window.matchMedia('(min-width: 1024px)').matches) {
            return;
        }

        let ctx: { revert: () => void } | undefined;
        let cancelled = false;

        void loadGsap().then(({ gsap, ScrollTrigger }) => {
            if (cancelled || !section.current || !track.current) {
                return;
            }

            setHorizontal(true);
            ctx = gsap.context(() => {
                const distance = () => Math.max(0, track.current!.scrollWidth - window.innerWidth);
                gsap.to(track.current, {
                    x: () => -distance(),
                    ease: 'none',
                    scrollTrigger: {
                        trigger: section.current,
                        start: 'top top',
                        end: () => `+=${distance()}`,
                        pin: true,
                        scrub: 0.6,
                        invalidateOnRefresh: true,
                        onUpdate: (self) => {
                            if (progress.current) {
                                progress.current.style.transform = `scaleX(${self.progress})`;
                            }
                        },
                    },
                });
            }, section);
            ScrollTrigger.refresh();
        });

        return () => {
            cancelled = true;
            ctx?.revert();
        };
    }, [reduced, cases.length]);

    return (
        // Pembungkus milik React: pin-spacer GSAP disisipkan di dalamnya, bukan di <main>.
        <div>
            <section ref={section} data-section="cases" className="relative overflow-hidden bg-paper-200">
                <div className={horizontal ? 'flex min-h-[100svh] flex-col justify-center py-14' : 'section'}>
                    <div className="container-site mb-12 flex flex-col justify-between gap-8 md:flex-row md:items-end">
                        <div className="max-w-[40rem]">
                            <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                            <SplitReveal text={title} className="display text-display-lg" />
                            <p className="mt-6 max-w-[50ch] text-[var(--site-muted)]">{text}</p>
                        </div>
                        <div className="flex items-center gap-6">
                            <span className="hidden font-mono text-xs text-[var(--site-muted)] lg:inline">{horizontal ? t('home.drag') : t('common.swipe')} →</span>
                            <ArrowLink href={nav.routes['cases.index']}>{t('cases.all')}</ArrowLink>
                        </div>
                    </div>
                    <div
                        ref={track}
                        className={
                            horizontal
                                ? 'flex w-max gap-[clamp(1.5rem,3vw,3rem)] pr-[var(--spacing-gutter)] pl-[var(--spacing-gutter)] will-change-transform'
                                : 'scrollbar-none flex snap-x snap-mandatory gap-5 overflow-x-auto px-[var(--spacing-gutter)] pb-4'
                        }
                        data-lenis-prevent-horizontal
                    >
                        {cases.map((c, i) => (
                            <div key={c.id} className={horizontal ? 'w-[clamp(26rem,38vw,40rem)] shrink-0' : 'w-[82vw] max-w-[28rem] shrink-0 snap-start'}>
                                <CaseCard item={c} index={i} />
                            </div>
                        ))}
                    </div>
                    {horizontal && (
                        <div className="container-site mt-10">
                            <span aria-hidden="true" className="block h-px w-full bg-ink-950/12">
                                <span ref={progress} className="block h-px w-full origin-left scale-x-0 bg-ink-950" />
                            </span>
                        </div>
                    )}
                </div>
            </section>
        </div>
    );
}

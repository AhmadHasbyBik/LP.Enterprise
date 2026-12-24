import { useLayoutEffect, useRef, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { loadGsap } from '@/lib/gsap';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';

interface Step {
    title: string;
    text: string;
}

/**
 * Scroll storytelling: section dipin, tahap berganti mengikuti scroll (GSAP ScrollTrigger).
 * Reduced-motion / layar kecil → daftar biasa yang mudah dibaca.
 */
export function ProcessPinned({ eyebrow, title, steps }: { eyebrow: string; title: string; steps: Step[] }) {
    const { reduced } = useMotion();
    const t = useT();
    const section = useRef<HTMLElement>(null);
    const bar = useRef<HTMLSpanElement>(null);
    const [active, setActive] = useState(0);
    const [pinned, setPinned] = useState(false);

    // useLayoutEffect: revert() GSAP (melepas pin-spacer) berjalan sebelum React menghapus DOM saat pindah halaman.
    useLayoutEffect(() => {
        if (reduced || !section.current || !window.matchMedia('(min-width: 768px)').matches) {
            return;
        }

        let ctx: { revert: () => void } | undefined;
        let cancelled = false;

        void loadGsap().then(({ gsap, ScrollTrigger }) => {
            if (cancelled || !section.current) {
                return;
            }

            setPinned(true);
            ctx = gsap.context(() => {
                ScrollTrigger.create({
                    trigger: section.current,
                    start: 'top top',
                    end: () => `+=${window.innerHeight * (steps.length * 0.85)}`,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    onUpdate: (self) => {
                        const idx = Math.min(steps.length - 1, Math.floor(self.progress * steps.length));
                        setActive(idx);

                        if (bar.current) {
                            bar.current.style.transform = `scaleY(${self.progress})`;
                        }
                    },
                });
            }, section);
            ScrollTrigger.refresh();
        });

        return () => {
            cancelled = true;
            ctx?.revert();
        };
    }, [reduced, steps.length]);

    return (
        // Pembungkus milik React: pin-spacer GSAP disisipkan di dalamnya, bukan di <main>.
        <div>
            <section ref={section} data-tone="dark" data-section="process" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="ledger-columns pointer-events-none absolute inset-0 opacity-50" />
                <div className={cn('container-site relative z-[2]', pinned ? 'flex min-h-[100svh] flex-col justify-center py-16' : 'section')}>
                    <div className="grid-12 gap-y-12">
                        <div className="col-span-4 md:col-span-5">
                            <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                            <SplitReveal text={title} className="display text-display-lg" />
                            {pinned && (
                                <div className="mt-12 flex items-end gap-6">
                                    <span className="num text-[clamp(5rem,12vw,11rem)] leading-[0.8] text-vermilion-400">{String(active + 1).padStart(2, '0')}</span>
                                    <span className="num pb-3 text-sm text-paper-100/60">/ {String(steps.length).padStart(2, '0')}</span>
                                </div>
                            )}
                        </div>
                        <div className="relative col-span-4 md:col-span-6 md:col-start-7">
                            {pinned && (
                                <span aria-hidden="true" className="absolute top-0 bottom-0 -left-8 w-px bg-paper-100/15">
                                    <span ref={bar} className="block h-full w-full origin-top scale-y-0 bg-vermilion-400" />
                                </span>
                            )}
                            <ol className="space-y-2">
                                {steps.map((s, i) => {
                                    const on = !pinned || i === active;

                                    return (
                                        <li
                                            key={s.title}
                                            className={cn('border-b border-paper-100/12 py-7 transition-all duration-700 ease-[var(--ease-saka-out)]', pinned && !on && 'opacity-55')}
                                            aria-current={pinned && on ? 'step' : undefined}
                                        >
                                            <p className="eyebrow mb-3 !text-paper-100/60">
                                                {t('home.step')} {String(i + 1).padStart(2, '0')}
                                            </p>
                                            <h3 className={cn('display transition-[font-size] duration-700', pinned && on ? 'text-display-md' : 'text-heading-lg')}>{s.title}</h3>
                                            <div className={cn('grid transition-[grid-template-rows,opacity] duration-700 ease-[var(--ease-saka-out)]', on ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0')}>
                                                <p className="overflow-hidden pt-3 text-paper-100/75 max-w-[48ch]">{s.text}</p>
                                            </div>
                                        </li>
                                    );
                                })}
                            </ol>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    );
}

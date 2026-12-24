import { AnimatePresence, m } from 'framer-motion';
import { ArrowLeft, ArrowRight } from 'lucide-react';
import { useEffect, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { Testimonial } from '@/types';

/** Testimoni editorial: kutipan besar bergantian (auto-advance, berhenti saat hover/fokus). */
export function Testimonials({ eyebrow, title, items }: { eyebrow: string; title: string; items: Testimonial[] }) {
    const [index, setIndex] = useState(0);
    const [paused, setPaused] = useState(false);
    const { reduced } = useMotion();
    const t = useT();
    const item = items[index];

    useEffect(() => {
        if (paused || reduced || items.length < 2) {
            return;
        }

        const id = window.setInterval(() => setIndex((i) => (i + 1) % items.length), 7000);

        return () => window.clearInterval(id);
    }, [paused, reduced, items.length]);

    if (!item) {
        return null;
    }

    const go = (d: number) => setIndex((i) => (i + d + items.length) % items.length);

    return (
        <section data-section="testimonials" className="section" onPointerEnter={() => setPaused(true)} onPointerLeave={() => setPaused(false)} onFocus={() => setPaused(true)} onBlur={() => setPaused(false)}>
            <div className="container-site grid-12 gap-y-10">
                <div className="col-span-4 md:col-span-3">
                    <p className="eyebrow eyebrow-dot mb-4">{eyebrow}</p>
                    <h2 className="text-heading-lg">{title}</h2>
                    <div className="mt-8 flex items-center gap-3">
                        <button type="button" onClick={() => go(-1)} className="grid h-12 w-12 place-items-center rounded-full border hairline transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={t('common.prev')}>
                            <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                        </button>
                        <button type="button" onClick={() => go(1)} className="grid h-12 w-12 place-items-center rounded-full border hairline transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={t('common.next')}>
                            <ArrowRight className="h-4 w-4" aria-hidden="true" />
                        </button>
                        <span className="num ml-2 text-sm text-[var(--site-muted)]" aria-live="polite">
                            {String(index + 1).padStart(2, '0')} / {String(items.length).padStart(2, '0')}
                        </span>
                    </div>
                </div>
                <div className="relative col-span-4 min-h-[22rem] md:col-span-8 md:col-start-5">
                    <span aria-hidden="true" className="display absolute -top-10 -left-2 text-[10rem] leading-none text-vermilion-500/80">“</span>
                    <AnimatePresence mode="wait">
                        <m.figure key={item.id} initial={{ opacity: 0, y: 24 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0, y: -16 }} transition={{ duration: 0.7, ease: ease.out }} className="relative">
                            <blockquote className="display text-display-md text-balance" style={{ fontWeight: 330 }}>
                                {item.quote}
                            </blockquote>
                            <figcaption className="mt-10 flex items-center gap-4">
                                <span className="grid h-12 w-12 place-items-center rounded-full bg-saka-700 font-mono text-sm text-paper-100">
                                    {item.name.split(' ').slice(0, 2).map((p) => p[0]).join('')}
                                </span>
                                <span>
                                    <span className="block font-medium">{item.name}</span>
                                    <span className="block text-sm text-[var(--site-muted)]">
                                        {item.role}
                                        {item.company ? `, ${item.company}` : ''}
                                    </span>
                                </span>
                            </figcaption>
                        </m.figure>
                    </AnimatePresence>
                </div>
            </div>
        </section>
    );
}

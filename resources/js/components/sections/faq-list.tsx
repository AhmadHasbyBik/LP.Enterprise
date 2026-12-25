import { AnimatePresence, m } from 'framer-motion';
import { Plus } from 'lucide-react';
import { useId, useState } from 'react';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Faq } from '@/types';

/** Akordeon FAQ yang aksesibel (button + region). */
export function FaqList({ faqs, className }: { faqs: Faq[]; className?: string }) {
    const [open, setOpen] = useState<number | null>(0);
    const uid = useId();

    return (
        <ul className={cn('space-y-3', className)}>
            {faqs.map((f, i) => {
                const isOpen = open === i;
                const id = `${uid}-${i}`;

                return (
                    <li key={f.id} className={cn('rounded-[var(--radius-xl)] ring-1 transition-[background-color,box-shadow] duration-500', isOpen ? 'bg-paper-50 text-ink-950 shadow-e2 ring-ink-950/[0.06] [--site-muted:var(--color-stone-600)] [--site-accent:var(--color-violet-600)]' : 'bg-[var(--site-fg)]/[0.03] ring-[var(--site-line)] hover:bg-[var(--site-fg)]/[0.06]')}>
                        <h3>
                            <button
                                type="button"
                                id={`${id}-q`}
                                aria-expanded={isOpen}
                                aria-controls={`${id}-a`}
                                onClick={() => setOpen(isOpen ? null : i)}
                                className="group flex w-full items-start gap-4 rounded-[inherit] px-5 py-5 text-left text-[1.0625rem] font-medium md:gap-5 md:px-7 md:py-6 md:text-heading-md"
                            >
                                <span aria-hidden="true" className="num mt-1.5 shrink-0 text-[0.68rem] text-[var(--site-accent)] md:mt-2">
                                    {String(i + 1).padStart(2, '0')}
                                </span>
                                <span className="flex-1 transition-colors group-hover:text-[var(--site-accent)]">{f.question}</span>
                                <span className={cn('grid h-9 w-9 shrink-0 place-items-center rounded-full transition-[transform,background-color,color] duration-500 ease-[var(--ease-brand-out)]', isOpen ? 'rotate-45 bg-cargo-400 text-ink-950' : 'bg-[var(--site-fg)]/[0.06]')}>
                                    <Plus className="h-4 w-4" aria-hidden="true" />
                                </span>
                            </button>
                        </h3>
                        <AnimatePresence initial={false}>
                            {isOpen && (
                                <m.div
                                    id={`${id}-a`}
                                    role="region"
                                    aria-labelledby={`${id}-q`}
                                    initial={{ height: 0, opacity: 0 }}
                                    animate={{ height: 'auto', opacity: 1 }}
                                    exit={{ height: 0, opacity: 0 }}
                                    transition={{ duration: 0.5, ease: ease.out }}
                                    className="overflow-hidden"
                                >
                                    <p className="max-w-[62ch] pr-6 pb-7 pl-14 leading-relaxed text-[var(--site-muted)] md:pl-[4.25rem]">{f.answer}</p>
                                </m.div>
                            )}
                        </AnimatePresence>
                    </li>
                );
            })}
        </ul>
    );
}

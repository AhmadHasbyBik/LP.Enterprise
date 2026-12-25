import { AnimatePresence, m } from 'framer-motion';
import { Plus } from 'lucide-react';
import { useId, useState } from 'react';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Faq } from '@/types';

/** Akordeon FAQ yang aksesibel (button + region), bergaya daftar klarifikasi teknis bernomor. */
export function FaqList({ faqs, className }: { faqs: Faq[]; className?: string }) {
    const [open, setOpen] = useState<number | null>(0);
    const uid = useId();

    return (
        <ul className={cn('border-t-[3px] border-[var(--site-fg)]', className)}>
            {faqs.map((f, i) => {
                const isOpen = open === i;
                const id = `${uid}-${i}`;

                return (
                    <li key={f.id} className={cn('relative border-b border-[var(--site-line)] transition-colors duration-500', isOpen && 'bg-paper-50/80')}>
                        <span aria-hidden="true" className={cn('absolute top-0 left-0 h-[3px] bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)]', isOpen ? 'w-16' : 'w-0')} />
                        <h3>
                            <button
                                type="button"
                                id={`${id}-q`}
                                aria-expanded={isOpen}
                                aria-controls={`${id}-a`}
                                onClick={() => setOpen(isOpen ? null : i)}
                                className="group grid w-full grid-cols-[auto_1fr_auto] items-start gap-x-4 py-6 text-left md:gap-x-6 md:px-4"
                            >
                                <span aria-hidden="true" className="num pt-1.5 text-[0.7rem] text-[var(--site-accent)]">
                                    Q-{String(i + 1).padStart(2, '0')}
                                </span>
                                <span className="font-display text-heading-md leading-snug font-semibold tracking-tight [font-stretch:82%] transition-colors group-hover:text-[var(--site-accent)]">{f.question}</span>
                                <span className={cn('mt-0.5 grid h-8 w-8 shrink-0 place-items-center border border-[var(--site-line)] transition-colors duration-500', isOpen && 'border-transparent bg-ink-950 text-paper-50')}>
                                    <Plus className={cn('h-4 w-4 transition-transform duration-500 ease-[var(--ease-brand-out)]', isOpen && 'rotate-45')} aria-hidden="true" />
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
                                    <p className="max-w-[62ch] pb-7 pl-[calc(2.25rem+1rem)] leading-relaxed text-[var(--site-muted)] md:pl-[calc(2.25rem+2.5rem)]">{f.answer}</p>
                                </m.div>
                            )}
                        </AnimatePresence>
                    </li>
                );
            })}
        </ul>
    );
}

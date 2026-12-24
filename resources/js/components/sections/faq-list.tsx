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
        <ul className={cn('border-t hairline', className)}>
            {faqs.map((f, i) => {
                const isOpen = open === i;
                const id = `${uid}-${i}`;

                return (
                    <li key={f.id} className="border-b hairline">
                        <h3>
                            <button
                                type="button"
                                id={`${id}-q`}
                                aria-expanded={isOpen}
                                aria-controls={`${id}-a`}
                                onClick={() => setOpen(isOpen ? null : i)}
                                className="group flex w-full items-start justify-between gap-6 py-6 text-left text-heading-md"
                            >
                                <span className="transition-colors group-hover:text-[var(--site-accent)]">{f.question}</span>
                                <span className={cn('mt-1 grid h-8 w-8 shrink-0 place-items-center rounded-full border hairline transition-transform duration-500 ease-[var(--ease-brand-out)]', isOpen && 'rotate-45 bg-[var(--site-fg)] text-[var(--site-bg)]')}>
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
                                    <p className="max-w-[62ch] pb-7 text-[var(--site-muted)] leading-relaxed">{f.answer}</p>
                                </m.div>
                            )}
                        </AnimatePresence>
                    </li>
                );
            })}
        </ul>
    );
}

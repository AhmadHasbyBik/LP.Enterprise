import { AnimatePresence, m } from 'framer-motion';
import { useId, useState } from 'react';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Faq } from '@/types';

/** Akordeon FAQ bergaya catatan laporan: nomor mono, pertanyaan serif, tanda plus tipis (button + region). */
export function FaqList({ faqs, className }: { faqs: Faq[]; className?: string }) {
    const [open, setOpen] = useState<number | null>(0);
    const uid = useId();

    return (
        <ul className={cn('border-t-[1.5px] border-current', className)}>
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
                                className="group grid w-full grid-cols-[2.75rem_1fr_auto] items-start gap-x-3 py-6 text-left md:grid-cols-[3.5rem_1fr_auto] md:py-7"
                            >
                                <span className="num pt-[0.55em] text-[0.75rem] text-[var(--site-accent-text)]">Q.{String(i + 1).padStart(2, '0')}</span>
                                <span className="serif-display text-[clamp(1.3rem,1.1rem+0.6vw,1.65rem)] leading-[1.2] tracking-[-0.02em] transition-transform duration-500 ease-[var(--ease-saka-out)] group-hover:translate-x-1">{f.question}</span>
                                <span aria-hidden="true" className={cn('relative mt-1.5 grid h-8 w-8 shrink-0 place-items-center rounded-full border hairline transition-colors duration-500', isOpen && 'border-transparent bg-[var(--site-fg)] text-[var(--site-bg)]')}>
                                    <span className="absolute h-px w-3 bg-current" />
                                    <span className={cn('absolute h-3 w-px bg-current transition-transform duration-500 ease-[var(--ease-saka-out)]', isOpen && 'scale-y-0')} />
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
                                    <p className="max-w-[62ch] pb-8 pl-[3.5rem] leading-relaxed text-[var(--site-muted)] md:pl-[4.25rem]">{f.answer}</p>
                                </m.div>
                            )}
                        </AnimatePresence>
                    </li>
                );
            })}
        </ul>
    );
}

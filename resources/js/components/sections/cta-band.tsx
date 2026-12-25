import { usePage } from '@inertiajs/react';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

interface CtaBandProps {
    eyebrow?: string;
    title: string;
    text?: string;
    button?: string;
    href?: string;
    location: string;
    whatsappLabel?: string;
}

/** Kartu CTA di akhir halaman: panel ungu membulat dengan tumpukan kontainer (satu kuning kargo) dan jalur rute. */
export function CtaBand({ eyebrow, title, text, button, href, location, whatsappLabel }: CtaBandProps) {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-section={location} className="py-[var(--spacing-section-sm)]">
            <div className="container-site">
                <div data-tone="ocean" className="grain relative overflow-hidden rounded-[var(--radius-2xl)] bg-violet-700 text-paper-50 md:rounded-[2.5rem]">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="aurora absolute -right-1/4 -bottom-1/2 h-[140%] w-[80%] rounded-full bg-violet-500/45 blur-[110px]" />
                        <svg viewBox="0 0 600 400" preserveAspectRatio="none" className="absolute inset-0 h-full w-full opacity-40" fill="none">
                            <path d="M-20 330 C 140 300, 200 120, 360 150 S 560 60, 640 40" stroke="#ffca1f" strokeWidth="1.5" strokeDasharray="6 8" vectorEffect="non-scaling-stroke" />
                            <path d="M-20 380 C 180 360, 260 240, 420 250 S 600 180, 640 170" stroke="#d0c1ff" strokeWidth="1" strokeDasharray="3 7" vectorEffect="non-scaling-stroke" />
                        </svg>
                    </div>
                    <div aria-hidden="true" className="absolute right-[5%] bottom-0 hidden w-[24%] items-end gap-2 md:flex">
                        {[3, 5, 2].map((n, i) => (
                            <div key={i} className="flex flex-1 flex-col-reverse gap-2">
                                {Array.from({ length: n }, (_, j) => (
                                    <span
                                        key={j}
                                        className={cn(
                                            'block h-12 rounded-[var(--radius-sm)] bg-[repeating-linear-gradient(90deg,transparent_0_10px,rgb(0_0_0/0.14)_10px_13px)] lg:h-14',
                                            i === 1 && j === n - 2 ? 'bg-cargo-400' : j % 2 ? 'bg-violet-600' : 'bg-violet-500/70',
                                        )}
                                    />
                                ))}
                            </div>
                        ))}
                    </div>
                    <div className="relative z-[2] px-7 py-14 md:px-14 md:py-20 lg:px-20 lg:py-24">
                        <div className="max-w-[40rem] md:max-w-[58%]">
                            {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                            <SplitReveal text={title} className="display text-display-lg" />
                            {text && (
                                <Reveal delay={0.2}>
                                    <p className="mt-6 max-w-[48ch] text-body-lg text-violet-100">{text}</p>
                                </Reveal>
                            )}
                            <Reveal delay={0.3} className="mt-10 flex flex-wrap items-center gap-3">
                                <ButtonLink href={href ?? nav.routes.contact} variant="accent" size="lg" cta={location}>
                                    {button ?? t('nav.cta')}
                                </ButtonLink>
                                {site.whatsapp && (
                                    <a
                                        href={site.whatsapp.url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        data-cta-location={location}
                                        className="group inline-flex h-14 items-center gap-3 rounded-full bg-paper-100/10 px-6 ring-1 ring-paper-100/20 transition-colors hover:bg-paper-50 hover:text-ink-950"
                                    >
                                        <WhatsAppIcon className="h-5 w-5" />
                                        <span>{whatsappLabel ?? t('contact.whatsapp')}</span>
                                    </a>
                                )}
                            </Reveal>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}

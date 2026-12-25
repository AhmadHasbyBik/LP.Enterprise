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

/** Kartu CTA konsultasi di akhir halaman: panel moss gelap membulat dengan tiga tiang (tiang tengah lime). */
export function CtaBand({ eyebrow, title, text, button, href, location, whatsappLabel }: CtaBandProps) {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-section={location} className="py-[var(--spacing-section-sm)]">
            <div className="container-site">
                <div data-tone="green" className="grain relative overflow-hidden rounded-[var(--radius-2xl)] bg-saka-950 text-paper-50 md:rounded-[2.5rem]">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="aurora absolute -right-1/4 -bottom-1/2 h-[140%] w-[80%] rounded-full bg-saka-500/35 blur-[110px]" />
                        <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(245_246_241/0.06)_1px,transparent_1px)] [background-size:100%_3.5rem]" />
                    </div>
                    {/* Tiga tiang (tanda Saka), tiang tengah lime */}
                    <div aria-hidden="true" className="absolute inset-y-0 right-[7%] hidden w-[22%] items-end gap-[12%] md:flex">
                        {[0.58, 0.84, 0.46].map((h, i) => (
                            <span key={i} className={cn('relative block flex-1 rounded-t-[3px]', i === 1 ? 'bg-lime-500/90' : 'bg-saka-800')} style={{ height: `${h * 100}%` }}>
                                <span className="absolute -top-2.5 -left-[14%] h-2.5 w-[128%] rounded-[2px] bg-inherit brightness-125" />
                            </span>
                        ))}
                    </div>
                    <div className="relative z-[2] px-7 py-14 md:px-14 md:py-20 lg:px-20 lg:py-24">
                        <div className="max-w-[40rem] md:max-w-[58%]">
                            {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                            <SplitReveal text={title} className="display text-display-lg" />
                            {text && (
                                <Reveal delay={0.2}>
                                    <p className="mt-6 max-w-[48ch] text-body-lg text-saka-100">{text}</p>
                                </Reveal>
                            )}
                            <Reveal delay={0.3} className="mt-10 flex flex-wrap items-center gap-3">
                                <ButtonLink
                                    href={href ?? nav.routes.contact}
                                    variant="accent"
                                    size="lg"
                                    cta={location}
                                    className="h-auto min-h-14 max-w-full shrink justify-between px-5 py-3 text-left text-base whitespace-normal sm:h-14 sm:justify-center sm:px-7 sm:py-0 sm:text-[1.0625rem] sm:whitespace-nowrap"
                                >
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

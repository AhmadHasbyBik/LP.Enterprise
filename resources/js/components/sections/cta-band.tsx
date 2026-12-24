import { cn } from '@/lib/utils';
import { usePage } from '@inertiajs/react';
import { SplitReveal } from '@/components/motion/split-reveal';
import { Reveal } from '@/components/motion/reveal';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { useT } from '@/lib/i18n';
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

/** Pita CTA di akhir halaman (latar biru samudra, tumpukan kontainer dengan satu kontainer kuning). */
export function CtaBand({ eyebrow, title, text, button, href, location, whatsappLabel }: CtaBandProps) {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-tone="ocean" data-section={location} className="grain relative overflow-hidden bg-ocean-700 text-paper-100">
            <div aria-hidden="true" className="absolute inset-y-0 right-[6%] hidden w-[26%] items-end gap-2 pb-0 md:flex">
                {[4, 6, 3].map((n, i) => (
                    <div key={i} className="flex flex-1 flex-col-reverse gap-2">
                        {Array.from({ length: n }, (_, j) => (
                            <span
                                key={j}
                                className={cn(
                                    'block h-14 rounded-[var(--radius-sm)] bg-[repeating-linear-gradient(90deg,transparent_0_10px,rgb(0_0_0/0.14)_10px_13px)]',
                                    i === 1 && j === n - 2 ? 'bg-cargo-400' : j % 2 ? 'bg-ocean-600' : 'bg-ocean-500/70',
                                )}
                            />
                        ))}
                    </div>
                ))}
            </div>
            <div className="container-site section relative z-[2]">
                <div className="max-w-[44rem]">
                    {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                    <SplitReveal text={title} className="display text-display-lg" />
                    {text && (
                        <Reveal delay={0.2}>
                            <p className="mt-6 max-w-[48ch] text-body-lg text-ocean-100">{text}</p>
                        </Reveal>
                    )}
                    <Reveal delay={0.3} className="mt-10 flex flex-wrap items-center gap-4">
                        <ButtonLink href={href ?? nav.routes.contact} variant="light" size="lg" cta={location}>
                            {button ?? t('nav.cta')}
                        </ButtonLink>
                        {site.whatsapp && (
                            <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location={location} className="group inline-flex h-14 items-center gap-3 rounded-full border border-paper-100/25 px-6 transition-colors hover:border-paper-100">
                                <WhatsAppIcon className="h-5 w-5" />
                                <span>{whatsappLabel ?? t('contact.whatsapp')}</span>
                            </a>
                        )}
                    </Reveal>
                </div>
            </div>
        </section>
    );
}

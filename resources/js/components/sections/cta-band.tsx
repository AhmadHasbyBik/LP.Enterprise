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

/** Pita CTA konsultasi di akhir halaman (latar hijau saka, angka besar & garis tiang). */
export function CtaBand({ eyebrow, title, text, button, href, location, whatsappLabel }: CtaBandProps) {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-tone="green" data-section={location} className="grain relative overflow-hidden bg-saka-800 text-paper-100">
            <div aria-hidden="true" className="absolute inset-y-0 right-[8%] hidden w-[22%] gap-[12%] md:flex">
                {[0.62, 0.86, 0.48].map((h, i) => (
                    <span key={i} className={i === 1 ? 'mt-auto block flex-1 bg-vermilion-500/90' : 'mt-auto block flex-1 bg-saka-700'} style={{ height: `${h * 100}%` }} />
                ))}
            </div>
            <div className="container-site section relative z-[2]">
                <div className="max-w-[44rem]">
                    {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                    <SplitReveal text={title} className="display text-display-lg" />
                    {text && (
                        <Reveal delay={0.2}>
                            <p className="mt-6 max-w-[48ch] text-body-lg text-saka-100">{text}</p>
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

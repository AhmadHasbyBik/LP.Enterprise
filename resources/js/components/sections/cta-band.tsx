import { usePage } from '@inertiajs/react';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { useDrawing } from '@/lib/drawing';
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
    /** Sudut tajam dan strip bahaya (dipakai beranda bergaya lembar gambar). */
    sharp?: boolean;
}

/** Kartu CTA di akhir halaman: panel biru baja dengan tiga kolom bangunan (tengah oranye keselamatan) dan garis ukur. */
export function CtaBand({ eyebrow, title, text, button, href, location, whatsappLabel, sharp = true }: CtaBandProps) {
    const { dim } = useDrawing();
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-section={location} className="py-[var(--spacing-section-sm)]">
            <div className="container-site">
                <div data-tone="steel" className={cn('grain relative overflow-hidden bg-steel-800 text-paper-50', sharp ? 'rounded-none' : 'rounded-[var(--radius-2xl)]')}>
                    {sharp && <span aria-hidden="true" className="hazard absolute inset-x-0 top-0 z-[3] h-2" />}
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="aurora absolute -right-1/4 -bottom-1/2 h-[140%] w-[80%] rounded-full bg-steel-500/45 blur-[110px]" />
                        <div className="absolute inset-0 opacity-70 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.07)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.07)_1px,transparent_1px)] [background-size:3rem_3rem] [mask-image:linear-gradient(to_left,#000,transparent_75%)]" />
                    </div>
                    {/* Tiga kolom setinggi lantai bangunan: kolom tengah oranye keselamatan, dengan garis lantai & garis ukur */}
                    {sharp ? (
                        <div aria-hidden="true" className="absolute inset-y-0 right-[6%] hidden w-[24%] md:block">
                            <div className="absolute inset-x-0 bottom-0 flex h-full items-end gap-[10%]">
                                {[0.58, 0.84, 0.44].map((h, i) => (
                                    <span
                                        key={i}
                                        className={cn('relative block flex-1 border-x border-t', i === 1 ? 'border-signal-400 bg-signal-500/90' : 'border-paper-100/25 bg-steel-700/60')}
                                        style={{
                                            height: `${h * 100}%`,
                                            backgroundImage: `repeating-linear-gradient(to top, transparent 0 calc(3.25rem - 1px), ${i === 1 ? 'rgb(10 12 16 / 0.22)' : 'rgb(243 244 246 / 0.14)'} calc(3.25rem - 1px) 3.25rem)`,
                                        }}
                                    />
                                ))}
                            </div>
                            <span className="absolute top-[16%] bottom-0 -left-6 w-px bg-paper-100/30">
                                <span className="absolute top-0 -left-1 h-px w-2.5 bg-paper-100/60" />
                                <span className="absolute bottom-0 -left-1 h-px w-2.5 bg-paper-100/60" />
                            </span>
                            <span className="absolute top-[16%] -left-14 origin-top-left -rotate-90 font-mono text-[0.6rem] tracking-[0.14em] whitespace-nowrap text-paper-100/50">{dim('+24.000')}</span>
                        </div>
                    ) : (
                        <div aria-hidden="true" className="absolute inset-y-0 right-[7%] hidden w-[22%] gap-[12%] md:flex">
                            {[0.62, 0.86, 0.48].map((h, i) => (
                                <span key={i} className={cn('mt-auto block flex-1 rounded-t-[var(--radius-md)]', i === 1 ? 'bg-signal-500/90' : 'bg-steel-700')} style={{ height: `${h * 100}%` }} />
                            ))}
                        </div>
                    )}
                    <div className="relative z-[2] px-7 py-14 md:px-14 md:py-20 lg:px-20 lg:py-24">
                        <div className="max-w-[40rem] md:max-w-[58%]">
                            {sharp && !eyebrow && (
                                <p aria-hidden="true" className="mb-6 flex items-center gap-3 font-mono text-[0.64rem] tracking-[0.16em] text-paper-100/60 uppercase">
                                    <span className="h-2 w-2 bg-signal-400" />
                                    {t('sheet.cta')}
                                </p>
                            )}
                            {eyebrow && <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>}
                            <SplitReveal text={title} className="display text-display-lg" />
                            {text && (
                                <Reveal delay={0.2}>
                                    <p className="mt-6 max-w-[48ch] text-body-lg text-steel-100">{text}</p>
                                </Reveal>
                            )}
                            <Reveal delay={0.3} className="mt-10 flex flex-wrap items-center gap-3">
                                <ButtonLink href={href ?? nav.routes.contact} variant="accent" size="lg" cta={location} className={sharp ? 'rounded-[2px]' : undefined}>
                                    {button ?? t('nav.cta')}
                                </ButtonLink>
                                {site.whatsapp && (
                                    <a
                                        href={site.whatsapp.url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        data-cta-location={location}
                                        className={cn('group inline-flex h-14 items-center gap-3 bg-paper-100/10 px-6 ring-1 ring-paper-100/20 transition-colors hover:bg-paper-50 hover:text-ink-950', sharp ? 'rounded-[2px]' : 'rounded-full')}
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

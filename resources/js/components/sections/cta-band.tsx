import { usePage } from '@inertiajs/react';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { lastWord } from '@/components/sections/editorial';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { useT, useTRaw } from '@/lib/i18n';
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

/**
 * Sampul belakang laporan: panel hitam tinta berbingkai foil lime, judul serif dengan kata terakhir miring,
 * dan memo perikatan awal (sesi, biaya, balasan) berbentuk tabel bertitik penuntun.
 */
export function CtaBand({ eyebrow, title, text, button, href, location, whatsappLabel }: CtaBandProps) {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();
    const memo = useTRaw<[string, string][]>('editorial.cta.memo') ?? [];

    return (
        <section data-section={location} className="py-[var(--spacing-section-sm)]">
            <div className="container-site">
                <div data-tone="dark" className="grain relative overflow-hidden rounded-[8px] bg-[linear-gradient(160deg,var(--color-ink-800)_0%,var(--color-ink-950)_55%,var(--color-saka-950)_100%)] text-paper-50 shadow-[0_60px_100px_-50px_rgb(10_11_8/0.6)]">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="absolute -right-[10%] -bottom-1/2 h-[120%] w-[60%] rounded-full bg-saka-500/30 blur-[120px]" />
                        <span className="absolute inset-3 rounded-[4px] border border-lime-300/25 md:inset-4" />
                        <span className="absolute inset-y-3 left-8 w-px bg-lime-300/15 md:inset-y-4 md:left-12" />
                    </div>

                    <div className="relative z-[2] grid gap-12 px-8 py-14 md:px-16 md:py-20 lg:grid-cols-12 lg:gap-x-10 lg:px-24 lg:py-24">
                        <div className="min-w-0 lg:col-span-7">
                            <p className="eyebrow mb-7 flex items-center gap-3 text-lime-300">
                                <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-400" />
                                {eyebrow ?? t('editorial.cta.label')}
                            </p>
                            <SplitReveal text={title} emphasis={[lastWord(title)]} emphasisMode="last" className="serif-display text-[clamp(2.3rem,1.3rem+3.4vw,4.9rem)] leading-[1] tracking-[-0.04em] [&_.em-accent]:font-[320]" />
                            {text && (
                                <Reveal delay={0.2}>
                                    <p className="mt-7 max-w-[48ch] text-body-lg text-paper-100/75">{text}</p>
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
                                        className="group inline-flex h-14 items-center gap-3 rounded-full px-6 ring-1 ring-paper-100/25 transition-colors hover:bg-paper-50 hover:text-ink-950"
                                    >
                                        <WhatsAppIcon className="h-5 w-5" />
                                        <span>{whatsappLabel ?? t('contact.whatsapp')}</span>
                                    </a>
                                )}
                            </Reveal>
                        </div>

                        {memo.length > 0 && (
                            <Reveal delay={0.25} className="self-end lg:col-span-4 lg:col-start-9">
                                <div className="flex items-baseline justify-between gap-4 pb-3">
                                    <p className="eyebrow text-paper-100">{t('editorial.cta.memo_title')}</p>
                                    <p className="eyebrow hidden sm:block">{site.name}</p>
                                </div>
                                <dl className="border-t-[1.5px] border-paper-100">
                                    {memo.map(([label, value]) => (
                                        <div key={label} className="flex items-baseline border-b border-paper-100/15 py-4">
                                            <dt className="shrink-0 text-[0.95rem] text-paper-100/75">{label}</dt>
                                            <dd className="flex flex-1 items-baseline">
                                                <span className="leader" aria-hidden="true" />
                                                <span className="figure text-[1.6rem] leading-none text-paper-50">{value}</span>
                                            </dd>
                                        </div>
                                    ))}
                                </dl>
                                <span aria-hidden="true" className="rule-double mt-px block text-paper-100/45" />
                            </Reveal>
                        )}
                    </div>
                </div>
            </div>
        </section>
    );
}

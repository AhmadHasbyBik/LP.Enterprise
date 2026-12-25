import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Check } from 'lucide-react';
import { useEffect } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ControlPanel, StatusChip } from '@/components/sections/arus';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { PageData, SharedProps } from '@/types';

/** Halaman terima kasih bergaya pelacakan kiriman — event konversi lead_submit hanya dikirim bila datang dari formulir. */
export default function Thanks({ page }: { page: PageData<{ thank_you_title: string; thank_you_text: string; thank_you_next: string[] }> }) {
    const { flash, nav, site } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const t = useT();
    const c = page.content;
    const stops = [t('contact.received'), ...(c.thank_you_next ?? [])];

    useEffect(() => {
        if (flash.leadSubmitted) {
            track('lead_submit', { form: 'contact' });
        }
    }, [flash.leadSubmitted]);

    return (
        <section data-tone="dark" className="grain relative flex min-h-[100svh] items-center overflow-hidden bg-ink-950 pt-[var(--header-h)] text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="aurora absolute -top-1/3 left-1/2 h-[80vh] w-[80vw] -translate-x-1/2 rounded-full bg-violet-600/35 blur-[140px]" />
                <div className="aurora-slow absolute -bottom-1/3 -left-[10%] h-[50vh] w-[40vw] rounded-full bg-violet-800/50 blur-[120px]" />
                <div className="absolute inset-0 opacity-60 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.08)_1px,transparent_1.4px)] [background-size:2rem_2rem] [mask-image:radial-gradient(ellipse_at_50%_30%,#000_15%,transparent_75%)]" />
            </div>
            <div className="container-site relative z-[2] py-16 md:py-24">
                <div className="mx-auto flex max-w-[52rem] flex-col items-center text-center">
                    <m.svg viewBox="0 0 64 64" className="mb-8 h-16 w-16 text-cargo-400" aria-hidden="true" initial={reduced ? false : 'hidden'} animate="show">
                        <m.circle cx="32" cy="32" r="30" fill="none" stroke="currentColor" strokeWidth="2" variants={{ hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 1, ease: ease.out } } }} />
                        <m.path d="M20 33l8 8 16-18" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" variants={{ hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 0.6, delay: 0.7, ease: ease.out } } }} />
                    </m.svg>
                    <StatusChip tone="emerald" className="mb-6">
                        <Check className="h-3 w-3" aria-hidden="true" />
                        {t('contact.received')}
                    </StatusChip>
                    <SplitReveal as="h1" text={c.thank_you_title || t('contact.thanks_title')} trigger="intro" className="display text-[clamp(2.4rem,1rem+4vw,5rem)] leading-[0.98] tracking-[-0.03em] text-balance" />
                    <p className="mt-6 max-w-[50ch] text-body-lg text-paper-100/70">{c.thank_you_text}</p>
                </div>

                {stops.length > 1 && (
                    <m.div initial={reduced ? false : { opacity: 0, y: 30 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, ease: ease.out, delay: 0.4 }} className="mx-auto mt-12 max-w-[60rem]">
                        <ControlPanel label={t('contact.tracking')} right={<StatusChip tone="cargo">{t('contact.in_progress')}</StatusChip>}>
                            <div className="px-5 py-7 md:px-8 md:py-9">
                                <p className="sr-only">{t('contact.thanks_next')}</p>
                                <div className="relative">
                                    {/* Rel progres (ponsel: vertikal, desktop: horizontal) */}
                                    <span aria-hidden="true" className="absolute top-4 bottom-4 left-[0.9375rem] w-[3px] rounded-full bg-paper-100/10 md:hidden">
                                        <m.span className="block w-full origin-top rounded-full bg-gradient-to-b from-violet-500 to-cargo-400" initial={reduced ? false : { height: 0 }} animate={{ height: `${(1 / (stops.length - 1)) * 100}%` }} transition={{ duration: 1.2, ease: ease.out, delay: 0.9 }} style={reduced ? { height: `${(1 / (stops.length - 1)) * 100}%` } : undefined} />
                                    </span>
                                    <span aria-hidden="true" className="absolute top-[0.9375rem] hidden h-[3px] rounded-full bg-paper-100/10 md:block" style={{ left: `${50 / stops.length}%`, right: `${50 / stops.length}%` }}>
                                        <m.span className="block h-full origin-left rounded-full bg-gradient-to-r from-violet-500 to-cargo-400" initial={reduced ? false : { scaleX: 0 }} animate={{ scaleX: 1 / (stops.length - 1) }} transition={{ duration: 1.2, ease: ease.out, delay: 0.9 }} />
                                    </span>
                                    <ol className="relative grid gap-6 md:[grid-template-columns:repeat(var(--n),minmax(0,1fr))] md:gap-4" style={{ ['--n' as string]: stops.length }}>
                                        {stops.map((s, i) => {
                                            const done = i === 0;
                                            const on = i === 1;

                                            return (
                                                <m.li
                                                    key={s + i}
                                                    initial={reduced ? false : { opacity: 0, y: 14 }}
                                                    animate={{ opacity: 1, y: 0 }}
                                                    transition={{ delay: 0.7 + i * 0.12, duration: 0.8, ease: ease.out }}
                                                    className="relative grid grid-cols-[2rem_1fr] items-start gap-4 text-left md:grid-cols-1 md:justify-items-center md:gap-4 md:text-center"
                                                >
                                                    <span
                                                        aria-hidden="true"
                                                        className={cn(
                                                            'relative z-[1] grid h-8 w-8 place-items-center rounded-full font-mono text-[0.62rem] ring-4 ring-[#140f25]',
                                                            done && 'bg-emerald-400 text-ink-950',
                                                            on && 'bg-cargo-400 text-ink-950 shadow-[0_0_0_7px_rgb(255_202_31/0.18)]',
                                                            !done && !on && 'bg-ink-800 text-paper-100/60 outline outline-[1.5px] outline-paper-100/20',
                                                        )}
                                                    >
                                                        {done ? <Check className="h-4 w-4" strokeWidth={3} /> : String(i).padStart(2, '0')}
                                                    </span>
                                                    <span className="pt-1 md:pt-0">
                                                        <span className={cn('block font-mono text-[0.58rem] tracking-[0.14em] uppercase', done ? 'text-emerald-300' : on ? 'text-cargo-300' : 'text-paper-100/40')}>
                                                            {done ? t('home.status.delivered') : on ? t('contact.in_progress') : t('contact.next_up')}
                                                        </span>
                                                        <span className={cn('mt-1.5 block text-[0.95rem]', done || on ? 'text-paper-50' : 'text-paper-100/70')}>{s}</span>
                                                    </span>
                                                </m.li>
                                            );
                                        })}
                                    </ol>
                                </div>
                            </div>
                        </ControlPanel>
                    </m.div>
                )}

                <div className="mt-10 flex flex-wrap justify-center gap-3">
                    <ButtonLink href={nav.routes.home} variant="light" size="lg">
                        {t('contact.thanks_home')}
                    </ButtonLink>
                    {site.whatsapp && (
                        <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="thanks" className="inline-flex h-14 items-center gap-2.5 rounded-full px-6 ring-1 ring-paper-100/25 transition-colors hover:bg-paper-100/10">
                            <WhatsAppIcon className="h-4 w-4" />
                            {t('contact.whatsapp')}
                        </a>
                    )}
                </div>
            </div>
        </section>
    );
}

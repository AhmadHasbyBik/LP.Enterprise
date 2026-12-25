import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useEffect } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { lastWord, roman, Rule } from '@/components/sections/editorial';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { PageData, SharedProps } from '@/types';

/** Halaman terima kasih — event konversi lead_submit hanya dikirim bila datang dari formulir. */
export default function Thanks({ page }: { page: PageData<{ thank_you_title: string; thank_you_text: string; thank_you_next: string[] }> }) {
    const { flash, nav, site } = usePage<SharedProps>().props;
    const t = useT();
    const c = page.content;

    useEffect(() => {
        if (flash.leadSubmitted) {
            track('lead_submit', { form: 'contact' });
        }
    }, [flash.leadSubmitted]);

    const { reduced } = useMotion();
    const title = c.thank_you_title || t('contact.thanks_title');

    return (
        <section data-section="thanks" className="relative flex min-h-[100svh] items-center overflow-hidden bg-paper-100 pt-[var(--header-h)] text-ink-950">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="ledger-columns absolute inset-0 opacity-45 [mask-image:linear-gradient(to_bottom,transparent,#000_20%,#000_70%,transparent)]" />
                <div className="absolute top-[10%] right-[-12%] h-[70vh] w-[50vw] rounded-full bg-lime-300/25 blur-[140px]" />
            </div>
            <div className="container-site relative z-[2] w-full py-[clamp(3rem,7vw,6rem)]">
                <Rule strong intro />
                <div className="flex items-center justify-between gap-6 py-3.5">
                    <p className="eyebrow flex items-center gap-3 text-ink-950">
                        <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-500" />
                        <span className="num text-[var(--site-accent-text)]">§ {roman(6)}</span>
                        {t('editorial.thanks.receipt')}
                    </p>
                    <p className="eyebrow hidden sm:block">{site.name}</p>
                </div>
                <Rule delay={0.15} intro />

                <div className="grid gap-x-12 gap-y-14 pt-[clamp(2.5rem,5vw,4.5rem)] lg:grid-cols-12">
                    <div className="lg:col-span-7">
                        <m.svg viewBox="0 0 64 64" className="mb-10 h-14 w-14 text-lime-700" aria-hidden="true" initial={reduced ? false : 'hidden'} animate="show">
                            <m.circle cx="32" cy="32" r="30" fill="none" stroke="currentColor" strokeWidth="1.5" variants={{ hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 1, ease: ease.out } } }} />
                            <m.path d="M20 33l8 8 16-18" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" variants={{ hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 0.6, delay: 0.7, ease: ease.out } } }} />
                        </m.svg>
                        <SplitReveal as="h1" text={title} emphasis={[lastWord(title)]} emphasisMode="last" trigger="intro" className="mark-lime serif-display text-[clamp(2.6rem,1.4rem+4vw,6rem)] leading-[0.98] tracking-[-0.045em]" />
                        <p className="mt-8 max-w-[50ch] text-body-lg text-stone-700">{c.thank_you_text}</p>
                        <div className="mt-10 flex flex-wrap gap-3">
                            <ButtonLink href={nav.routes.home} variant="primary" size="lg">
                                {t('contact.thanks_home')}
                            </ButtonLink>
                            {site.whatsapp && (
                                <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="thanks" className="inline-flex h-14 items-center gap-3 rounded-full border border-ink-950/25 px-6 transition-colors hover:border-ink-950 hover:bg-ink-950/5">
                                    <WhatsAppIcon className="h-5 w-5" />
                                    {t('contact.whatsapp')}
                                </a>
                            )}
                        </div>
                    </div>

                    {(c.thank_you_next ?? []).length > 0 && (
                        <div className="lg:col-span-4 lg:col-start-9">
                            <div data-tone="dark" className="grain relative overflow-hidden rounded-[6px] bg-[linear-gradient(165deg,var(--color-ink-800)_0%,var(--color-ink-950)_60%,var(--color-saka-950)_100%)] px-8 pt-8 pb-9 text-paper-100 shadow-[0_50px_90px_-40px_rgb(10_11_8/0.55)]">
                                <span aria-hidden="true" className="pointer-events-none absolute inset-3 rounded-[3px] border border-lime-300/25" />
                                <m.span
                                    aria-hidden="true"
                                    initial={reduced ? false : { scale: 1.4, opacity: 0, rotate: -24 }}
                                    animate={{ scale: 1, opacity: 1, rotate: -12 }}
                                    transition={{ duration: 0.7, delay: 1, ease: ease.out }}
                                    className="absolute top-6 right-6 grid h-20 w-20 place-items-center rounded-full border-[1.5px] border-lime-300/80 text-center font-mono text-[0.55rem] leading-tight tracking-[0.16em] text-lime-300 uppercase"
                                >
                                    {t('editorial.thanks.stamp')}
                                </m.span>
                                <p className="relative font-mono text-[0.62rem] tracking-[0.2em] text-lime-300 uppercase">{t('editorial.thanks.receipt')}</p>
                                <h2 className="serif-display relative mt-10 max-w-[12ch] text-[clamp(1.7rem,1.3rem+1vw,2.3rem)] leading-[1.05] tracking-[-0.03em]">{t('contact.thanks_next')}</h2>
                                <ol className="relative mt-8 border-t-[1.5px] border-paper-100/70">
                                    {(c.thank_you_next ?? []).map((step, i) => (
                                        <m.li key={step} initial={reduced ? false : { opacity: 0, y: 14 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.6 + i * 0.12, duration: 0.8, ease: ease.out }} className="grid grid-cols-[2.5rem_1fr] gap-x-3 border-b border-paper-100/15 py-4">
                                            <span aria-hidden="true" className="serif-italic text-[1.5rem] leading-none text-lime-300">
                                                {roman(i + 1)}
                                            </span>
                                            <span className="text-[0.95rem] text-paper-100/85">{step}</span>
                                        </m.li>
                                    ))}
                                </ol>
                                <span aria-hidden="true" className="rule-double relative mt-px block text-paper-100/40" />
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </section>
    );
}

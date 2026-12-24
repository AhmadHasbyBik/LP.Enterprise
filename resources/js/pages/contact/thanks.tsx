import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useEffect } from 'react';
import { SplitReveal } from '@/components/motion/split-reveal';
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

    return (
        <section data-tone="green" className="grain relative flex min-h-[100svh] items-center overflow-hidden bg-saka-800 pt-[var(--header-h)] text-paper-100">
            <div className="container-site relative z-[2] grid-12 gap-y-12 py-20">
                <div className="col-span-4 md:col-span-7">
                    <m.svg viewBox="0 0 64 64" className="mb-10 h-16 w-16 text-vermilion-400" aria-hidden="true" initial="hidden" animate="show">
                        <m.circle cx="32" cy="32" r="30" fill="none" stroke="currentColor" strokeWidth="2" variants={{ hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 1, ease: ease.out } } }} />
                        <m.path d="M20 33l8 8 16-18" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" variants={{ hidden: { pathLength: 0 }, show: { pathLength: 1, transition: { duration: 0.6, delay: 0.7, ease: ease.out } } }} />
                    </m.svg>
                    <SplitReveal as="h1" text={c.thank_you_title || t('contact.thanks_title')} trigger="intro" className="display text-display-lg" />
                    <p className="mt-6 max-w-[48ch] text-body-lg text-saka-100">{c.thank_you_text}</p>
                    <div className="mt-10 flex flex-wrap gap-3">
                        <ButtonLink href={nav.routes.home} variant="light">
                            {t('contact.thanks_home')}
                        </ButtonLink>
                        {site.whatsapp && (
                            <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="thanks" className="inline-flex h-11 items-center gap-2 rounded-full border border-paper-100/30 px-5 hover:border-paper-100">
                                <WhatsAppIcon className="h-4 w-4" />
                                {t('contact.whatsapp')}
                            </a>
                        )}
                    </div>
                </div>
                <div className="col-span-4 md:col-start-9">
                    <p className="eyebrow mb-6">{t('contact.thanks_next')}</p>
                    <ol className="space-y-6">
                        {(c.thank_you_next ?? []).map((s, i) => (
                            <m.li key={s} initial={{ opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ delay: 0.6 + i * 0.12, duration: 0.8, ease: ease.out }} className="flex gap-4 border-t border-paper-100/15 pt-4">
                                <span className="num text-vermilion-300">{String(i + 1).padStart(2, '0')}</span>
                                <span className="text-paper-100/85">{s}</span>
                            </m.li>
                        ))}
                    </ol>
                </div>
            </div>
        </section>
    );
}

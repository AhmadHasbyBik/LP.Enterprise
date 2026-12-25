import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useEffect, useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CornerTicks, pad } from '@/components/sections/sheet';
import { ButtonLink } from '@/components/ui/button';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useLocale, useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { PageData, SharedProps } from '@/types';

/** Halaman terima kasih bergaya tanda terima dokumen — event konversi lead_submit hanya dikirim bila datang dari formulir. */
export default function Thanks({ page }: { page: PageData<{ thank_you_title: string; thank_you_text: string; thank_you_next: string[] }> }) {
    const { edition, flash, nav, site } = usePage<SharedProps>().props;
    const t = useT();
    const locale = useLocale();
    const { reduced } = useMotion();
    const c = page.content;
    const [today, setToday] = useState('');

    useEffect(() => {
        if (flash.leadSubmitted) {
            track('lead_submit', { form: 'contact' });
        }
    }, [flash.leadSubmitted]);

    useEffect(() => {
        setToday(new Date().toLocaleDateString(locale === 'id' ? 'id-ID' : edition === 'intl' ? 'en-US' : 'en-GB', { day: '2-digit', month: 'short', year: 'numeric' }));
    }, [locale, edition]);

    return (
        <section data-tone="steel" className="grain relative flex min-h-[100svh] items-center overflow-hidden bg-steel-800 pt-[var(--header-h)] text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.045)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.045)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.07)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.07)_1px,transparent_1px)] [background-size:7.5rem_7.5rem]" />
                <div className="absolute -right-1/4 -bottom-1/3 h-[90vh] w-[70vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.45),transparent)]" />
            </div>
            <div className="container-site relative z-[2] grid grid-cols-1 gap-x-10 gap-y-14 py-[clamp(3rem,8vw,6rem)] lg:grid-cols-12 lg:items-center">
                <div className="lg:col-span-7">
                    {/* Stempel "diterima" */}
                    <m.div
                        aria-hidden="true"
                        initial={reduced ? false : { opacity: 0, scale: 1.6, rotate: -14 }}
                        animate={{ opacity: 1, scale: 1, rotate: -6 }}
                        transition={{ duration: 0.5, ease: ease.emphasis, delay: 0.3 }}
                        className="mb-10 inline-flex flex-col items-center border-[3px] border-signal-300 px-5 py-2.5 font-mono text-signal-300 uppercase"
                    >
                        <span className="text-[1.35rem] leading-none font-bold tracking-[0.2em]">{t('sheet.thanks.stamp')}</span>
                        <span className="mt-1.5 text-[0.6rem] tracking-[0.18em]">{today || '—'}</span>
                    </m.div>
                    <SplitReveal as="h1" text={c.thank_you_title || t('contact.thanks_title')} trigger="intro" className="display max-w-[20ch] text-display-lg" />
                    <p className="mt-6 max-w-[48ch] border-l-2 border-signal-300 pl-5 text-body-lg text-steel-100">{c.thank_you_text}</p>
                    <div className="mt-10 flex flex-wrap gap-3">
                        <ButtonLink href={nav.routes.home} variant="light" className="rounded-[2px]">
                            {t('contact.thanks_home')}
                        </ButtonLink>
                        {site.whatsapp && (
                            <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="thanks" className="inline-flex h-11 items-center gap-2 rounded-[2px] border border-paper-100/30 px-5 transition-colors hover:border-paper-100 hover:bg-paper-100/5">
                                <WhatsAppIcon className="h-4 w-4" />
                                {t('contact.whatsapp')}
                            </a>
                        )}
                    </div>
                </div>

                {/* Lembar transmital: langkah berikutnya */}
                <div className="lg:col-span-5">
                    <div className="relative border border-paper-100/20 bg-steel-900/40 backdrop-blur-sm">
                        <CornerTicks className="-m-px text-signal-300" />
                        <div className="flex items-center justify-between border-b border-paper-100/15 px-5 py-3 font-mono text-[0.6rem] tracking-[0.16em] text-paper-100/60 uppercase">
                            <span>{t('sheet.thanks.transmittal')}</span>
                            <span className="text-signal-300">TR—01</span>
                        </div>
                        <div className="p-5 md:p-7">
                            <h2 className="font-mono text-[0.68rem] tracking-[0.16em] text-paper-100 uppercase">{t('contact.thanks_next')}</h2>
                            <ol className="relative mt-6">
                                <span aria-hidden="true" className="absolute top-2 bottom-2 left-[6px] w-px bg-paper-100/20" />
                                {(c.thank_you_next ?? []).map((s, i) => (
                                    <m.li
                                        key={s}
                                        initial={reduced ? false : { opacity: 0, y: 16 }}
                                        animate={{ opacity: 1, y: 0 }}
                                        transition={{ delay: 0.6 + i * 0.12, duration: 0.8, ease: ease.out }}
                                        className="relative grid grid-cols-[auto_1fr] gap-x-5 pb-6 last:pb-0"
                                    >
                                        <span aria-hidden="true" className="relative mt-1.5 h-3.5 w-3.5 rotate-45 border-2 border-steel-800 bg-signal-400" />
                                        <span>
                                            <span className="block font-mono text-[0.6rem] tracking-[0.14em] text-signal-300 uppercase">
                                                {t('home.step')} {pad(i + 1)}
                                            </span>
                                            <span className="mt-1 block text-paper-100/88">{s}</span>
                                        </span>
                                    </m.li>
                                ))}
                            </ol>
                        </div>
                        <span aria-hidden="true" className="hazard block h-1.5 w-full" />
                    </div>
                </div>
            </div>
        </section>
    );
}

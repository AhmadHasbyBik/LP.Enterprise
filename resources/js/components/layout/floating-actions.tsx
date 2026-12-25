import { Link, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { useEffect, useState } from 'react';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { SharedProps } from '@/types';

/** Tombol WhatsApp melayang (desktop) + sticky CTA di ponsel. */
export function FloatingActions() {
    const { site, nav } = usePage<SharedProps>().props;
    const page = usePage();
    const t = useT();
    const [show, setShow] = useState(false);
    const onContact = page.url.startsWith(new URL(nav.routes.contact, window.location.origin).pathname);

    useEffect(() => {
        const onScroll = () => setShow(window.scrollY > window.innerHeight * 0.6);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        return () => window.removeEventListener('scroll', onScroll);
    }, [page.url]);

    const wa = site.appearance?.whatsapp_button !== false ? site.whatsapp : null;

    return (
        <AnimatePresence>
            {show && (
                <>
                    {wa && (
                        <m.a
                            key="wa"
                            href={wa.url}
                            target="_blank"
                            rel="noopener noreferrer"
                            data-cta-location="floating"
                            aria-label={t('a11y.whatsapp')}
                            className="group fixed right-6 bottom-6 z-40 hidden h-14 items-center gap-0 overflow-hidden rounded-full bg-violet-700 pr-4 pl-4 text-paper-100 shadow-e3 transition-colors hover:bg-violet-600 md:flex"
                            initial={{ opacity: 0, scale: 0.6 }}
                            animate={{ opacity: 1, scale: 1 }}
                            exit={{ opacity: 0, scale: 0.6 }}
                            transition={{ duration: 0.5, ease: ease.out }}
                        >
                            <WhatsAppIcon className="h-6 w-6 shrink-0" />
                            <span className="max-w-0 overflow-hidden text-sm font-medium whitespace-nowrap transition-[max-width,margin] duration-500 ease-[var(--ease-brand-out)] group-hover:ml-3 group-hover:max-w-40 group-focus-visible:ml-3 group-focus-visible:max-w-40">
                                WhatsApp
                            </span>
                        </m.a>
                    )}
                    {!onContact && (
                        <m.div
                            key="sticky"
                            className="fixed inset-x-0 bottom-0 z-40 border-t border-ink-950/10 bg-paper-50/95 px-3 pt-3 pb-[calc(env(safe-area-inset-bottom)+0.75rem)] backdrop-blur md:hidden"
                            initial={{ y: '100%' }}
                            animate={{ y: 0 }}
                            exit={{ y: '100%' }}
                            transition={{ duration: 0.5, ease: ease.out }}
                        >
                            <div className="flex gap-2">
                                <Link href={nav.routes.contact} className="flex h-12 flex-1 items-center justify-center rounded-full bg-ink-950 text-[0.9375rem] font-medium text-paper-100" data-cta="sticky_mobile" data-cta-location="sticky_mobile">
                                    {t('nav.cta')}
                                </Link>
                                {wa && (
                                    <a href={wa.url} target="_blank" rel="noopener noreferrer" className="grid h-12 w-12 place-items-center rounded-full bg-violet-700 text-paper-100" aria-label={t('a11y.whatsapp')} data-cta-location="sticky_mobile">
                                        <WhatsAppIcon className="h-5 w-5" />
                                    </a>
                                )}
                            </div>
                        </m.div>
                    )}
                </>
            )}
        </AnimatePresence>
    );
}

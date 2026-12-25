import { Link, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { useEffect, useState } from 'react';
import { getConsent, setConsent } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { SharedProps } from '@/types';

/** Banner persetujuan cookie — analitik baru dimuat setelah "Setujui". */
export function CookieConsent() {
    const { site, nav } = usePage<SharedProps>().props;
    const t = useT();
    const [visible, setVisible] = useState(false);

    useEffect(() => {
        if (!site.cookieBanner || getConsent() !== null) {
            return;
        }

        const timer = window.setTimeout(() => setVisible(true), 1600);

        return () => window.clearTimeout(timer);
    }, [site.cookieBanner]);

    const choose = (value: 'granted' | 'denied') => {
        setConsent(value);
        setVisible(false);
    };

    return (
        <AnimatePresence>
            {visible && (
                <m.div
                    role="region"
                    aria-label={t('cookie.title')}
                    className="fixed inset-x-3 bottom-[calc(env(safe-area-inset-bottom)+5.5rem)] z-[55] md:inset-x-auto md:bottom-6 md:left-6 md:max-w-sm"
                    initial={{ opacity: 0, y: 24 }}
                    animate={{ opacity: 1, y: 0 }}
                    exit={{ opacity: 0, y: 16 }}
                    transition={{ duration: 0.6, ease: ease.out }}
                >
                    <div className="rounded-[var(--radius-lg)] bg-paper-50 p-4 text-ink-950 shadow-e4 ring-1 ring-ink-950/8 md:p-5">
                        <p className="hidden font-medium md:block">{t('cookie.title')}</p>
                        <p className="text-[0.8125rem] leading-snug text-stone-600 md:mt-2 md:text-sm md:leading-relaxed">
                            {t('cookie.text')}{' '}
                            <Link href={nav.routes.privacy} className="underline underline-offset-2">
                                {t('cookie.policy')}
                            </Link>
                        </p>
                        <div className="mt-3 flex gap-2 md:mt-4">
                            <button type="button" onClick={() => choose('granted')} className="h-10 flex-1 rounded-full bg-ink-950 px-4 text-sm font-medium text-paper-100 transition-colors hover:bg-violet-700">
                                {t('cookie.accept')}
                            </button>
                            <button type="button" onClick={() => choose('denied')} className="h-10 flex-1 rounded-full border border-ink-950/20 px-4 text-sm font-medium transition-colors hover:border-ink-950">
                                {t('cookie.reject')}
                            </button>
                        </div>
                    </div>
                </m.div>
            )}
        </AnimatePresence>
    );
}

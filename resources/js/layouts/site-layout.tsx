import { usePage } from '@inertiajs/react';
import { useEffect } from 'react';
import type { ReactNode } from 'react';
import { CookieConsent } from '@/components/layout/cookie-consent';
import { Cursor } from '@/components/layout/cursor';
import { FloatingActions } from '@/components/layout/floating-actions';
import { Footer } from '@/components/layout/footer';
import { Header } from '@/components/layout/header';
import { PageTransition } from '@/components/layout/page-transition';
import { Preloader } from '@/components/layout/preloader';
import { Seo } from '@/components/layout/seo';
import { Deferred } from '@/components/motion/deferred';
import { useMotion } from '@/components/motion/motion-context';
import { configureAnalytics, installClickTracking } from '@/lib/analytics';
import { setCodeEdition } from '@/lib/drawing';
import { useT } from '@/lib/i18n';
import { installSpotlight } from '@/lib/spotlight';
import { startSmoothScroll } from '@/lib/smooth-scroll';
import type { SharedProps } from '@/types';

/** Layout persisten seluruh situs publik. */
export default function SiteLayout({ children }: { children: ReactNode }) {
    const { site, locale, edition } = usePage<SharedProps>().props;
    setCodeEdition(edition); // sebelum halaman dirender
    const { reduced } = useMotion();
    const t = useT();
    const appearance = site?.appearance ?? ({} as SharedProps['site']['appearance']);

    useEffect(() => installSpotlight(), []);

    useEffect(() => {
        document.documentElement.lang = locale;
    }, [locale]);

    useEffect(() => {
        configureAnalytics(site.analytics);

        return installClickTracking();
    }, [site.analytics]);

    useEffect(() => {
        if (appearance.smooth_scroll !== false && !reduced) {
            void startSmoothScroll();
        }
    }, [appearance.smooth_scroll, reduced]);

    return (
        <>
            <a href="#main" className="fixed top-3 left-3 z-[110] -translate-y-24 rounded-full bg-ink-950 px-5 py-3 text-sm font-medium text-paper-100 transition-transform focus:translate-y-0">
                {t('a11y.skip')}
            </a>
            <Seo />
            <Preloader enabled={appearance.preloader !== false} />
            <PageTransition />
            <Header />
            <main id="main" tabIndex={-1} className="outline-none">
                {children}
            </main>
            <Deferred placeholder="0">
                <Footer />
                <FloatingActions />
                <CookieConsent />
                <Cursor enabled={appearance.custom_cursor !== false} />
            </Deferred>
        </>
    );
}

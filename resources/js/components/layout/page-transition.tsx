import { router } from '@inertiajs/react';
import { m, useAnimationControls } from 'framer-motion';
import { useEffect, useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { trackPageView } from '@/lib/analytics';
import { ease } from '@/lib/motion';
import { scrollToTop } from '@/lib/smooth-scroll';

/**
 * Transisi antar halaman: tirai bermerek menutup (event `before` Inertia ditahan sampai tertutup),
 * halaman berganti di balik tirai, scroll kembali ke atas, lalu tirai terbuka.
 */
export function PageTransition() {
    const controls = useAnimationControls();
    const { reduced } = useMotion();
    const busy = useRef(false);
    const covered = useRef(false);

    useEffect(() => {
        const offBefore = router.on('before', (event) => {
            const visit = event.detail.visit;
            const target = new URL(visit.url.toString(), window.location.href);
            const samePage = target.pathname === window.location.pathname;

            if (reduced || busy.current || visit.method !== 'get' || visit.prefetch || visit.only.length > 0 || visit.preserveState === true || samePage) {
                return;
            }

            busy.current = true;
            event.preventDefault();

            void controls.start({ clipPath: 'inset(0% 0% 0% 0%)', transition: { duration: 0.5, ease: ease.emphasis } }).then(() => {
                covered.current = true;
                router.visit(visit.url, {
                    method: visit.method,
                    data: visit.data,
                    replace: visit.replace,
                    preserveScroll: visit.preserveScroll,
                    preserveState: visit.preserveState,
                    headers: visit.headers,
                    onFinish: () => {
                        busy.current = false;
                    },
                });
            });
        });

        const offNavigate = router.on('navigate', (event) => {
            if (covered.current) {
                covered.current = false;
                scrollToTop(true);
                void controls.start({ clipPath: 'inset(0% 0% 100% 0%)', transition: { duration: 0.75, ease: ease.emphasis, delay: 0.08 } }).then(() => controls.set({ clipPath: 'inset(100% 0% 0% 0%)' }));
            } else if (!event.detail.page.rememberedState || Object.keys(event.detail.page.rememberedState).length === 0) {
                // navigasi biasa tanpa tirai
            }

            trackPageView(window.location.href, document.title);
        });

        const offError = router.on('networkError', () => {
            busy.current = false;
            covered.current = false;
            void controls.start({ clipPath: 'inset(100% 0% 0% 0%)', transition: { duration: 0.3 } });
        });

        return () => {
            offBefore();
            offNavigate();
            offError();
        };
    }, [controls, reduced]);

    return (
        <m.div
            aria-hidden="true"
            className="pointer-events-none fixed inset-0 z-[90] flex items-center justify-center bg-violet-800"
            initial={{ clipPath: 'inset(100% 0% 0% 0%)' }}
            animate={controls}
        >
            <span className="display text-[clamp(3rem,8vw,6rem)] text-paper-100/90 tracking-[-0.04em]">arus</span>
            <span className="absolute inset-x-0 bottom-0 h-1 bg-cargo-500" />
        </m.div>
    );
}

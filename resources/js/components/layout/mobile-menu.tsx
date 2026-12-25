import { Link, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { useEffect, useRef } from 'react';
import { LanguageSwitcher } from '@/components/layout/language-switcher';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { lockScroll } from '@/lib/smooth-scroll';
import type { SharedProps } from '@/types';

/** Menu layar penuh untuk ponsel/tablet dengan focus trap & tombol Esc. */
export function MobileMenu({ open, onClose }: { open: boolean; onClose: () => void }) {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();
    const ref = useRef<HTMLDivElement>(null);

    useEffect(() => {
        lockScroll(open);

        if (!open) {
            return;
        }

        const first = ref.current?.querySelector<HTMLElement>('a, button');
        first?.focus();

        const onKey = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                onClose();
            }

            if (e.key === 'Tab' && ref.current) {
                const items = Array.from(ref.current.querySelectorAll<HTMLElement>('a, button'));
                const header = document.querySelector<HTMLElement>('[aria-controls="mobile-menu"]');
                const all = header ? [...items, header] : items;
                const idx = all.indexOf(document.activeElement as HTMLElement);

                if (e.shiftKey && idx <= 0) {
                    e.preventDefault();
                    all[all.length - 1]?.focus();
                } else if (!e.shiftKey && idx === all.length - 1) {
                    e.preventDefault();
                    all[0]?.focus();
                }
            }
        };
        document.addEventListener('keydown', onKey);

        return () => {
            document.removeEventListener('keydown', onKey);
            lockScroll(false);
        };
    }, [open, onClose]);

    const items = [{ key: 'home', label: t('nav.home'), href: nav.routes.home }, ...nav.primary, { key: 'contact', label: t('nav.contact'), href: nav.routes.contact }];

    return (
        <AnimatePresence>
            {open && (
                <m.div
                    id="mobile-menu"
                    ref={ref}
                    data-tone="dark"
                    role="dialog"
                    aria-modal="true"
                    aria-label={t('nav.menu')}
                    className="grain fixed inset-0 z-[60] flex flex-col overflow-y-auto bg-ink-950 pt-[calc(var(--header-h)+1.5rem)] pb-10 text-paper-100 lg:hidden"
                    initial={{ clipPath: 'inset(0 0 100% 0)' }}
                    animate={{ clipPath: 'inset(0 0 0% 0)' }}
                    exit={{ clipPath: 'inset(0 0 100% 0)' }}
                    transition={{ duration: 0.7, ease: ease.emphasis }}
                    data-lenis-prevent
                >
                    <nav className="container-site flex-1" aria-label={t('nav.menu')}>
                        <ul className="space-y-1">
                            {items.map((item, i) => (
                                <li key={item.key} className="overflow-hidden">
                                    <m.div initial={{ y: '100%' }} animate={{ y: 0 }} transition={{ duration: 0.8, ease: ease.out, delay: 0.25 + i * 0.05 }}>
                                        <Link href={item.href} onClick={onClose} className="display flex items-baseline gap-4 py-1 text-[clamp(2.25rem,9vw,3.5rem)] leading-[1.05]">
                                            <span className="num text-xs text-signal-400">{String(i + 1).padStart(2, '0')}</span>
                                            {item.label}
                                        </Link>
                                    </m.div>
                                </li>
                            ))}
                        </ul>
                    </nav>
                    <m.div className="container-site mt-10 space-y-6 text-sm" initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ delay: 0.6 }}>
                        <div className="grid grid-cols-2 gap-6 border-t border-paper-100/15 pt-6">
                            {site.phone && (
                                <a href={`tel:${site.phone.replace(/[^\d+]/g, '')}`} className="block" data-cta-location="mobile_menu">
                                    <span className="eyebrow block">{t('contact.call')}</span>
                                    {site.phone}
                                </a>
                            )}
                            {site.email && (
                                <a href={`mailto:${site.email}`} className="block break-all" data-cta-location="mobile_menu">
                                    <span className="eyebrow block">{t('contact.email_us')}</span>
                                    {site.email}
                                </a>
                            )}
                        </div>
                        <LanguageSwitcher className="text-sm" />
                    </m.div>
                </m.div>
            )}
        </AnimatePresence>
    );
}

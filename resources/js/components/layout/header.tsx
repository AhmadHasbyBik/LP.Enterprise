import { Link, usePage } from '@inertiajs/react';
import { AnimatePresence, m, useScroll, useSpring } from 'framer-motion';
import { ChevronDown } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { LanguageSwitcher } from '@/components/layout/language-switcher';
import { MobileMenu } from '@/components/layout/mobile-menu';
import { useMotion } from '@/components/motion/motion-context';
import { ButtonLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Logo } from '@/components/ui/logo';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

/**
 * Header bilah melayang bersudut tajam (bahasa lembar gambar: bingkai garis rambut + tanda siku di sudut):
 * selalu terlihat (tidak disembunyikan saat menggulir) dan selalu terang,
 * sehingga tetap terbaca di atas section gelap maupun terang tanpa berganti warna.
 * Satu-satunya perubahan saat menggulir adalah bayangan & opasitas latar (hanya properti komposit).
 */
export function Header() {
    const page = usePage<SharedProps>();
    const { nav } = page.props;
    const t = useT();
    const { reduced } = useMotion();
    const [scrolled, setScrolled] = useState(false);
    const [open, setOpen] = useState(false);
    const [servicesOpen, setServicesOpen] = useState(false);
    const closeTimer = useRef<number>(0);
    const { scrollYProgress } = useScroll();
    const progress = useSpring(scrollYProgress, { stiffness: 260, damping: 40, restDelta: 0.001 });

    useEffect(() => {
        const update = () => setScrolled(window.scrollY > 8);
        update();
        window.addEventListener('scroll', update, { passive: true });

        return () => window.removeEventListener('scroll', update);
    }, []);

    useEffect(() => {
        setOpen(false);
        setServicesOpen(false);
    }, [page.url]);

    const isActive = (href: string) => {
        const path = new URL(href, window.location.origin).pathname;

        return path !== '/' && path !== '/en' && page.url.startsWith(path);
    };

    const linkCls = (href: string) =>
        cn(
            'relative inline-flex h-10 items-center rounded-[2px] px-4 transition-colors duration-300',
            isActive(href) ? 'bg-ink-950/[0.06] text-ink-950 after:absolute after:inset-x-4 after:bottom-1.5 after:h-[2px] after:bg-signal-500' : 'text-ink-800 hover:bg-ink-950/[0.05] hover:text-ink-950',
        );

    return (
        <>
            <header className={cn('pointer-events-none fixed inset-x-0 top-0 pt-3 md:pt-4', open ? 'z-[70]' : 'z-50')}>
                <div className="container-site">
                    <div
                        className={cn(
                            'pointer-events-auto relative flex h-[3.75rem] items-center justify-between gap-4 rounded-[2px] pr-2 pl-5 text-ink-950 ring-1 backdrop-blur-xl backdrop-saturate-150 transition-[background-color,box-shadow] duration-500 md:pl-6',
                            scrolled || open ? 'bg-paper-50/[0.94] shadow-[0_18px_40px_-18px_rgb(11_13_23/0.35)] ring-ink-950/[0.08]' : 'bg-paper-50/[0.94] shadow-[0_10px_30px_-18px_rgb(11_13_23/0.45)] ring-ink-950/[0.06]',
                        )}
                    >
                        {/* Tanda siku di keempat sudut bilah, seperti bingkai lembar gambar */}
                        <span aria-hidden="true" className="pointer-events-none absolute -inset-[3px] hidden sm:block">
                            <span className="absolute top-0 left-0 h-2.5 w-2.5 border-t-2 border-l-2 border-signal-500" />
                            <span className="absolute top-0 right-0 h-2.5 w-2.5 border-t-2 border-r-2 border-steel-500" />
                            <span className="absolute bottom-0 left-0 h-2.5 w-2.5 border-b-2 border-l-2 border-steel-500" />
                            <span className="absolute right-0 bottom-0 h-2.5 w-2.5 border-r-2 border-b-2 border-signal-500" />
                        </span>
                        <Link href={nav.routes.home} className="relative z-10 shrink-0" aria-label={t('a11y.home')}>
                            <Logo className="[&_svg]:h-6 [&_svg]:w-6 [&>span:last-child]:text-[1.5rem]" />
                        </Link>

                        <nav aria-label={page.props.locale === 'id' ? 'Utama' : 'Main'} className="hidden lg:block">
                            <ul className="flex items-center gap-0.5 text-[0.9375rem]">
                                {nav.primary.map((item) =>
                                    item.key === 'services' ? (
                                        <li
                                            key={item.key}
                                            className="relative"
                                            onPointerEnter={() => {
                                                window.clearTimeout(closeTimer.current);
                                                setServicesOpen(true);
                                            }}
                                            onPointerLeave={() => {
                                                closeTimer.current = window.setTimeout(() => setServicesOpen(false), 160);
                                            }}
                                        >
                                            <div className="flex items-center">
                                                <Link href={item.href} className={cn(linkCls(item.href), 'pr-8')} aria-current={isActive(item.href) ? 'page' : undefined}>
                                                    {item.label}
                                                </Link>
                                                <button
                                                    type="button"
                                                    className="absolute right-2 grid h-7 w-7 place-items-center rounded-[2px]"
                                                    aria-expanded={servicesOpen}
                                                    aria-controls="services-menu"
                                                    aria-label={t('nav.all_services')}
                                                    onClick={() => setServicesOpen((v) => !v)}
                                                >
                                                    <ChevronDown className={cn('h-3.5 w-3.5 transition-transform duration-300', servicesOpen && 'rotate-180')} aria-hidden="true" />
                                                </button>
                                            </div>
                                            <AnimatePresence>
                                                {servicesOpen && (
                                                    <m.div
                                                        id="services-menu"
                                                        initial={{ opacity: 0, y: 8, scale: 0.98 }}
                                                        animate={{ opacity: 1, y: 0, scale: 1 }}
                                                        exit={{ opacity: 0, y: 6, scale: 0.98 }}
                                                        transition={{ duration: 0.3, ease: ease.out }}
                                                        className="absolute top-full left-1/2 w-[min(42rem,80vw)] origin-top -translate-x-1/2 pt-4"
                                                        onKeyDown={(e) => e.key === 'Escape' && setServicesOpen(false)}
                                                    >
                                                        <ul className="grid grid-cols-2 gap-1 rounded-[2px] border-t-2 border-signal-500 bg-paper-50 p-2.5 text-ink-950 shadow-e4 ring-1 ring-ink-950/[0.08]">
                                                            {nav.services.map((s) => (
                                                                <li key={s.href}>
                                                                    <Link href={s.href} className="group flex items-center gap-3 rounded-[2px] p-3 transition-colors hover:bg-paper-100 focus-visible:bg-paper-100">
                                                                        <span className="grid h-10 w-10 shrink-0 place-items-center rounded-[2px] bg-steel-50 text-steel-700 transition-colors duration-300 group-hover:bg-steel-600 group-hover:text-paper-50">
                                                                            <DynamicIcon name={s.icon} className="h-[1.125rem] w-[1.125rem]" />
                                                                        </span>
                                                                        <span className="text-sm leading-snug font-medium">{s.title}</span>
                                                                    </Link>
                                                                </li>
                                                            ))}
                                                        </ul>
                                                    </m.div>
                                                )}
                                            </AnimatePresence>
                                        </li>
                                    ) : (
                                        <li key={item.key}>
                                            <Link href={item.href} className={linkCls(item.href)} aria-current={isActive(item.href) ? 'page' : undefined}>
                                                {item.label}
                                            </Link>
                                        </li>
                                    ),
                                )}
                            </ul>
                        </nav>

                        <div className="flex items-center gap-2 md:gap-3">
                            <LanguageSwitcher className="hidden text-ink-800 sm:flex" />
                            <ButtonLink href={nav.routes.contact} variant="primary" className="hidden h-11 rounded-[2px] md:inline-flex" magnetic={false} cta="header">
                                {t('nav.cta')}
                            </ButtonLink>
                            <button
                                type="button"
                                onClick={() => setOpen((v) => !v)}
                                className="relative flex h-11 items-center gap-3 rounded-[2px] pr-1 pl-4 text-sm font-medium lg:hidden"
                                aria-expanded={open}
                                aria-controls="mobile-menu"
                                aria-label={open ? t('a11y.close_menu') : t('a11y.open_menu')}
                            >
                                <span>{open ? t('nav.close') : t('nav.menu')}</span>
                                <span className="relative grid h-9 w-9 place-items-center rounded-[2px] bg-ink-950 text-paper-100">
                                    <span className={cn('absolute h-px w-4 bg-current transition-transform duration-500', open ? 'rotate-45' : '-translate-y-[3px]')} />
                                    <span className={cn('absolute h-px w-4 bg-current transition-transform duration-500', open ? '-rotate-45' : 'translate-y-[3px]')} />
                                </span>
                            </button>
                        </div>

                        {/* Indikator posisi baca: garis tipis di tepi bawah bilah (transform saja, tanpa re-render). */}
                        {!reduced && (
                            <span aria-hidden="true" className="pointer-events-none absolute inset-x-0 -bottom-px h-[2px] overflow-hidden">
                                <m.span className="block h-full w-full origin-left bg-gradient-to-r from-steel-500 to-signal-400" style={{ scaleX: progress, opacity: scrolled ? 1 : 0 }} />
                            </span>
                        )}
                    </div>
                </div>
            </header>
            <MobileMenu open={open} onClose={() => setOpen(false)} />
        </>
    );
}

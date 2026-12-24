import { Link, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ChevronDown } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { LanguageSwitcher } from '@/components/layout/language-switcher';
import { MobileMenu } from '@/components/layout/mobile-menu';
import { ButtonLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Logo } from '@/components/ui/logo';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

type Tone = 'light' | 'dark' | 'steel';

/** Header cerdas: transparan di atas hero, padat saat discroll, tersembunyi saat turun, warnanya mengikuti section di bawahnya. */
export function Header() {
    const page = usePage<SharedProps>();
    const { nav } = page.props;
    const t = useT();
    const [scrolled, setScrolled] = useState(false);
    const [hidden, setHidden] = useState(false);
    const [tone, setTone] = useState<Tone>('light');
    const [open, setOpen] = useState(false);
    const [servicesOpen, setServicesOpen] = useState(false);
    const lastY = useRef(0);
    const closeTimer = useRef<number>(0);

    useEffect(() => {
        let raf = 0;
        const update = () => {
            const y = window.scrollY;
            setScrolled(y > 24);
            setHidden(y > 240 && y > lastY.current + 4 && !servicesOpen);

            if (y < lastY.current - 4) {
                setHidden(false);
            }

            lastY.current = y;
            const el = document.elementFromPoint(window.innerWidth / 2, 36);
            const section = el?.closest<HTMLElement>('[data-tone]');
            setTone((section?.dataset.tone as Tone) ?? 'light');
        };
        const onScroll = () => {
            cancelAnimationFrame(raf);
            raf = requestAnimationFrame(update);
        };
        update();
        window.addEventListener('scroll', onScroll, { passive: true });

        return () => {
            window.removeEventListener('scroll', onScroll);
            cancelAnimationFrame(raf);
        };
    }, [page.url, servicesOpen]);

    useEffect(() => {
        setOpen(false);
        setServicesOpen(false);
    }, [page.url]);

    const isActive = (href: string) => {
        const path = new URL(href, window.location.origin).pathname;

        return path !== '/' && path !== '/en' && page.url.startsWith(path);
    };

    const dark = tone !== 'light';

    return (
        <>
            <header
                data-tone={dark ? 'dark' : undefined}
                className={cn(
                    'fixed inset-x-0 top-0 z-50 transition-[transform,background-color,box-shadow,color] duration-500 ease-[var(--ease-brand-out)]',
                    hidden && !open ? '-translate-y-full' : 'translate-y-0',
                    scrolled && !open && (dark ? 'bg-ink-950/80 text-paper-100 shadow-[0_1px_0_rgb(243_239_230/0.08)] backdrop-blur-md' : 'bg-paper-100/85 text-ink-950 shadow-[0_1px_0_rgb(11_19_16/0.08)] backdrop-blur-md'),
                    !scrolled && (dark ? 'text-paper-100' : 'text-ink-950'),
                )}
            >
                <div className="container-site flex h-[var(--header-h)] items-center justify-between gap-6">
                    <Link href={nav.routes.home} className="relative z-10 shrink-0" aria-label={t('a11y.home')}>
                        <Logo />
                    </Link>

                    <nav aria-label="Utama" className="hidden lg:block">
                        <ul className="flex items-center gap-1 text-[0.9375rem]">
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
                                            <Link href={item.href} className="link-underline px-3 py-2" aria-current={isActive(item.href) ? 'page' : undefined}>
                                                {item.label}
                                            </Link>
                                            <button
                                                type="button"
                                                className="-ml-2 grid h-8 w-6 place-items-center"
                                                aria-expanded={servicesOpen}
                                                aria-controls="services-menu"
                                                aria-label={t('nav.all_services')}
                                                onClick={() => setServicesOpen((v) => !v)}
                                            >
                                                <ChevronDown className={cn('h-3.5 w-3.5 transition-transform', servicesOpen && 'rotate-180')} aria-hidden="true" />
                                            </button>
                                        </div>
                                        <AnimatePresence>
                                            {servicesOpen && (
                                                <m.div
                                                    id="services-menu"
                                                    initial={{ opacity: 0, y: 8 }}
                                                    animate={{ opacity: 1, y: 0 }}
                                                    exit={{ opacity: 0, y: 6 }}
                                                    transition={{ duration: 0.35, ease: ease.out }}
                                                    className="absolute top-full left-1/2 w-[min(40rem,80vw)] -translate-x-1/2 pt-3"
                                                    onKeyDown={(e) => e.key === 'Escape' && setServicesOpen(false)}
                                                >
                                                    <ul className="grid grid-cols-2 gap-1 rounded-[var(--radius-lg)] bg-paper-50 p-3 text-ink-950 shadow-e4 ring-1 ring-ink-950/5">
                                                        {nav.services.map((s) => (
                                                            <li key={s.href}>
                                                                <Link href={s.href} className="group flex items-start gap-3 rounded-[var(--radius-md)] p-3 transition-colors hover:bg-paper-200 focus-visible:bg-paper-200">
                                                                    <span className="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-steel-50 text-steel-700 transition-colors group-hover:bg-steel-700 group-hover:text-paper-100">
                                                                        <DynamicIcon name={s.icon} className="h-4 w-4" />
                                                                    </span>
                                                                    <span className="pt-1.5 text-sm leading-snug font-medium">{s.title}</span>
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
                                        <Link href={item.href} className="link-underline px-3 py-2" aria-current={isActive(item.href) ? 'page' : undefined}>
                                            {item.label}
                                        </Link>
                                    </li>
                                ),
                            )}
                        </ul>
                    </nav>

                    <div className="flex items-center gap-4">
                        <LanguageSwitcher className="hidden sm:flex" />
                        <ButtonLink href={nav.routes.contact} variant={dark ? 'light' : 'primary'} className="hidden md:inline-flex" cta="header">
                            {t('nav.cta')}
                        </ButtonLink>
                        <button
                            type="button"
                            onClick={() => setOpen((v) => !v)}
                            className="relative z-[70] flex h-11 items-center gap-3 rounded-full pr-1 pl-4 text-sm font-medium lg:hidden"
                            aria-expanded={open}
                            aria-controls="mobile-menu"
                            aria-label={open ? t('a11y.close_menu') : t('a11y.open_menu')}
                        >
                            <span className={cn(open && 'text-paper-100')}>{open ? t('nav.close') : t('nav.menu')}</span>
                            <span className={cn('relative grid h-9 w-9 place-items-center rounded-full', open ? 'bg-paper-100' : dark ? 'bg-paper-100 text-ink-950' : 'bg-ink-950 text-paper-100')}>
                                <span className={cn('absolute h-px w-4 bg-current transition-transform duration-500', open ? 'rotate-45 bg-ink-950' : '-translate-y-[3px]')} />
                                <span className={cn('absolute h-px w-4 bg-current transition-transform duration-500', open ? '-rotate-45 bg-ink-950' : 'translate-y-[3px]')} />
                            </span>
                        </button>
                    </div>
                </div>
            </header>
            <MobileMenu open={open} onClose={() => setOpen(false)} />
        </>
    );
}

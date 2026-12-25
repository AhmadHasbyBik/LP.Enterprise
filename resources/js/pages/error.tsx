import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { NetworkMap } from '@/components/art/network-map';
import { useMotion } from '@/components/motion/motion-context';
import { StatusChip } from '@/components/sections/arus';
import { ButtonLink } from '@/components/ui/button';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { SharedProps } from '@/types';

/** Halaman error bermerek: kiriman "keluar rute" di atas peta jaringan yang meredup. */
export default function ErrorPage({ status }: { status: number }) {
    const t = useT();
    const { nav } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const digits = String(status).split('');
    const key = ['403', '404', '429', '500', '503'].includes(String(status)) ? String(status) : '500';
    const links = nav?.routes
        ? [
              { href: nav.routes['services.index'], label: t('nav.services') },
              { href: nav.routes['cases.index'], label: t('nav.cases') },
              { href: nav.routes['insights.index'], label: t('nav.insights') },
              { href: nav.routes.contact, label: t('nav.contact') },
          ].filter((l) => l.href)
        : [];

    return (
        <section data-tone="dark" className="grain relative flex min-h-[100svh] items-center overflow-hidden bg-ink-950 pt-[var(--header-h)] text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="aurora absolute -top-1/3 left-1/2 h-[80vh] w-[80vw] -translate-x-1/2 rounded-full bg-violet-600/30 blur-[140px]" />
                <div className="absolute inset-x-0 top-1/2 -translate-y-1/2 opacity-25 [mask-image:radial-gradient(ellipse_at_center,#000_30%,transparent_75%)]">
                    <div className="mx-auto aspect-[1200/440] w-[180%] max-w-none -translate-x-[22%] md:w-full md:translate-x-0">
                        <NetworkMap labels="highlight" />
                    </div>
                </div>
            </div>
            <div className="container-site relative z-[2] py-20">
                <div className="mx-auto flex max-w-[44rem] flex-col items-center text-center">
                    <StatusChip tone="cargo" className="mb-8">
                        <span aria-hidden="true" className="h-1.5 w-1.5 rounded-full bg-ink-950 motion-safe:animate-pulse" />
                        {t('errors.status', { code: status })}
                    </StatusChip>
                    <div className="flex items-end justify-center gap-[1.5vw]" aria-hidden="true">
                        {digits.map((d, i) => (
                            <m.span
                                key={i}
                                className={
                                    i === 1
                                        ? 'num block bg-gradient-to-b from-cargo-300 to-cargo-500 bg-clip-text text-[clamp(7rem,24vw,18rem)] leading-[0.8] text-transparent'
                                        : 'num block bg-gradient-to-b from-paper-50 to-violet-300 bg-clip-text text-[clamp(7rem,24vw,18rem)] leading-[0.8] text-transparent'
                                }
                                initial={reduced ? false : { y: '-50%', rotate: i === 1 ? -14 : 8, opacity: 0 }}
                                animate={{ y: 0, rotate: i === 1 ? -6 : 0, opacity: 1 }}
                                transition={{ type: 'spring', stiffness: 120, damping: 12, delay: 0.1 + i * 0.12 }}
                            >
                                {d}
                            </m.span>
                        ))}
                    </div>
                    <m.div initial={reduced ? false : { opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, ease: ease.out, delay: 0.5 }} className="mt-12 flex flex-col items-center">
                        <h1 className="display text-display-md text-balance">{t(`errors.${key}.title`)}</h1>
                        <p className="mt-5 max-w-[46ch] text-body-lg text-paper-100/70">{t(`errors.${key}.text`)}</p>
                        <ButtonLink href={nav?.routes?.home ?? '/'} variant="accent" size="lg" className="mt-10">
                            {t(`errors.${key}.cta`)}
                        </ButtonLink>
                        {links.length > 0 && (
                            <nav aria-label={t('errors.suggest')} className="mt-10">
                                <p className="mb-4 font-mono text-[0.65rem] tracking-[0.14em] text-paper-100/50 uppercase">{t('errors.suggest')}</p>
                                <ul className="flex flex-wrap justify-center gap-2">
                                    {links.map((l) => (
                                        <li key={l.href}>
                                            <Link href={l.href} className="group inline-flex h-11 items-center gap-2 rounded-full bg-paper-100/[0.06] px-5 text-sm ring-1 ring-paper-100/12 backdrop-blur transition-colors hover:bg-paper-100 hover:text-ink-950">
                                                {l.label}
                                                <ArrowUpRight className="h-3.5 w-3.5 transition-transform duration-300 group-hover:rotate-45" aria-hidden="true" />
                                            </Link>
                                        </li>
                                    ))}
                                </ul>
                            </nav>
                        )}
                    </m.div>
                </div>
            </div>
        </section>
    );
}

import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useMotion } from '@/components/motion/motion-context';
import { ButtonLink, ArrowLink } from '@/components/ui/button';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { SharedProps } from '@/types';

/** Halaman error bermerek: angka status dibangun dari tiang yang "jatuh" lalu berdiri. */
export default function ErrorPage({ status }: { status: number }) {
    const t = useT();
    const { nav } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const digits = String(status).split('');
    const key = ['403', '404', '429', '500', '503'].includes(String(status)) ? String(status) : '500';

    return (
        <section data-tone="dark" className="grain relative flex min-h-[100svh] items-center overflow-hidden bg-ink-950 pt-[var(--header-h)] text-paper-100">
            <div aria-hidden="true" className="ledger-columns pointer-events-none absolute inset-0 opacity-50" />
            <div className="container-site relative z-[2] py-20">
                <div className="flex items-end gap-[2vw]" aria-hidden="true">
                    {digits.map((d, i) => (
                        <m.span
                            key={i}
                            className={i === 1 ? 'num block text-[clamp(7rem,26vw,22rem)] leading-[0.8] text-vermilion-500' : 'num block text-[clamp(7rem,26vw,22rem)] leading-[0.8]'}
                            initial={reduced ? false : { y: '-60%', rotate: i === 1 ? -14 : 8, opacity: 0 }}
                            animate={{ y: 0, rotate: i === 1 ? -6 : 0, opacity: 1 }}
                            transition={{ type: 'spring', stiffness: 120, damping: 12, delay: 0.1 + i * 0.12 }}
                        >
                            {d}
                        </m.span>
                    ))}
                </div>
                <m.div initial={reduced ? false : { opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, ease: ease.out, delay: 0.5 }} className="mt-12 max-w-[40rem]">
                    <h1 className="display text-display-md">{t(`errors.${key}.title`)}</h1>
                    <p className="mt-5 text-body-lg text-paper-100/70">{t(`errors.${key}.text`)}</p>
                    <div className="mt-10 flex flex-wrap items-center gap-6">
                        <ButtonLink href={nav?.routes?.home ?? '/'} variant="light">
                            {t(`errors.${key}.cta`)}
                        </ButtonLink>
                        {nav?.routes && (
                            <div className="flex flex-wrap gap-5 text-sm">
                                <span className="text-paper-100/50">{t('errors.suggest')}:</span>
                                <ArrowLink href={nav.routes['services.index']}>{t('nav.services')}</ArrowLink>
                                <ArrowLink href={nav.routes['insights.index']}>{t('nav.insights')}</ArrowLink>
                                <ArrowLink href={nav.routes.contact}>{t('nav.contact')}</ArrowLink>
                            </div>
                        )}
                    </div>
                </m.div>
            </div>
        </section>
    );
}

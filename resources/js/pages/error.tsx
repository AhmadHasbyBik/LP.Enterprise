import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { useMotion } from '@/components/motion/motion-context';
import { ButtonLink } from '@/components/ui/button';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { SharedProps } from '@/types';

/**
 * Halaman error bergaya "erata" laporan: angka status serif raksasa dengan digit tengah miring berstabilo lime,
 * judul, lalu indeks halaman alternatif bertitik penuntun.
 */
export default function ErrorPage({ status }: { status: number }) {
    const t = useT();
    const { nav, site } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const digits = String(status).split('');
    const key = ['403', '404', '429', '500', '503'].includes(String(status)) ? String(status) : '500';
    const links = nav?.routes
        ? [
              { label: t('nav.services'), href: nav.routes['services.index'] },
              { label: t('nav.cases'), href: nav.routes['cases.index'] },
              { label: t('nav.insights'), href: nav.routes['insights.index'] },
              { label: t('nav.contact'), href: nav.routes.contact },
          ].filter((l) => l.href)
        : [];

    return (
        <section data-section="error" className="relative flex min-h-[100svh] items-center overflow-hidden bg-paper-100 pt-[var(--header-h)] text-ink-950">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="ledger-columns absolute inset-0 opacity-45 [mask-image:linear-gradient(to_bottom,transparent,#000_20%,#000_70%,transparent)]" />
                <div className="absolute top-[10%] right-[-12%] h-[70vh] w-[50vw] rounded-full bg-lime-300/25 blur-[140px]" />
            </div>
            <div className="container-site relative z-[2] w-full py-[clamp(3rem,7vw,6rem)]">
                <span aria-hidden="true" className="block h-[1.5px] bg-ink-950" />
                <div className="flex items-center justify-between gap-6 border-b hairline py-3.5">
                    <p className="eyebrow flex items-center gap-3 text-ink-950">
                        <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-500" />
                        {t('editorial.error.label')}
                        <span className="num text-[var(--site-accent-text)]">{status}</span>
                    </p>
                    {site?.name && <p className="eyebrow hidden sm:block">{site.name}</p>}
                </div>

                <div className="grid gap-x-12 gap-y-12 pt-[clamp(2rem,4vw,3.5rem)] lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <p className="sr-only">{status}</p>
                        <div className="isolate flex items-end" aria-hidden="true">
                            {digits.map((d, i) => (
                                <m.span
                                    key={i}
                                    className={i === 1 ? 'serif-italic relative block px-[0.04em] text-[clamp(8rem,28vw,24rem)] leading-[0.82] tracking-[-0.06em]' : 'figure block text-[clamp(8rem,28vw,24rem)] leading-[0.82] tracking-[-0.06em]'}
                                    initial={reduced ? false : { y: '40%', opacity: 0 }}
                                    animate={{ y: 0, opacity: 1 }}
                                    transition={{ duration: 1.1, ease: ease.out, delay: 0.1 + i * 0.1 }}
                                >
                                    {i === 1 && <span className="absolute inset-x-0 bottom-[16%] -z-10 h-[24%] bg-lime-300" />}
                                    {d}
                                </m.span>
                            ))}
                        </div>
                        <m.div initial={reduced ? false : { opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, ease: ease.out, delay: 0.45 }} className="mt-10 max-w-[40rem]">
                            <h1 className="serif-display text-[clamp(2.2rem,1.4rem+2.8vw,4.25rem)] leading-[1.02] tracking-[-0.04em]">{t(`errors.${key}.title`)}</h1>
                            <p className="mt-5 text-body-lg text-stone-700">{t(`errors.${key}.text`)}</p>
                            <div className="mt-9">
                                <ButtonLink href={nav?.routes?.home ?? '/'} variant="primary" size="lg">
                                    {t(`errors.${key}.cta`)}
                                </ButtonLink>
                            </div>
                        </m.div>
                    </div>

                    {links.length > 0 && (
                        <m.nav initial={reduced ? false : { opacity: 0, y: 16 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, ease: ease.out, delay: 0.6 }} aria-label={t('errors.suggest')} className="lg:col-span-4 lg:col-start-9">
                            <p className="eyebrow mb-3 text-ink-950">{t('errors.suggest')}</p>
                            <ol className="border-t-[1.5px] border-ink-950">
                                {links.map((l, i) => (
                                    <li key={l.href}>
                                        <Link href={l.href} className="group flex items-baseline border-b hairline py-4">
                                            <span className="num w-8 shrink-0 text-[0.72rem] text-[var(--site-accent-text)]">{String(i + 1).padStart(2, '0')}</span>
                                            <span className="serif-display text-[1.6rem] leading-none tracking-[-0.025em] transition-transform duration-500 ease-[var(--ease-saka-out)] group-hover:translate-x-1.5">{l.label}</span>
                                            <span className="leader" aria-hidden="true" />
                                            <ArrowUpRight className="h-4 w-4 shrink-0 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                                        </Link>
                                    </li>
                                ))}
                            </ol>
                            <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                        </m.nav>
                    )}
                </div>
            </div>
        </section>
    );
}

import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useMotion } from '@/components/motion/motion-context';
import { ArrowLink, ButtonLink } from '@/components/ui/button';
import { useDrawing } from '@/lib/drawing';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { SharedProps } from '@/types';

/**
 * Halaman error bermerek: angka status digambar sebagai elemen pada gambar kerja.
 * Digit tengah "bergeser" dari as-nya (bayangan putus-putus + garis ukur selisih), seperti patok yang pindah.
 */
export default function ErrorPage({ status }: { status: number }) {
    const t = useT();
    const { pick } = useDrawing();
    const { nav } = usePage<SharedProps>().props;
    const { reduced } = useMotion();
    const digits = String(status).split('');
    const key = ['403', '404', '429', '500', '503'].includes(String(status)) ? String(status) : '500';
    const digitCls = 'display block text-[clamp(7rem,24vw,21rem)] leading-[0.8] tracking-[-0.04em] [font-stretch:62%] [font-weight:700]';

    return (
        <section data-tone="dark" className="grain relative flex min-h-[100svh] items-center overflow-hidden bg-ink-950 pt-[var(--header-h)] text-paper-100">
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.055)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.055)_1px,transparent_1px)] [background-size:7.5rem_7.5rem]" />
                <div className="absolute -top-1/3 right-[-10%] h-[80vh] w-[60vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.32),transparent)]" />
            </div>
            <div className="container-site relative z-[2] py-16 md:py-20">
                <div className="flex items-stretch border border-paper-100/15 font-mono text-[0.64rem] tracking-[0.14em] uppercase">
                    <p className="flex items-center gap-3 px-4 py-2.5 text-paper-100/85">
                        <span aria-hidden="true" className="h-2 w-2 bg-signal-400" />
                        {t('sheet.error.label')} {status}
                    </p>
                    <span aria-hidden="true" className="ml-auto flex items-center border-l border-paper-100/15 px-4 text-paper-100/60">
                        ER—{status}
                    </span>
                </div>

                <div className="mt-10 flex items-end gap-[1.5vw]" aria-hidden="true">
                    {digits.map((d, i) => {
                        const off = i === 1;

                        return (
                            <div key={i} className="relative flex flex-col items-center">
                                {off && <span className={`${digitCls} absolute top-0 left-0 text-transparent [-webkit-text-stroke:1.5px_rgb(243_244_246/0.35)]`}>{d}</span>}
                                <m.span
                                    className={off ? `${digitCls} text-signal-500` : `${digitCls} text-transparent [-webkit-text-stroke:2px_var(--color-paper-100)]`}
                                    initial={reduced ? false : off ? { x: 0, y: 0 } : { opacity: 0, y: 24 }}
                                    animate={off ? { x: '9%', y: '-7%' } : { opacity: 1, y: 0 }}
                                    transition={{ duration: off ? 1.1 : 0.9, ease: ease.out, delay: off ? 0.7 : 0.1 + i * 0.1 }}
                                >
                                    {d}
                                </m.span>
                                <span className="mt-5 h-6 w-px border-l border-dashed border-paper-100/35" />
                                <span className="grid h-8 w-8 place-items-center rounded-full border border-paper-100/50 font-mono text-[0.7rem] text-paper-100/80">{'ABC'[i]}</span>
                            </div>
                        );
                    })}
                    <div className="mb-14 ml-4 hidden flex-col gap-2 font-mono text-[0.62rem] tracking-[0.14em] text-signal-300 uppercase md:flex">
                        <span className="h-px w-16 bg-signal-300" />
                        {pick('Δ +0.240 / −0.180', 'Δ +0′-9″ / −0′-7″')}
                    </div>
                </div>

                <m.div initial={reduced ? false : { opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.9, ease: ease.out, delay: 0.5 }} className="mt-14 grid gap-10 border-t border-paper-100/15 pt-10 lg:grid-cols-12">
                    <div className="lg:col-span-6">
                        <h1 className="display text-display-md">{t(`errors.${key}.title`)}</h1>
                        <p className="mt-5 max-w-[48ch] border-l-2 border-signal-400 pl-5 text-body-lg text-paper-100/70">{t(`errors.${key}.text`)}</p>
                        <div className="mt-9">
                            <ButtonLink href={nav?.routes?.home ?? '/'} variant="accent" className="rounded-[2px]">
                                {t(`errors.${key}.cta`)}
                            </ButtonLink>
                        </div>
                    </div>
                    {nav?.routes && (
                        <div className="lg:col-span-5 lg:col-start-8">
                            <p className="border-b-[3px] border-paper-100 pb-3 font-mono text-[0.62rem] tracking-[0.16em] uppercase">{t('errors.suggest')}</p>
                            <ul>
                                {[
                                    ['services.index', t('nav.services')],
                                    ['insights.index', t('nav.insights')],
                                    ['contact', t('nav.contact')],
                                ].map(([r, label], i) => (
                                    <li key={r} className="flex items-center gap-4 border-b border-paper-100/15 py-3.5">
                                        <span aria-hidden="true" className="num text-[0.68rem] text-signal-300">
                                            0{i + 1}
                                        </span>
                                        <ArrowLink href={nav.routes[r]}>{label}</ArrowLink>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    )}
                </m.div>
            </div>
        </section>
    );
}

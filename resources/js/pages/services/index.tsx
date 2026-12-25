import { Link } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Reveal, Stagger } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowBox, CornerTicks, SheetLabel, code, pad } from '@/components/sections/sheet';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { PageData, ServiceCard } from '@/types';

const rowVariants = {
    hidden: { opacity: 0, y: 24 },
    show: { opacity: 1, y: 0, transition: { duration: 0.9, ease: ease.out } },
};

/** Satu baris indeks layanan: kode lembar, gambar, judul sempit, uraian, daftar serah terima, dan industri. */
function IndexRow({ item, index }: { item: ServiceCard; index: number }) {
    const t = useT();

    return (
        <m.li variants={rowVariants} className="relative">
            <Link href={item.url} className="group relative isolate grid grid-cols-1 gap-x-8 gap-y-6 border-b border-ink-950/15 py-8 md:grid-cols-12 lg:py-10">
                <span aria-hidden="true" className="absolute inset-y-0 -right-[var(--spacing-gutter)] -left-[var(--spacing-gutter)] -z-[1] origin-left scale-x-0 bg-paper-50 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:scale-x-100" />
                <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-32" />

                {/* gambar + kode */}
                <div className="relative overflow-hidden md:col-span-4 lg:col-span-3">
                    <Picture
                        image={item.image}
                        seed={item.id + 5}
                        sizes="(min-width:1024px) 22vw, (min-width:768px) 32vw, 92vw"
                        className="aspect-[16/10]"
                        imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.06]"
                        alt={item.title}
                    />
                    <span className="absolute top-3 left-3 bg-ink-950/80 px-2 py-1 font-mono text-[0.62rem] tracking-[0.14em] text-paper-50 uppercase backdrop-blur">{code('LY', index + 1)}</span>
                    <CornerTicks className="m-2.5 text-signal-400 opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
                </div>

                <div className="md:col-span-8 lg:col-span-4">
                    <div className="flex items-center gap-3">
                        <span className="grid h-9 w-9 shrink-0 place-items-center bg-steel-50 text-steel-700 transition-colors duration-500 group-hover:bg-ink-950 group-hover:text-signal-400">
                            <DynamicIcon name={item.icon} className="h-[18px] w-[18px]" />
                        </span>
                        <span aria-hidden="true" className="h-px flex-1 bg-ink-950/15" />
                    </div>
                    <h2 className="display mt-5 text-[clamp(1.75rem,1.1rem+1.6vw,2.75rem)] leading-[0.95] tracking-[-0.02em] uppercase [font-stretch:68%] [font-weight:700]">{item.title}</h2>
                    <p className="mt-3 max-w-[48ch] text-[0.9375rem] leading-relaxed text-[var(--site-muted)]">{item.excerpt}</p>
                </div>

                <div className="md:col-span-8 md:col-start-5 lg:col-span-4 lg:col-start-auto">
                    {item.deliverables && item.deliverables.length > 0 && (
                        <>
                            <p className="font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase">{t('services.deliverables')}</p>
                            <ul className="mt-3 divide-y divide-dashed divide-ink-950/15 border-y border-dashed border-ink-950/15 text-[0.875rem]">
                                {item.deliverables.slice(0, 3).map((d, k) => (
                                    <li key={d} className="flex gap-3 py-2">
                                        <span className="num shrink-0 pt-0.5 text-[0.65rem] text-signal-600">{pad(k + 1)}</span>
                                        <span>{d}</span>
                                    </li>
                                ))}
                            </ul>
                        </>
                    )}
                    {item.industries.length > 0 && (
                        <p className="mt-4 font-mono text-[0.62rem] leading-relaxed tracking-[0.1em] text-stone-600 uppercase">
                            <span className="mr-2 text-signal-600">▲</span>
                            {item.industries.slice(0, 4).join(' · ')}
                        </p>
                    )}
                </div>

                <div className="flex items-start md:col-span-12 md:justify-end lg:col-span-1">
                    <span className="mr-3 font-medium md:hidden">{t('common.learn_more')}</span>
                    <ArrowBox />
                </div>
            </Link>
        </m.li>
    );
}

export default function ServicesIndex({ page, services }: { page: PageData<{ intro_title: string; intro_text: string; industries_title: string }>; services: ServiceCard[] }) {
    const t = useT();
    const industries = Array.from(new Set(services.flatMap((s) => s.industries)));
    const deliverables = services.reduce((n, s) => n + (s.deliverables?.length ?? 0), 0);

    return (
        <>
            <PageHero
                eyebrow={t('home.services_count', { n: services.length })}
                title={page.title}
                lead={page.subtitle}
                sheet="LY—00"
                art="frame"
                meta={[
                    { label: t('sheet.services.count'), value: pad(services.length) },
                    { label: t('sheet.services.industries'), value: pad(industries.length) },
                    { label: t('sheet.services.deliverables'), value: pad(deliverables) },
                    { label: t('sheet.contract'), value: t('sheet.services.contract') },
                ]}
            />

            <section data-section="services_grid" className="section section-first relative">
                <div className="container-site">
                    <SheetLabel index={1} label={t('sheet.services.index')} code="LY—01" />
                    <div className="mt-8 flex items-end justify-between gap-4 border-b-[3px] border-ink-950 pb-3">
                        <p className="font-mono text-[0.66rem] tracking-[0.16em] text-ink-950 uppercase">{t('sheet.services.register')}</p>
                        <p aria-hidden="true" className="font-mono text-[0.66rem] tracking-[0.16em] text-stone-600 uppercase">
                            {pad(services.length)} {t('sheet.items')}
                        </p>
                    </div>
                    <div aria-hidden="true" className="hidden grid-cols-12 gap-x-8 border-b border-ink-950/15 py-3 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase lg:grid">
                        <span className="col-span-3">{t('sheet.services.col_drawing')}</span>
                        <span className="col-span-4">{t('sheet.services.col_scope')}</span>
                        <span className="col-span-4">{t('sheet.services.col_output')}</span>
                        <span className="col-span-1 text-right">{t('sheet.services.col_sheet')}</span>
                    </div>
                    <Stagger as="ol" gap={0.07}>
                        {services.map((s, i) => (
                            <IndexRow key={s.id} item={s} index={i} />
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Matriks cakupan: industri × layanan, langsung dari data layanan */}
            <section data-tone="dark" data-section="industries" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem] [mask-image:linear-gradient(to_bottom,#000,transparent_80%)]" />
                <div className="container-site section relative z-[2]">
                    <SheetLabel index={2} label={page.content.industries_title} code="LY—02" />
                    <div className="mt-[clamp(2rem,4vw,3.75rem)] grid grid-cols-1 gap-x-12 gap-y-12 lg:grid-cols-12">
                        <div className="lg:col-span-4">
                            <div className="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                                <SplitReveal text={page.content.intro_title} className="display text-display-md" />
                                <Reveal delay={0.1}>
                                    <p className="mt-6 border-l-2 border-signal-400 pl-5 text-paper-100/72">{page.content.intro_text}</p>
                                    <ul aria-hidden="true" className="mt-10 border-t border-paper-100/15 font-mono text-[0.62rem] tracking-[0.12em] text-paper-100/60 uppercase">
                                        {services.map((s, i) => (
                                            <li key={s.id} className="flex gap-3 border-b border-paper-100/10 py-2.5">
                                                <span className="shrink-0 text-signal-300">{code('LY', i + 1)}</span>
                                                <span className="min-w-0 truncate">{s.title}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </Reveal>
                            </div>
                        </div>

                        <Reveal className="lg:col-span-8">
                            <div className="flex items-end justify-between gap-4 border-b-[3px] border-paper-100 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">
                                <p>{t('sheet.services.matrix')}</p>
                                <p aria-hidden="true" className="flex shrink-0 items-center gap-2 text-paper-100/60">
                                    <span className="h-2.5 w-2.5 bg-signal-400" />
                                    {t('sheet.services.covered')}
                                </p>
                            </div>
                            <div className="scrollbar-none overflow-x-auto">
                                <table className="w-full min-w-[36rem] border-collapse text-left">
                                    <caption className="sr-only">{t('sheet.services.matrix')}</caption>
                                    <thead>
                                        <tr className="border-b border-paper-100/15">
                                            <th scope="col" className="py-3 pr-4 font-mono text-[0.6rem] font-normal tracking-[0.16em] text-paper-100/55 uppercase">
                                                {t('sheet.services.industries')}
                                            </th>
                                            {services.map((s, i) => (
                                                <th key={s.id} scope="col" className="w-[10%] border-l border-paper-100/10 px-1 py-3 text-center font-mono text-[0.6rem] font-normal tracking-[0.1em] text-paper-100/80 uppercase">
                                                    <span aria-hidden="true">{code('LY', i + 1)}</span>
                                                    <span className="sr-only">{s.title}</span>
                                                </th>
                                            ))}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {industries.map((ind, r) => (
                                            <tr key={ind} className="group border-b border-paper-100/10 transition-colors hover:bg-paper-100/[0.05]">
                                                <th scope="row" className="py-2.5 pr-4 font-normal">
                                                    <span className="num mr-3 text-[0.62rem] text-paper-100/40">{pad(r + 1)}</span>
                                                    <span className="text-[0.875rem] text-paper-100/90">{ind}</span>
                                                </th>
                                                {services.map((s) => {
                                                    const on = s.industries.includes(ind);

                                                    return (
                                                        <td key={s.id} className={cn('border-l border-paper-100/10 px-1 py-2.5 text-center', on && 'bg-signal-400/[0.06]')}>
                                                            {on ? (
                                                                <span className="inline-block h-2.5 w-2.5 bg-signal-400 transition-transform duration-500 group-hover:scale-125">
                                                                    <span className="sr-only">✓</span>
                                                                </span>
                                                            ) : (
                                                                <span aria-hidden="true" className="inline-block h-px w-2.5 bg-paper-100/20" />
                                                            )}
                                                        </td>
                                                    );
                                                })}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </Reveal>
                    </div>
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="services_cta" />
        </>
    );
}

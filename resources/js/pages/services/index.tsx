import { Link } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { pad, roman, SectionHead } from '@/components/sections/editorial';
import { PageHero } from '@/components/sections/page-hero';
import { DynamicIcon } from '@/components/ui/icon';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { PageData, ServiceCard } from '@/types';

/** Satu entri daftar isi beranotasi: nomor bab, judul serif, ringkasan, catatan pinggir (lingkup), halaman. */
function ContentsEntry({ item, index }: { item: ServiceCard; index: number }) {
    const t = useT();

    return (
        <Link href={item.url} className="group relative grid grid-cols-[2.5rem_1fr] gap-x-4 border-b hairline py-9 focus-visible:outline-offset-[-2px] md:grid-cols-[4.5rem_minmax(0,6fr)_minmax(0,4fr)_3rem] md:gap-x-8 md:py-12">
            <span aria-hidden="true" className="absolute inset-y-0 -right-4 -left-4 -z-10 origin-left scale-x-0 rounded-[4px] bg-paper-50 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-x-100 md:-right-6 md:-left-6" />
            <span aria-hidden="true" className="absolute top-[-1px] left-0 h-[2px] w-full origin-left scale-x-0 bg-lime-500 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:scale-x-100" />

            <span className="serif-italic pt-1 text-[clamp(1.6rem,1.2rem+1.2vw,2.4rem)] leading-none text-lime-700" aria-hidden="true">
                {roman(index + 1)}
            </span>

            <div className="min-w-0 pr-12 md:pr-0">
                <p className="mb-3 flex items-center gap-2.5 font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">
                    <DynamicIcon name={item.icon} className="h-3.5 w-3.5 text-[var(--site-accent-text)]" />
                    <span>
                        {t('editorial.entry')} {pad(index + 1)}
                    </span>
                </p>
                <h2 className="serif-display text-[clamp(1.9rem,1.2rem+2.2vw,3.4rem)] leading-[1.02] tracking-[-0.035em] transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:translate-x-2">{item.title}</h2>
                <p className="mt-4 max-w-[52ch] text-[1.02rem] leading-relaxed text-[var(--site-muted)]">{item.excerpt}</p>
            </div>

            {/* Catatan pinggir: lingkup & industri */}
            <div className="col-start-2 mt-6 min-w-0 md:col-start-3 md:mt-1 md:border-l md:hairline md:pl-8">
                {item.deliverables && item.deliverables.length > 0 && (
                    <>
                        <p className="eyebrow mb-3 text-[0.68rem]">{t('services.deliverables')}</p>
                        <ul className="space-y-2 text-[0.92rem]">
                            {item.deliverables.slice(0, 3).map((d) => (
                                <li key={d} className="flex gap-3">
                                    <span aria-hidden="true" className="mt-[0.7em] h-px w-3 shrink-0 bg-lime-600" />
                                    <span>{d}</span>
                                </li>
                            ))}
                        </ul>
                    </>
                )}
                {item.industries.length > 0 && <p className="mt-5 font-mono text-[0.68rem] leading-relaxed tracking-[0.08em] text-stone-600 uppercase">{item.industries.slice(0, 4).join(' · ')}</p>}
            </div>

            <span aria-hidden="true" className="absolute top-9 right-0 grid h-11 w-11 place-items-center rounded-full border hairline transition-colors duration-500 group-hover:border-transparent group-hover:bg-ink-950 group-hover:text-lime-300 md:static md:justify-self-end">
                <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
            </span>
        </Link>
    );
}

export default function ServicesIndex({ page, services }: { page: PageData<{ intro_title: string; intro_text: string; industries_title: string }>; services: ServiceCard[] }) {
    const t = useT();
    const industries = Array.from(new Set(services.flatMap((s) => s.industries)));
    const deliverables = services.reduce((n, s) => n + (s.deliverables?.length ?? 0), 0);

    return (
        <>
            <PageHero
                chapter={1}
                eyebrow={t('home.services_count', { n: services.length })}
                title={page.title}
                lead={page.subtitle}
                meta={[
                    { label: t('editorial.meta.services'), value: pad(services.length) },
                    { label: t('editorial.meta.industries'), value: pad(industries.length) },
                    ...(deliverables > 0 ? [{ label: t('editorial.meta.deliverables'), value: pad(deliverables) }] : []),
                ]}
            />

            <section data-section="services_grid" className="section pt-[clamp(1rem,3vw,2.5rem)]">
                <div className="container-site">
                    <div className="flex items-baseline justify-between gap-6 pb-3">
                        <h2 className="eyebrow text-ink-950">{t('home.contents')}</h2>
                        <p className="eyebrow hidden md:block">{t('editorial.contents_note')}</p>
                    </div>
                    <Stagger as="ol" className="isolate border-t-[1.5px] border-ink-950" gap={0.07}>
                        {services.map((s, i) => (
                            <m.li key={s.id} variants={staggerItem}>
                                <ContentsEntry item={s} index={i} />
                            </m.li>
                        ))}
                    </Stagger>
                    <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                </div>
            </section>

            {/* Matriks layanan × industri: tabel cakupan seperti lampiran laporan */}
            <section data-tone="dark" data-section="industries" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                    <div className="absolute -top-1/3 left-1/3 h-[70vh] w-[70vw] rounded-full bg-saka-500/20 blur-[140px]" />
                </div>
                <div className="container-site section relative z-[2]">
                    <SectionHead chapter={1} label={page.content.industries_title} aside={t('editorial.matrix')} title={page.content.intro_title}>
                        <p>{page.content.intro_text}</p>
                    </SectionHead>

                    <Reveal className="-mx-[var(--spacing-gutter)] overflow-x-auto px-[var(--spacing-gutter)]">
                        <table className="w-full min-w-[20rem] border-collapse text-left">
                            <caption className="sr-only">{t('editorial.matrix')}</caption>
                            <thead>
                                <tr className="border-y-[1.5px] border-paper-100 align-bottom">
                                    <th scope="col" className="py-4 pr-4 font-mono text-[0.68rem] font-medium tracking-[0.12em] text-paper-100/70 uppercase">
                                        {t('common.industry')}
                                    </th>
                                    {services.map((s, i) => (
                                        <th key={s.id} scope="col" className="w-[2.25rem] px-1 py-4 text-center md:w-auto md:px-3">
                                            <span className="serif-italic block text-[1.35rem] leading-none text-lime-300" aria-hidden="true">
                                                {roman(i + 1)}
                                            </span>
                                            <span className="sr-only md:not-sr-only md:mt-2 md:block md:text-[0.72rem] md:leading-snug md:font-normal md:text-paper-100/70">{s.title}</span>
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {industries.map((ind) => (
                                    <tr key={ind} className="border-b border-paper-100/[0.12] transition-colors hover:bg-paper-100/[0.04]">
                                        <th scope="row" className="py-4 pr-4 text-[0.95rem] font-normal md:text-base">
                                            {ind}
                                        </th>
                                        {services.map((s) => {
                                            const on = s.industries.includes(ind);

                                            return (
                                                <td key={s.id} className="px-1 py-4 text-center md:px-3">
                                                    <span aria-hidden="true" className={cn('mx-auto block h-2.5 w-2.5 rounded-full', on ? 'bg-lime-400' : 'border border-paper-100/25')} />
                                                    <span className="sr-only">{on ? t('editorial.served') : t('editorial.not_served')}</span>
                                                </td>
                                            );
                                        })}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                        <span aria-hidden="true" className="rule-double mt-px block text-paper-100/50" />
                        <p className="mt-4 flex items-center gap-2.5 font-mono text-[0.68rem] tracking-[0.1em] text-paper-100/60 uppercase">
                            <span aria-hidden="true" className="h-2.5 w-2.5 rounded-full bg-lime-400" />
                            {t('editorial.served')}
                        </p>
                        <ol aria-hidden="true" className="mt-8 grid gap-2 border-t border-paper-100/[0.12] pt-6 text-[0.9rem] text-paper-100/80 md:hidden">
                            {services.map((s, i) => (
                                <li key={s.id} className="flex gap-3">
                                    <span className="serif-italic w-8 shrink-0 text-lime-300">{roman(i + 1)}</span>
                                    {s.title}
                                </li>
                            ))}
                        </ol>
                    </Reveal>
                </div>
            </section>

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="services_cta" />
        </>
    );
}

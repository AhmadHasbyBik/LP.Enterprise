import { Link } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight, Check } from 'lucide-react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { DarkPanel } from '@/components/sections/arus';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { PageData, ServiceCard } from '@/types';

type Variant = 'feature' | 'violet' | 'media' | 'plain';

const variantOf = (i: number): Variant => (i === 0 ? 'feature' : i === 1 ? 'violet' : i === 2 ? 'media' : 'plain');

const spanOf: Record<Variant, string> = {
    feature: 'md:col-span-2 lg:col-span-7 lg:row-span-2',
    violet: 'lg:col-span-5',
    media: 'lg:col-span-5',
    plain: 'lg:col-span-4',
};

/** Satu ubin bento layanan. Varian bergantian agar grid terasa seperti dasbor, bukan deret kartu seragam. */
function ServiceBento({ item, index, total }: { item: ServiceCard; index: number; total: number }) {
    const t = useT();
    const v = variantOf(index);
    const dark = v === 'feature' || v === 'violet';
    const code = `${String(index + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;

    return (
        <Link
            href={item.url}
            id={`layanan-${item.id}`}
            data-tone={dark ? 'dark' : undefined}
            className={cn(
                'spotlight group relative flex h-full scroll-mt-28 flex-col overflow-hidden rounded-[var(--radius-2xl)] ring-1 transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1.5',
                v === 'feature' && 'min-h-[30rem] bg-ink-950 text-paper-100 shadow-[0_40px_90px_-40px_rgb(84_41_196/0.7)] ring-paper-100/10 lg:min-h-[44rem]',
                v === 'violet' && 'bg-violet-700 text-paper-50 shadow-[0_30px_70px_-35px_rgb(71_33_166/0.8)] ring-paper-100/10',
                (v === 'media' || v === 'plain') && 'bg-paper-50 text-ink-950 shadow-e2 ring-ink-950/[0.06] hover:shadow-e4',
            )}
        >
            {v === 'feature' && (
                <>
                    <Picture image={item.image} seed={item.id + 5} sizes="(min-width:1024px) 55vw, 92vw" priority className="absolute inset-0" imgClassName="transition-transform duration-[1.6s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]" alt={item.title} />
                    <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/55 to-ink-950/0" />
                </>
            )}
            {v === 'violet' && (
                <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                    <div className="aurora absolute -top-1/3 -right-1/4 h-[90%] w-[70%] rounded-full bg-violet-400/40 blur-[90px]" />
                    <svg viewBox="0 0 400 200" preserveAspectRatio="none" className="absolute inset-x-0 bottom-0 h-1/2 w-full opacity-40" fill="none">
                        <path d="M-10 170 C 90 160, 140 60, 240 80 S 380 30, 420 20" stroke="#ffca1f" strokeWidth="1.5" strokeDasharray="6 8" vectorEffect="non-scaling-stroke" />
                    </svg>
                </div>
            )}
            {v === 'media' && (
                <div className="relative m-2.5 mb-0 overflow-hidden rounded-[calc(var(--radius-2xl)-0.5rem)]">
                    <Picture image={item.image} seed={item.id + 5} sizes="(min-width:1024px) 40vw, 92vw" className="aspect-[16/7]" imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]" alt={item.title} />
                </div>
            )}

            <div className={cn('relative z-[2] flex flex-1 flex-col p-6 md:p-8', v === 'feature' && 'justify-end lg:p-10')}>
                <div className={cn('flex items-start justify-between gap-4', v === 'feature' && 'mb-auto pb-16 md:absolute md:inset-x-8 md:top-8 md:pb-0 lg:inset-x-10 lg:top-10')}>
                    <span className={cn('grid h-12 w-12 place-items-center rounded-2xl transition-colors duration-500', dark ? 'bg-cargo-400 text-ink-950 shadow-[0_12px_30px_-10px_rgb(255_202_31/0.6)]' : 'bg-violet-50 text-violet-700 group-hover:bg-cargo-400 group-hover:text-ink-950')}>
                        <DynamicIcon name={item.icon} className="h-5 w-5" />
                    </span>
                    <span aria-hidden="true" className={cn('num rounded-full px-3 py-1.5 text-[0.68rem]', dark ? 'bg-ink-950/50 text-paper-100/80 ring-1 ring-paper-100/15 backdrop-blur-md' : 'bg-ink-950/[0.05] text-stone-600')}>
                        {code}
                    </span>
                </div>

                <div className={cn(v === 'feature' ? 'max-w-[36rem]' : v === 'plain' ? 'mt-10' : 'mt-8')}>
                    <h2 className={cn('font-display font-semibold tracking-tight text-balance', v === 'feature' ? 'text-[clamp(2rem,1.2rem+2.4vw,3.4rem)] leading-[1]' : 'text-heading-lg leading-[1.08]')} style={{ fontStretch: '90%' }}>
                        {item.title}
                    </h2>
                    <p className={cn('mt-4', dark ? 'text-paper-100/75' : 'text-stone-600', v === 'plain' && 'line-clamp-4')}>{item.excerpt}</p>
                </div>

                {item.deliverables && item.deliverables.length > 0 && v !== 'plain' && (
                    <ul className={cn('mt-6 grid gap-2 text-sm', v === 'feature' && 'sm:grid-cols-2')}>
                        {item.deliverables.slice(0, v === 'feature' ? 4 : 3).map((d) => (
                            <li key={d} className="flex items-start gap-2.5">
                                <span aria-hidden="true" className={cn('mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full', dark ? 'bg-cargo-400 text-ink-950' : 'bg-violet-600 text-paper-50')}>
                                    <Check className="h-2.5 w-2.5" strokeWidth={3} />
                                </span>
                                <span className={dark ? 'text-paper-100/85' : ''}>{d}</span>
                            </li>
                        ))}
                    </ul>
                )}

                <div className={cn('flex flex-wrap items-center justify-between gap-4 pt-7', v !== 'feature' && 'mt-auto')}>
                    {item.industries.length > 0 && (
                        <ul className="flex min-w-0 flex-1 flex-wrap gap-1.5">
                            {item.industries.slice(0, v === 'feature' ? 4 : 2).map((ind) => (
                                <li key={ind} className={cn('rounded-full px-3 py-1 text-xs', dark ? 'bg-paper-100/[0.1] text-paper-100/85 ring-1 ring-paper-100/12' : 'bg-ink-950/[0.05] text-stone-700')}>
                                    {ind}
                                </li>
                            ))}
                        </ul>
                    )}
                    <span className={cn('inline-flex h-11 shrink-0 items-center gap-3 rounded-full pr-1.5 pl-5 text-sm font-medium transition-colors duration-300', dark ? 'bg-paper-100 text-ink-950 group-hover:bg-cargo-400' : 'bg-ink-950 text-paper-100 group-hover:bg-violet-700')}>
                        {t('common.learn_more')}
                        <span aria-hidden="true" className={cn('grid h-8 w-8 place-items-center rounded-full', dark ? 'bg-ink-950 text-paper-100' : 'bg-paper-100/15')}>
                            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
                        </span>
                    </span>
                </div>
            </div>
        </Link>
    );
}

export default function ServicesIndex({ page, services }: { page: PageData<{ intro_title: string; intro_text: string; industries_title: string }>; services: ServiceCard[] }) {
    const t = useT();
    const industries = Array.from(new Set(services.flatMap((s) => s.industries)));
    const served = (ind: string) => services.filter((s) => s.industries.includes(ind)).length;

    return (
        <>
            <PageHero eyebrow={t('home.services_count', { n: services.length })} title={page.title} lead={page.subtitle}>
                {/* Pemilih moda: lompat ke ubin layanan */}
                <nav aria-label={t('home.service_tabs')} className="mx-auto max-w-[56rem]">
                    <ul className="flex flex-wrap justify-center gap-2">
                        {services.map((s) => (
                            <li key={s.id}>
                                <a href={`#layanan-${s.id}`} className="group inline-flex h-11 items-center gap-2.5 rounded-full bg-paper-100/[0.06] py-1 pr-4 pl-1 text-sm text-paper-100/85 ring-1 ring-paper-100/12 backdrop-blur transition-colors duration-300 hover:bg-paper-100 hover:text-ink-950">
                                    <span className="grid h-9 w-9 place-items-center rounded-full bg-paper-100/[0.08] transition-colors duration-300 group-hover:bg-cargo-400">
                                        <DynamicIcon name={s.icon} className="h-4 w-4" />
                                    </span>
                                    {s.title}
                                </a>
                            </li>
                        ))}
                    </ul>
                </nav>
            </PageHero>

            <section data-section="services_grid" className="py-[var(--spacing-section-sm)]">
                <Stagger className="container-site grid gap-4 md:grid-cols-2 lg:grid-cols-12 lg:gap-5">
                    {services.map((s, i) => (
                        <m.div key={s.id} variants={staggerItem} className={spanOf[variantOf(i)]}>
                            <ServiceBento item={s} index={i} total={services.length} />
                        </m.div>
                    ))}
                </Stagger>
            </section>

            {industries.length > 0 && (
                <DarkPanel section="industries">
                    <div className="grid gap-12 lg:grid-cols-12 lg:items-start">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+3rem)] lg:col-span-4">
                            <p className="eyebrow eyebrow-dot mb-6">{page.content.industries_title}</p>
                            <SplitReveal text={page.content.intro_title} className="display text-display-md text-balance" />
                            <Reveal delay={0.15} y={14}>
                                <p className="mt-6 max-w-[46ch] text-paper-100/70">{page.content.intro_text}</p>
                            </Reveal>
                        </div>
                        <Stagger as="ul" gap={0.025} className="flex flex-wrap gap-2 lg:col-span-7 lg:col-start-6">
                            {industries.map((ind, i) => (
                                <m.li key={ind} variants={staggerItem} className="flex items-center gap-2.5 rounded-full bg-paper-100/[0.05] py-1.5 pr-1.5 pl-3.5 text-[0.9rem] ring-1 ring-paper-100/10 transition-colors duration-300 hover:bg-paper-100/[0.1]">
                                    <span aria-hidden="true" className={cn('h-2 w-2 shrink-0 rounded-full', served(ind) > 1 ? 'bg-cargo-400 shadow-[0_0_10px_rgb(255_202_31/0.7)]' : i % 2 ? 'bg-violet-300' : 'bg-violet-400')} />
                                    {ind}
                                    <span className="num grid h-6 min-w-6 place-items-center rounded-full bg-paper-100/[0.08] px-1.5 text-[0.6rem] text-paper-100/70" title={t('services.served_by', { n: served(ind) })}>
                                        <span aria-hidden="true">{served(ind)}</span>
                                        <span className="sr-only">{t('services.served_by', { n: served(ind) })}</span>
                                    </span>
                                </m.li>
                            ))}
                        </Stagger>
                    </div>
                </DarkPanel>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="services_cta" />
        </>
    );
}

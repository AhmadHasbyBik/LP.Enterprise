import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ArrowLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { sheetCode } from '@/lib/drawing';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { ServiceCard, SharedProps } from '@/types';
import { CornerTicks, SheetLabel } from './sheet-label';

type Variant = 'feature' | 'wide' | 'standard';

/** Pola bento 6 sel (berulang untuk layanan ke-7 dst.): satu sel utama tinggi, dua sel lebar, tiga sel standar. */
const PATTERN: { variant: Variant; cls: string }[] = [
    { variant: 'feature', cls: 'md:col-span-2 lg:col-span-7 lg:row-span-2' },
    { variant: 'wide', cls: 'lg:col-span-5' },
    { variant: 'wide', cls: 'lg:col-span-5' },
    { variant: 'standard', cls: 'lg:col-span-4' },
    { variant: 'standard', cls: 'lg:col-span-4' },
    { variant: 'standard', cls: 'lg:col-span-4' },
];

function Code({ index, className }: { index: number; className?: string }) {
    return <span className={cn('font-mono text-[0.66rem] tracking-[0.14em] uppercase', className)}>{sheetCode(`LY—${String(index + 1).padStart(2, '0')}`)}</span>;
}

function ArrowBox({ className }: { className?: string }) {
    return (
        <span className={cn('grid h-11 w-11 shrink-0 place-items-center bg-ink-950 text-paper-50 transition-colors duration-500 group-hover:bg-signal-500 group-hover:text-ink-950', className)}>
            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
        </span>
    );
}

/** Sel layanan dalam bento: tepi tajam, kode lembar, ikon, dan keterangan industri bergaya label teknik. */
export function ServiceTile({ item, index, variant = 'standard' }: { item: ServiceCard; index: number; variant?: Variant }) {
    if (variant === 'feature') {
        return (
            <Link href={item.url} className="group relative flex h-full min-h-[30rem] flex-col justify-end overflow-hidden bg-ink-950 text-paper-50 lg:min-h-[38rem]">
                <Picture
                    image={item.image}
                    seed={item.id + 5}
                    sizes="(min-width:1024px) 56vw, 92vw"
                    className="absolute inset-0"
                    imgClassName="transition-transform duration-[1.4s] ease-[var(--ease-brand-out)] group-hover:scale-[1.05]"
                    alt={item.title}
                />
                <span aria-hidden="true" className="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/55 to-ink-950/0" />
                <CornerTicks className="m-4 text-signal-400 opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
                <div className="absolute top-0 right-0 left-0 flex items-center justify-between p-5 md:p-6">
                    <Code index={index} className="bg-ink-950/75 px-2.5 py-1.5 text-paper-50 backdrop-blur" />
                    <span className="grid h-11 w-11 place-items-center bg-paper-50 text-steel-700">
                        <DynamicIcon name={item.icon} className="h-5 w-5" />
                    </span>
                </div>
                <div className="relative p-6 md:p-9">
                    <h3 className="display text-display-md">{item.title}</h3>
                    <p className="mt-4 max-w-[46ch] text-paper-100/75">{item.excerpt}</p>
                    <div className="mt-7 flex items-end justify-between gap-6 border-t border-paper-100/20 pt-5">
                        {item.industries.length > 0 ? (
                            <ul className="flex flex-wrap gap-x-4 gap-y-1 font-mono text-[0.68rem] tracking-[0.1em] text-paper-100/70 uppercase">
                                {item.industries.slice(0, 4).map((ind) => (
                                    <li key={ind} className="flex items-center gap-2">
                                        <span aria-hidden="true" className="h-1.5 w-1.5 bg-signal-400" />
                                        {ind}
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            <span />
                        )}
                        <ArrowBox className="bg-paper-50 text-ink-950" />
                    </div>
                </div>
            </Link>
        );
    }

    const wide = variant === 'wide';

    return (
        <Link href={item.url} className={cn('group relative flex h-full overflow-hidden bg-paper-50 ring-1 ring-ink-950/10 transition-shadow duration-500 hover:shadow-e3', wide ? 'flex-col sm:flex-row' : 'flex-col')}>
            <div className={cn('relative overflow-hidden', wide ? 'aspect-[16/10] sm:aspect-auto sm:w-[46%] sm:shrink-0' : 'aspect-[16/9]')}>
                <Picture
                    image={item.image}
                    seed={item.id + 5}
                    sizes={wide ? '(min-width:1024px) 20vw, (min-width:640px) 40vw, 92vw' : '(min-width:1024px) 30vw, (min-width:768px) 46vw, 92vw'}
                    className="absolute inset-0"
                    imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.06]"
                    alt={item.title}
                />
                <Code index={index} className="absolute top-3 left-3 bg-ink-950/75 px-2 py-1 text-paper-50 backdrop-blur" />
            </div>
            <div className="relative flex min-w-0 flex-1 flex-col p-6">
                <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-0 bg-signal-500 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-full" />
                <div className="flex items-start justify-between gap-4">
                    <span className="grid h-9 w-9 place-items-center bg-steel-50 text-steel-700">
                        <DynamicIcon name={item.icon} className="h-[18px] w-[18px]" />
                    </span>
                    <ArrowBox className="h-9 w-9" />
                </div>
                <h3 className="mt-5 font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '80%' }}>
                    {item.title}
                </h3>
                <p className="mt-2 line-clamp-2 text-[0.9375rem] text-[var(--site-muted)]">{item.excerpt}</p>
                {item.industries.length > 0 && (
                    <p className="mt-auto truncate border-t border-dashed border-ink-950/15 pt-4 font-mono text-[0.64rem] tracking-[0.1em] text-stone-600 uppercase">
                        <span className="mr-2 text-signal-600">▲</span>
                        {item.industries.slice(0, 3).join(' · ')}
                    </p>
                )}
            </div>
        </Link>
    );
}

export function ServicesGrid({ eyebrow, title, text, services }: { eyebrow: string; title: string; text: string; services: ServiceCard[] }) {
    const { nav } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-section="services" className="section relative border-t hairline bg-paper-200/70">
            <div aria-hidden="true" className="grid-lines pointer-events-none absolute inset-0 opacity-50 [mask-image:linear-gradient(to_bottom,#000,transparent_45%)]" />
            <div className="container-site relative">
                <SheetLabel index={3} label={eyebrow} />
                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] mb-12 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <SplitReveal text={title} className="display text-display-lg" />
                    </div>
                    <Reveal delay={0.1} className="lg:col-span-4 lg:col-start-9">
                        <p className="text-[var(--site-muted)]">{text}</p>
                        <div className="mt-6 flex items-center justify-between gap-4 border-t border-ink-950/15 pt-4">
                            <span className="font-mono text-[0.68rem] tracking-[0.14em] text-stone-600 uppercase">
                                {t('home.services_count', {
                                    n: services.length,
                                })}
                            </span>
                            <ArrowLink href={nav.routes['services.index']}>{t('nav.all_services')}</ArrowLink>
                        </div>
                    </Reveal>
                </div>
                <Stagger className="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-12 lg:gap-4" gap={0.06}>
                    {services.map((s, i) => {
                        const p = PATTERN[i % PATTERN.length];

                        return (
                            <m.div key={s.id} variants={staggerItem} className={cn(p.cls, i >= PATTERN.length && 'lg:col-span-4')}>
                                <ServiceTile item={s} index={i} variant={i >= PATTERN.length ? 'standard' : p.variant} />
                            </m.div>
                        );
                    })}
                </Stagger>
            </div>
        </section>
    );
}

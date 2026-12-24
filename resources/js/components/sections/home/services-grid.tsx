import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ArrowLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import type { ServiceCard, SharedProps } from '@/types';

/** Kartu layanan bergambar: foto/ilustrasi, ikon, ringkasan, dan industri yang dilayani. */
export function ServiceTile({ item, index }: { item: ServiceCard; index: number }) {
    return (
        <Link
            href={item.url}
            className="spotlight group relative flex h-full flex-col overflow-hidden rounded-[var(--radius-2xl)] bg-paper-50 shadow-e1 ring-1 ring-ink-950/[0.06] transition-[transform,box-shadow] duration-500 ease-[var(--ease-brand-out)] hover:-translate-y-1.5 hover:shadow-e4"
        >
            <div className="relative overflow-hidden">
                <Picture image={item.image} seed={item.id + 5} sizes="(min-width:1024px) 30vw, (min-width:768px) 46vw, 92vw" className="aspect-[16/10]" imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.06]" alt={item.title} />
                <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/35 via-transparent to-transparent" />
                <span className="absolute top-4 left-4 grid h-11 w-11 place-items-center rounded-full bg-paper-50/95 text-steel-700 shadow-e2 backdrop-blur">
                    <DynamicIcon name={item.icon} className="h-5 w-5" />
                </span>
                <span className="num absolute top-4 right-4 rounded-full bg-ink-950/70 px-2.5 py-1 text-[0.7rem] text-paper-50 backdrop-blur">{String(index + 1).padStart(2, '0')}</span>
            </div>
            <div className="flex flex-1 flex-col p-6 md:p-7">
                <div className="flex items-start justify-between gap-4">
                    <h3 className="font-display text-heading-lg font-semibold tracking-tight" style={{ fontStretch: '82%' }}>
                        {item.title}
                    </h3>
                    <span className="mt-1 grid h-10 w-10 shrink-0 place-items-center rounded-full bg-paper-100 transition-colors duration-500 group-hover:bg-signal-400">
                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                    </span>
                </div>
                <p className="mt-3 line-clamp-3 text-[var(--site-muted)]">{item.excerpt}</p>
                {item.industries.length > 0 && (
                    <ul className="mt-auto flex flex-wrap gap-1.5 pt-6">
                        {item.industries.slice(0, 3).map((ind) => (
                            <li key={ind} className="rounded-full bg-paper-100 px-3 py-1 text-xs text-stone-700">
                                {ind}
                            </li>
                        ))}
                    </ul>
                )}
            </div>
        </Link>
    );
}

export function ServicesGrid({ eyebrow, title, text, services }: { eyebrow: string; title: string; text: string; services: ServiceCard[] }) {
    const { nav } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <section data-section="services" className="section relative bg-paper-200/60">
            <div className="container-site">
                <div className="mb-14 grid gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                        <SplitReveal text={title} className="display text-display-lg" />
                    </div>
                    <div className="lg:col-span-4 lg:col-start-9">
                        <p className="text-[var(--site-muted)]">{text}</p>
                        <ArrowLink href={nav.routes['services.index']} className="mt-5">
                            {t('nav.all_services')}
                        </ArrowLink>
                    </div>
                </div>
                <Stagger className="grid gap-5 md:grid-cols-2 lg:grid-cols-3" gap={0.06}>
                    {services.map((s, i) => (
                        <m.div key={s.id} variants={staggerItem}>
                            <ServiceTile item={s} index={i} />
                        </m.div>
                    ))}
                </Stagger>
            </div>
        </section>
    );
}

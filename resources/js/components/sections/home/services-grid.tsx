import { Link, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { useState } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { Chapter } from '@/components/sections/home/chapter';
import { ArrowLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { ServiceCard, SharedProps } from '@/types';

const pad = (n: number) => String(n).padStart(2, '0');

/** Satu baris daftar isi: nomor, judul serif, ringkasan, industri, panah. */
function IndexRow({ item, index, active, onActive }: { item: ServiceCard; index: number; active: boolean; onActive: (i: number) => void }) {
    return (
        <Link
            href={item.url}
            onPointerEnter={() => onActive(index)}
            onFocus={() => onActive(index)}
            className="group relative grid grid-cols-[2.25rem_1fr_auto] items-start gap-x-4 border-b hairline py-7 focus-visible:outline-offset-[-2px] md:grid-cols-[3.5rem_1fr_auto] md:gap-x-6 md:py-8"
        >
            {/* Sapuan latar saat aktif */}
            <span aria-hidden="true" className={cn('absolute inset-y-0 -right-4 -left-4 -z-10 origin-left rounded-[4px] bg-paper-50 transition-transform duration-700 ease-[var(--ease-saka-out)] md:-right-6 md:-left-6', 'scale-x-0', active && 'lg:scale-x-100')} />
            <span aria-hidden="true" className={cn('absolute top-0 left-0 h-[2px] w-full origin-left scale-x-0 bg-lime-500 transition-transform duration-700 ease-[var(--ease-saka-out)]', active && 'lg:scale-x-100')} />

            <span className={cn('num pt-[0.55em] text-[0.8rem] transition-colors duration-500', active ? 'text-stone-600 lg:text-[var(--site-accent-text)]' : 'text-stone-600')}>{pad(index + 1)}</span>
            <div className="min-w-0">
                <h3 className={cn('serif-display text-[clamp(1.6rem,1.1rem+1.6vw,2.6rem)] leading-[1.05] tracking-[-0.03em] transition-transform duration-700 ease-[var(--ease-saka-out)]', active && 'lg:translate-x-2')}>{item.title}</h3>
                <p className="mt-3 line-clamp-2 max-w-[54ch] text-[0.975rem] text-[var(--site-muted)]">{item.excerpt}</p>
                {item.industries.length > 0 && (
                    <p className="mt-3 flex items-center gap-2 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">
                        <DynamicIcon name={item.icon} className="h-3.5 w-3.5 text-[var(--site-accent-text)]" />
                        <span className="truncate">{item.industries.slice(0, 3).join(' · ')}</span>
                    </p>
                )}
            </div>
            <span className={cn('mt-1 grid h-11 w-11 place-items-center rounded-full border transition-colors duration-500', 'hairline text-ink-950', active && 'lg:border-transparent lg:bg-ink-950 lg:text-lime-300')}>
                <ArrowUpRight className={cn('h-4 w-4 transition-transform duration-500', active && 'lg:rotate-45')} aria-hidden="true" />
            </span>
        </Link>
    );
}

/** Pelat gambar sticky: berganti mengikuti baris yang disorot/difokus, dengan keterangan "Gb. 0X". */
function Plate({ services, active }: { services: ServiceCard[]; active: number }) {
    const { reduced } = useMotion();
    const t = useT();
    const item = services[active];

    if (!item) {
        return null;
    }

    return (
        <figure className="lg:sticky lg:top-[calc(var(--header-h)+2.5rem)]">
            <div className="relative aspect-[4/5] overflow-hidden rounded-[6px] bg-paper-200 shadow-e3 ring-1 ring-ink-950/[0.06]">
                <AnimatePresence initial={false} mode="sync">
                    <m.div
                        key={item.id}
                        className="absolute inset-0"
                        initial={reduced ? false : { clipPath: 'inset(0 0 100% 0)' }}
                        animate={{ clipPath: 'inset(0 0 0% 0)' }}
                        exit={reduced ? undefined : { opacity: 0 }}
                        transition={{ duration: 0.9, ease: ease.out }}
                    >
                        <Picture image={item.image} seed={item.id + 5} sizes="36vw" className="h-full w-full" imgClassName="scale-[1.02]" alt={item.title} />
                    </m.div>
                </AnimatePresence>
                <span className="num absolute top-4 left-4 z-[2] rounded-full bg-paper-50/95 px-3 py-1 text-[0.7rem] text-ink-950 shadow-e1 backdrop-blur">
                    {pad(active + 1)} / {pad(services.length)}
                </span>
            </div>
            <figcaption className="mt-4 flex items-baseline justify-between gap-4 border-t hairline pt-3 font-mono text-[0.7rem] tracking-[0.1em] text-stone-600 uppercase">
                <span>
                    {t('home.figure')} {pad(active + 1)} — <span className="text-ink-950">{item.title}</span>
                </span>
            </figcaption>
        </figure>
    );
}

/**
 * Layanan sebagai daftar isi laporan: baris bernomor dengan judul serif; di desktop, pelat gambar
 * sticky di kiri berganti mengikuti baris yang disorot atau difokus (keyboard ikut terlayani).
 */
export function ServicesGrid({ chapter, eyebrow, title, text, services }: { chapter?: number; eyebrow: string; title: string; text: string; services: ServiceCard[] }) {
    const { nav } = usePage<SharedProps>().props;
    const t = useT();
    const [active, setActive] = useState(0);

    return (
        <section data-section="services" className="section relative bg-paper-200/55">
            <div className="container-site">
                <Chapter number={chapter} label={eyebrow} aside={t('home.contents')} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] mb-[clamp(3rem,6vw,5.5rem)] grid gap-8 lg:grid-cols-12 lg:items-end">
                    <div className="lg:col-span-7">
                        <SplitReveal text={title} className="serif-display text-[clamp(2.4rem,1.4rem+3.6vw,5.25rem)] leading-[1] tracking-[-0.04em]" />
                    </div>
                    <Reveal delay={0.1} className="lg:col-span-4 lg:col-start-9">
                        <p className="text-[var(--site-muted)]">{text}</p>
                        <ArrowLink href={nav.routes['services.index']} className="mt-5">
                            {t('nav.all_services')}
                        </ArrowLink>
                    </Reveal>
                </div>

                <div className="grid gap-x-16 gap-y-10 lg:grid-cols-12">
                    <div className="hidden lg:col-span-5 lg:block">
                        <Plate services={services} active={active} />
                    </div>
                    <Stagger as="ol" className="isolate border-t-[1.5px] border-ink-950 lg:col-span-7" gap={0.06}>
                        {services.map((s, i) => (
                            <m.li key={s.id} variants={staggerItem}>
                                <IndexRow item={s} index={i} active={i === active} onActive={setActive} />
                            </m.li>
                        ))}
                    </Stagger>
                </div>
            </div>
        </section>
    );
}

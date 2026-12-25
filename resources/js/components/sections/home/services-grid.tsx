import { Link, usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowUpRight } from 'lucide-react';
import { useRef, useState } from 'react';
import type { KeyboardEvent } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { ArrowLink } from '@/components/ui/button';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { ServiceCard, SharedProps } from '@/types';

/** Panel satu moda layanan: visual besar + kartu kaca berisi ringkasan dan industri. */
function ModePanel({ item, index, total, active }: { item: ServiceCard; index: number; total: number; active: boolean }) {
    const { reduced } = useMotion();
    const t = useT();

    return (
        <div id={`svc-panel-${item.id}`} role="tabpanel" aria-labelledby={`svc-tab-${item.id}`} hidden={!active} className="[grid-area:1/1]">
            {/* key: konten dipasang ulang saat tab aktif, sehingga animasi masuk diputar lagi. */}
            <div key={active ? 'on' : 'off'} className="group relative grid overflow-hidden rounded-[var(--radius-2xl)] bg-ink-900 ring-1 ring-paper-100/10 lg:min-h-[36rem]">
                <m.div className="relative lg:absolute lg:inset-0" initial={reduced ? false : { opacity: 0, scale: 1.06 }} animate={{ opacity: 1, scale: 1 }} transition={{ duration: 1.1, ease: ease.out }}>
                    <Picture
                        image={item.image}
                        seed={item.id + 5}
                        sizes="(min-width:1024px) 62vw, 92vw"
                        className="aspect-[4/3] sm:aspect-[16/9] lg:aspect-auto lg:h-full"
                        imgClassName="transition-transform duration-[1.6s] ease-[var(--ease-brand-out)] group-hover:scale-[1.04]"
                        alt={item.title}
                    />
                    <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/80 via-ink-950/10 to-transparent lg:bg-gradient-to-tr lg:from-ink-950/90 lg:via-ink-950/30" />
                </m.div>

                {/* Nomor & ikon di pojok visual */}
                <span aria-hidden="true" className="num absolute top-4 right-4 z-[2] rounded-full bg-ink-950/60 px-3 py-1.5 text-[0.7rem] text-paper-50 ring-1 ring-paper-100/15 backdrop-blur-md md:top-6 md:right-6">
                    {String(index + 1).padStart(2, '0')} / {String(total).padStart(2, '0')}
                </span>

                <m.div
                    className="relative z-[2] p-2.5 sm:p-6 lg:absolute lg:bottom-0 lg:left-0 lg:w-[min(34rem,72%)] lg:p-8"
                    initial={reduced ? false : { opacity: 0, y: 24 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ duration: 0.9, ease: ease.out, delay: 0.12 }}
                >
                    <div className="rounded-[var(--radius-xl)] bg-ink-950/55 p-5 ring-1 ring-paper-100/12 backdrop-blur-xl sm:p-6 md:p-8">
                        <span className="grid h-12 w-12 place-items-center rounded-2xl bg-cargo-400 text-ink-950 shadow-[0_12px_30px_-10px_rgb(255_202_31/0.6)]">
                            <DynamicIcon name={item.icon} className="h-5 w-5" />
                        </span>
                        <h3 className="mt-6 font-display text-heading-lg font-semibold tracking-tight text-paper-50" style={{ fontStretch: '92%' }}>
                            {item.title}
                        </h3>
                        <p className="mt-3 text-paper-100/70">{item.excerpt}</p>
                        {item.industries.length > 0 && (
                            <ul className="mt-6 flex flex-wrap gap-1.5">
                                {item.industries.slice(0, 4).map((ind) => (
                                    <li key={ind} className="rounded-full bg-paper-100/[0.08] px-3 py-1 text-xs text-paper-100/80 ring-1 ring-paper-100/10">
                                        {ind}
                                    </li>
                                ))}
                            </ul>
                        )}
                        <Link href={item.url} className="btn-shine relative mt-7 inline-flex h-12 items-center gap-3 rounded-full bg-paper-100 pr-2 pl-5 text-sm font-medium text-ink-950 transition-colors duration-300 hover:bg-cargo-400">
                            {t('common.learn_more')}
                            <span className="sr-only">: {item.title}</span>
                            <span aria-hidden="true" className="grid h-8 w-8 place-items-center rounded-full bg-ink-950 text-paper-100">
                                <ArrowUpRight className="h-4 w-4" />
                            </span>
                        </Link>
                    </div>
                </m.div>
            </div>
        </div>
    );
}

/**
 * Layanan sebagai pemilih moda: daftar tab (rel geser di ponsel, kolom di desktop) dan satu
 * panel besar per moda. Semua panel ada di DOM (tersembunyi), sehingga tautan tetap terindeks.
 */
export function ServicesGrid({ eyebrow, title, text, services }: { eyebrow: string; title: string; text: string; services: ServiceCard[] }) {
    const { nav } = usePage<SharedProps>().props;
    const t = useT();
    const [active, setActive] = useState(0);
    const tabs = useRef<(HTMLButtonElement | null)[]>([]);

    const select = (i: number, focus = false) => {
        const next = (i + services.length) % services.length;
        setActive(next);

        if (focus) {
            tabs.current[next]?.focus();
            tabs.current[next]?.scrollIntoView({
                block: 'nearest',
                inline: 'nearest',
            });
        }
    };

    const onKey = (e: KeyboardEvent<HTMLButtonElement>, i: number) => {
        const map: Record<string, number> = {
            ArrowRight: i + 1,
            ArrowDown: i + 1,
            ArrowLeft: i - 1,
            ArrowUp: i - 1,
            Home: 0,
            End: services.length - 1,
        };

        if (e.key in map) {
            e.preventDefault();
            select(map[e.key], true);
        }
    };

    return (
        <section data-section="services" className="relative py-[var(--spacing-section-sm)]">
            <div className="container-site">
                <div data-tone="dark" className="grain relative overflow-hidden rounded-[clamp(1.75rem,3.5vw,3rem)] bg-ink-950 px-5 py-14 text-paper-100 sm:px-8 md:px-12 md:py-20 lg:px-14 lg:py-24">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                        <div className="aurora absolute -top-1/4 -left-[10%] h-[70%] w-[55%] rounded-full bg-violet-600/30 blur-[120px]" />
                        <div className="aurora-slow absolute -right-[10%] -bottom-1/4 h-[60%] w-[45%] rounded-full bg-violet-800/50 blur-[120px]" />
                        <div className="absolute inset-0 opacity-40 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.09)_1px,transparent_1.4px)] [background-size:2rem_2rem] [mask-image:linear-gradient(to_bottom,#000,transparent_60%)]" />
                    </div>

                    <div className="relative z-[2] mb-12 grid gap-8 lg:mb-16 lg:grid-cols-12 lg:items-end">
                        <div className="lg:col-span-7">
                            <p className="eyebrow eyebrow-dot mb-6">{eyebrow}</p>
                            <SplitReveal text={title} className="display text-display-lg" />
                        </div>
                        <div className="lg:col-span-4 lg:col-start-9">
                            <p className="text-paper-100/65">{text}</p>
                            <ArrowLink href={nav.routes['services.index']} className="mt-5">
                                {t('nav.all_services')}
                            </ArrowLink>
                        </div>
                    </div>

                    <Reveal className="relative z-[2] grid gap-5 lg:grid-cols-12 lg:gap-6">
                        <div
                            role="tablist"
                            aria-label={t('home.service_tabs')}
                            aria-orientation="horizontal"
                            className="rail -mx-5 flex snap-x snap-mandatory gap-2 overflow-x-auto px-5 pb-1 sm:-mx-8 sm:px-8 md:-mx-12 md:px-12 lg:col-span-4 lg:mx-0 lg:flex-col lg:gap-2 lg:overflow-visible lg:px-0 lg:pb-0"
                        >
                            {services.map((s, i) => {
                                const on = i === active;

                                return (
                                    <button
                                        key={s.id}
                                        ref={(el) => {
                                            tabs.current[i] = el;
                                        }}
                                        id={`svc-tab-${s.id}`}
                                        type="button"
                                        role="tab"
                                        aria-selected={on}
                                        aria-controls={`svc-panel-${s.id}`}
                                        tabIndex={on ? 0 : -1}
                                        onClick={() => select(i)}
                                        onKeyDown={(e) => onKey(e, i)}
                                        className={cn(
                                            'group/tab relative flex shrink-0 snap-start items-center gap-3 rounded-full py-2 pr-5 pl-2 text-left text-sm whitespace-nowrap ring-1 transition-[background-color,color,box-shadow] duration-500 ease-[var(--ease-brand-out)] lg:w-full lg:rounded-[var(--radius-xl)] lg:py-3.5 lg:pr-5 lg:pl-3.5 lg:text-[0.95rem] lg:whitespace-normal',
                                            on ? 'bg-paper-100 text-ink-950 shadow-[0_20px_40px_-20px_rgb(114_70_232/0.7)] ring-paper-100' : 'bg-paper-100/[0.04] text-paper-100/75 ring-paper-100/10 hover:bg-paper-100/[0.09] hover:text-paper-50',
                                        )}
                                    >
                                        <span
                                            className={cn(
                                                'grid h-9 w-9 shrink-0 place-items-center rounded-full transition-colors duration-500 lg:h-11 lg:w-11 lg:rounded-2xl',
                                                on ? 'bg-cargo-400 text-ink-950' : 'bg-paper-100/[0.07] text-paper-100/80',
                                            )}
                                        >
                                            <DynamicIcon name={s.icon} className="h-4 w-4 lg:h-5 lg:w-5" />
                                        </span>
                                        <span className="font-medium">{s.title}</span>
                                        <span aria-hidden="true" className={cn('num ml-auto hidden text-[0.7rem] lg:block', on ? 'text-violet-600' : 'text-paper-100/35')}>
                                            {String(i + 1).padStart(2, '0')}
                                        </span>
                                    </button>
                                );
                            })}
                        </div>

                        <div className="grid lg:col-span-8">
                            {services.map((s, i) => (
                                <ModePanel key={s.id} item={s} index={i} total={services.length} active={i === active} />
                            ))}
                        </div>
                    </Reveal>
                </div>
            </div>
        </section>
    );
}

import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { useEffect, useState } from 'react';
import { Counter } from '@/components/motion/counter';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { CaseCard, ServiceRow } from '@/components/sections/cards';
import { CtaBand } from '@/components/sections/cta-band';
import { FaqList } from '@/components/sections/faq-list';
import { FeaturedCase } from '@/components/sections/home/cases-showcase';
import { PageHero } from '@/components/sections/page-hero';
import { SectionIntro, SheetFigure, SheetLabel, Tag, code, pad } from '@/components/sections/sheet';
import { DynamicIcon } from '@/components/ui/icon';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { sheetCode } from '@/lib/drawing';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { scrollToTarget } from '@/lib/smooth-scroll';
import { cn } from '@/lib/utils';
import type { CaseCard as CaseCardType, ServiceCard, ServiceDetail, SharedProps } from '@/types';

/** Blok metode kerja: kepala bernomor (seperti pasal method statement) lalu isi. */
function Clause({ index, title, id, children, sheet }: { index: number; title: string; id: string; children: React.ReactNode; sheet: string }) {
    return (
        <section id={id} data-section={id} className="scroll-mt-[calc(var(--header-h)+1.5rem)] border-t border-ink-950/15 py-[clamp(2.5rem,5vw,4.5rem)] first:border-t-0 first:pt-0">
            <SheetLabel index={index} label={title} code={sheet} as="h2" />
            <div className="mt-8">{children}</div>
        </section>
    );
}

/** Rentang (mulai, selesai) per tahap dalam 12 kolom, saling tumpang seperti jadwal nyata. */
function spans(n: number): [number, number][] {
    const seg = 12 / Math.max(n, 1);

    return Array.from({ length: n }, (_, i) => [Math.max(0, i * seg - seg * 0.15), Math.min(12, (i + 1) * seg + (i === n - 1 ? 0 : seg * 0.15))]);
}

export default function ServiceShow({ service, cases, others, preview }: { service: ServiceDetail; cases: CaseCardType[]; others: ServiceCard[]; preview?: boolean }) {
    const t = useT();
    const { nav } = usePage<SharedProps>().props;
    const { reduced, lowEnd } = useMotion();
    const still = reduced || lowEnd;
    const contactHref = `${nav.routes.contact}?service=${service.id}`;
    const sheet = code('LY', service.id);
    const ranges = spans(service.process.length);

    const toc = [
        { id: 'problem', label: t('services.problem') },
        { id: 'approach', label: t('services.approach') },
        service.process.length > 0 ? { id: 'service_process', label: t('services.process') } : null,
        { id: 'outcome', label: t('services.outcome') },
        service.highlights.length > 0 ? { id: 'service_proof', label: t('services.proof') } : null,
    ].filter(Boolean) as { id: string; label: string }[];
    const [active, setActive] = useState(toc[0]?.id);

    useEffect(() => {
        const els = toc.map((x) => document.getElementById(x.id)).filter(Boolean) as HTMLElement[];
        const io = new IntersectionObserver(
            (entries) => {
                const v = entries.filter((e) => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                if (v[0]) {
                    setActive(v[0].target.id);
                }
            },
            { rootMargin: '-20% 0px -65% 0px' },
        );
        els.forEach((el) => io.observe(el));

        return () => io.disconnect();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [service.id]);

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero
                eyebrow={t('nav.services')}
                title={service.title}
                lead={service.excerpt}
                sheet={sheet}
                meta={[
                    { label: t('sheet.service.stages'), value: pad(service.process.length) },
                    { label: t('services.deliverables'), value: pad(service.deliverables.length) },
                    { label: t('services.industries'), value: pad(service.industries.length) },
                    { label: t('sheet.contract'), value: t('sheet.services.contract') },
                ]}
                aside={
                    <Reveal delay={0.4}>
                        <SheetFigure label={t('sheet.photo') + ' 01'} caption={service.title} className="[&_figcaption]:border-paper-100/15 [&_figcaption]:text-paper-100/55">
                            <Picture image={service.image} seed={service.id + 3} sizes="(min-width: 1024px) 38vw, 92vw" priority className="aspect-[4/3]" imgClassName="h-full w-full object-cover" alt={service.title} />
                            <span className="absolute right-3 bottom-3 grid h-11 w-11 place-items-center bg-paper-50 text-steel-700">
                                <DynamicIcon name={service.icon} className="h-5 w-5" />
                            </span>
                        </SheetFigure>
                        {service.industries.length > 0 && (
                            <ul className="mt-4 flex flex-wrap gap-1.5" aria-label={t('services.industries')}>
                                {service.industries.map((ind) => (
                                    <li key={ind}>
                                        <Tag className="border-paper-100/20 text-paper-100/85">{ind}</Tag>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </Reveal>
                }
            />

            {/* Method statement: daftar isi lekat + pasal-pasal */}
            <div className="section section-first">
                <div className="container-site grid grid-cols-1 gap-x-10 lg:grid-cols-12">
                    <aside className="hidden lg:col-span-3 lg:block">
                        <nav aria-label={t('sheet.service.toc')} className="sticky top-[calc(var(--header-h)+1.5rem)]">
                            <p className="border-b-[3px] border-ink-950 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">{t('sheet.service.toc')}</p>
                            <ol className="mt-1">
                                {toc.map((x, i) => (
                                    <li key={x.id}>
                                        <a
                                            href={`#${x.id}`}
                                            onClick={(e) => {
                                                e.preventDefault();
                                                scrollToTarget(`#${x.id}`);
                                                history.replaceState(null, '', `#${x.id}`);
                                            }}
                                            aria-current={active === x.id ? 'location' : undefined}
                                            className={cn('relative flex gap-3 border-b border-ink-950/10 py-3 pl-4 text-sm transition-colors', active === x.id ? 'text-ink-950' : 'text-stone-600 hover:text-ink-950')}
                                        >
                                            <span aria-hidden="true" className={cn('absolute inset-y-2 left-0 w-[3px] transition-colors', active === x.id ? 'bg-signal-500' : 'bg-transparent')} />
                                            <span className="num text-[0.7rem] text-signal-600">{pad(i + 1)}</span>
                                            {x.label}
                                        </a>
                                    </li>
                                ))}
                            </ol>
                            <a href={contactHref} className="group mt-6 flex items-center justify-between gap-3 bg-ink-950 px-4 py-3.5 text-sm font-medium text-paper-50 transition-colors hover:bg-steel-700" data-cta="service_aside" data-cta-location="service_aside">
                                {t('nav.cta')}
                                <span aria-hidden="true" className="transition-transform group-hover:translate-x-1">→</span>
                            </a>
                        </nav>
                    </aside>

                    <div className="lg:col-span-9">
                        <Clause index={1} title={t('services.problem')} id="problem" sheet={`${sheet}.1`}>
                            <RichText html={service.problem} className="max-w-[60ch] [&>p:first-child]:font-display [&>p:first-child]:text-[clamp(1.375rem,1.05rem+0.9vw,1.875rem)] [&>p:first-child]:leading-[1.28] [&>p:first-child]:font-medium [&>p:first-child]:tracking-[-0.01em] [&>p:first-child]:[font-stretch:84%]" />
                        </Clause>

                        <Clause index={2} title={t('services.approach')} id="approach" sheet={`${sheet}.2`}>
                            <RichText html={service.approach} className="max-w-[60ch]" />
                        </Clause>

                        {service.process.length > 0 && (
                            <Clause index={3} title={t('services.process')} id="service_process" sheet={`${sheet}.3`}>
                                <div className="border border-ink-950/15 bg-paper-50">
                                    <div aria-hidden="true" className="hidden grid-cols-12 border-b border-ink-950/15 md:grid">
                                        <span className="col-span-5 px-5 py-3 font-mono text-[0.6rem] tracking-[0.16em] text-stone-600 uppercase">{t('home.schedule.stage')}</span>
                                        <div className="col-span-7 grid grid-cols-12 border-l border-ink-950/15">
                                            {Array.from({ length: 12 }, (_, k) => (
                                                <span key={k} className="num border-l border-ink-950/10 py-3 text-center text-[0.6rem] text-stone-500 first:border-l-0">
                                                    {pad(k + 1)}
                                                </span>
                                            ))}
                                        </div>
                                    </div>
                                    <ol>
                                        {service.process.map((step, i) => {
                                            const [s, e] = ranges[i];

                                            return (
                                                <li key={step.title} className="grid grid-cols-1 border-b border-ink-950/10 last:border-b-0 md:grid-cols-12">
                                                    <div className="px-5 pt-5 md:col-span-5 md:py-5">
                                                        <div className="flex items-baseline gap-3">
                                                            <span className="num text-sm text-signal-600">{pad(i + 1)}</span>
                                                            <h3 className="display text-heading-md uppercase [font-stretch:70%]">{step.title}</h3>
                                                        </div>
                                                        <p className="mt-2 pl-8 text-[0.9rem] leading-relaxed text-[var(--site-muted)]">{step.text}</p>
                                                    </div>
                                                    <div aria-hidden="true" className="relative mx-5 my-5 h-9 md:col-span-7 md:mx-0 md:my-0 md:h-auto md:border-l md:border-ink-950/15">
                                                        <div className="absolute inset-0 hidden grid-cols-12 md:grid">
                                                            {Array.from({ length: 12 }, (_, k) => (
                                                                <span key={k} className="border-l border-dashed border-ink-950/10 first:border-l-0" />
                                                            ))}
                                                        </div>
                                                        <div className="absolute inset-y-0 flex items-center" style={{ left: `${(s / 12) * 100}%`, width: `${((e - s) / 12) * 100}%` }}>
                                                            <m.div
                                                                className="relative h-7 w-full origin-left bg-gradient-to-r from-steel-700 to-steel-500 md:h-8"
                                                                initial={still ? false : { scaleX: 0 }}
                                                                whileInView={{ scaleX: 1 }}
                                                                viewport={{ once: true, amount: 0.8 }}
                                                                transition={{ duration: 0.9, ease: ease.out, delay: 0.1 + i * 0.12 }}
                                                            >
                                                            </m.div>
                                                            <span className="absolute -right-[7px] h-3.5 w-3.5 rotate-45 border-2 border-paper-50 bg-signal-500" />
                                                        </div>
                                                    </div>
                                                </li>
                                            );
                                        })}
                                    </ol>
                                </div>
                                <p className="mt-3 font-mono text-[0.6rem] tracking-[0.14em] text-stone-600 uppercase">{t('sheet.service.schedule_note')}</p>
                            </Clause>
                        )}

                        <Clause index={service.process.length > 0 ? 4 : 3} title={t('services.outcome')} id="outcome" sheet={`${sheet}.4`}>
                            <RichText html={service.outcome} className="max-w-[60ch]" />
                            {service.deliverables.length > 0 && (
                                <div className="mt-10">
                                    <div className="flex items-end justify-between gap-4 border-b-[3px] border-ink-950 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">
                                        <p>{t('services.deliverables')}</p>
                                        <p aria-hidden="true" className="text-stone-600">
                                            {pad(service.deliverables.length)} {t('sheet.items')}
                                        </p>
                                    </div>
                                    <ul className="grid sm:grid-cols-2 sm:gap-x-8">
                                        {service.deliverables.map((d, i) => (
                                            <li key={d} className="flex items-start gap-4 border-b border-ink-950/12 py-3.5">
                                                <span className="num shrink-0 pt-0.5 text-[0.68rem] text-signal-600">{sheetCode(`DOK-${pad(i + 1)}`)}</span>
                                                <span className="flex-1">{d}</span>
                                                <span aria-hidden="true" className="mt-1 grid h-4 w-4 shrink-0 place-items-center border border-ink-950/30 text-[0.6rem] leading-none">
                                                    ✓
                                                </span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            )}
                        </Clause>

                        {service.highlights.length > 0 && (
                            <section id="service_proof" data-section="service_proof" data-tone="steel" className="grain relative scroll-mt-[calc(var(--header-h)+1.5rem)] overflow-hidden bg-steel-800 text-paper-100">
                                <span aria-hidden="true" className="hazard absolute inset-x-0 top-0 z-[3] h-1.5" />
                                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.05)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.05)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                                <div className="relative z-[2] p-6 md:p-10">
                                    <SheetLabel index={service.process.length > 0 ? 5 : 4} label={t('services.proof')} code={`${sheet}.5`} as="h2" />
                                    <dl className="mt-8 grid border-t border-l border-paper-100/15 sm:grid-cols-3">
                                        {service.highlights.map((h, i) => (
                                            <Reveal key={h.label} delay={i * 0.08} className="flex flex-col-reverse justify-end gap-3 border-r border-b border-paper-100/15 p-5 md:p-6">
                                                <dt className="text-sm text-steel-100">{h.label}</dt>
                                                <dd>
                                                    <span aria-hidden="true" className="mb-3 block font-mono text-[0.6rem] tracking-[0.14em] text-signal-300">
                                                        A-{pad(i + 1)}
                                                    </span>
                                                    <Counter value={h.value} decimals={h.decimals} prefix={h.prefix} suffix={h.suffix} className="font-display text-[clamp(2.75rem,1.6rem+3vw,4.5rem)] leading-none font-semibold tracking-[-0.02em] text-paper-50 [font-stretch:70%]" />
                                                </dd>
                                            </Reveal>
                                        ))}
                                    </dl>
                                </div>
                            </section>
                        )}
                    </div>
                </div>
            </div>

            {cases.length > 0 && (
                <section data-section="service_cases" className="section border-t hairline bg-paper-200/60">
                    <div className="container-site">
                        <SectionIntro index={6} label={t('nav.cases')} sheet={`${sheet}.6`} title={t('services.related_cases')} />
                        {cases.length === 1 ? (
                            <Reveal className="mt-12">
                                <FeaturedCase item={cases[0]} />
                            </Reveal>
                        ) : (
                        <Stagger className="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            {cases.map((c, i) => (
                                <m.div key={c.id} variants={staggerItem}>
                                    <CaseCard item={c} index={i} sizes="(min-width:1024px) 30vw, (min-width:768px) 46vw, 92vw" />
                                </m.div>
                            ))}
                        </Stagger>
                        )}
                    </div>
                </section>
            )}

            {service.faqs.length > 0 && (
                <section data-section="service_faq" className="section border-t hairline">
                    <div className="container-site grid grid-cols-1 gap-x-10 gap-y-10 lg:grid-cols-12">
                        <div className="lg:col-span-4">
                            <SheetLabel index={7} label="FAQ" code={`${sheet}.7`} />
                            <h2 className="display mt-8 text-display-md">{t('services.faq')}</h2>
                        </div>
                        <div className="lg:col-span-8">
                            <FaqList faqs={service.faqs} />
                        </div>
                    </div>
                </section>
            )}

            <CtaBand title={t('services.cta_title', { service: service.title.toLowerCase() })} text={t('services.cta_text')} href={contactHref} location="service_cta" />

            {others.length > 0 && (
                <section className="section pt-[var(--spacing-section-sm)]">
                    <div className="container-site">
                        <SheetLabel index={8} label={t('services.others')} code="LY—00" />
                        <div className="mt-8 border-t-[3px] border-ink-950">
                            {others.map((s, i) => (
                                <ServiceRow key={s.id} item={s} index={i} />
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}

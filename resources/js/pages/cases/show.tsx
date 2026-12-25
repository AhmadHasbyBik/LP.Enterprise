import { Link } from '@inertiajs/react';
import { m } from 'framer-motion';
import { ArrowRight } from 'lucide-react';
import { Counter } from '@/components/motion/counter';
import { ImageReveal } from '@/components/motion/image-reveal';
import { useMotion } from '@/components/motion/motion-context';
import { Parallax } from '@/components/motion/parallax';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { CtaBand } from '@/components/sections/cta-band';
import { PageHero } from '@/components/sections/page-hero';
import { ArrowBox, CornerTicks, SheetLabel, code, pad } from '@/components/sections/sheet';
import { ArrowLink } from '@/components/ui/button';
import { Picture } from '@/components/ui/picture';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import type { CaseCard, CaseDetail } from '@/types';

/** Penggaris durasi proyek: jumlah bulan diambil dari teks durasi (mis. "11 bulan"); tanpa angka → tidak tampil. */
function DurationRuler({ duration, year }: { duration: string; year: number | null }) {
    const t = useT();
    const { reduced, lowEnd } = useMotion();
    const n = parseInt(duration.match(/\d+/)?.[0] ?? '', 10);

    if (!n || n > 48 || !/bulan|month/i.test(duration)) {
        return null;
    }

    return (
        <div aria-hidden="true" className="mt-[clamp(2.5rem,5vw,4rem)]">
            <div className="flex items-end justify-between gap-4 border-b-[3px] border-paper-100 pb-3 font-mono text-[0.64rem] tracking-[0.16em] uppercase">
                <p>{t('sheet.case.schedule')}</p>
                <p className="text-paper-100/60">
                    {duration}
                    {year ? ` · ${year}` : ''}
                </p>
            </div>
            <div className="relative mt-4 h-12">
                <div className="absolute inset-0 grid" style={{ gridTemplateColumns: `repeat(${n}, minmax(0, 1fr))` }}>
                    {Array.from({ length: n }, (_, k) => (
                        <span key={k} className="relative border-l border-dashed border-paper-100/15 first:border-l-0">
                            <span className="num absolute -top-0.5 left-1 text-[0.58rem] text-paper-100/45 max-sm:hidden">{pad(k + 1)}</span>
                        </span>
                    ))}
                </div>
                <m.div
                    className="absolute inset-x-0 bottom-0 h-6 origin-left bg-gradient-to-r from-steel-600 to-steel-500"
                    initial={reduced || lowEnd ? false : { scaleX: 0 }}
                    whileInView={{ scaleX: 1 }}
                    viewport={{ once: true, amount: 0.8 }}
                    transition={{ duration: 1.4, ease: ease.out }}
                >
                    <span className="hazard absolute inset-y-0 right-0 w-3" />
                </m.div>
                <span className="absolute right-0 bottom-3 h-3.5 w-3.5 translate-x-1/2 translate-y-1/2 rotate-45 border-2 border-ink-950 bg-signal-400" />
            </div>
        </div>
    );
}

export default function CaseShow({ caseStudy: c, next, preview }: { caseStudy: CaseDetail; next: CaseCard | null; preview?: boolean }) {
    const t = useT();
    const sheet = code('SK', c.id);
    const meta = [
        { label: t('common.client'), value: c.client },
        { label: t('common.industry'), value: c.industry },
        {
            label: t('common.service'),
            value: c.serviceUrl ? (
                <Link href={c.serviceUrl} className="link-underline-static">
                    {c.service}
                </Link>
            ) : (
                c.service
            ),
            raw: c.service,
        },
        { label: t('common.duration'), value: c.duration, raw: c.duration },
        { label: t('common.year'), value: c.year ? String(c.year) : null, raw: c.year },
    ].filter((x) => ('raw' in x ? x.raw : x.value));

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero eyebrow={c.industry} title={c.title} lead={c.summary} sheet={sheet} meta={meta.map(({ label, value }) => ({ label, value }))} />

            {/* Foto utama sebagai lembar foto bertanda sudut */}
            <section className="pt-[var(--spacing-section-sm)]">
                <div className="container-site">
                    <figure>
                        <ImageReveal className="relative aspect-[16/10] md:aspect-[21/9]">
                            <Parallax speed={0.15} className="h-[120%] -translate-y-[8%]">
                                <Picture image={c.image} seed={c.id + 3} priority sizes="100vw" className="h-full" alt={c.title} />
                            </Parallax>
                            <CornerTicks className="m-4 text-paper-50" size="h-5 w-5" />
                        </ImageReveal>
                        <figcaption className="flex items-center gap-4 border-x border-b border-ink-950/15 px-4 py-3 font-mono text-[0.62rem] tracking-[0.14em] text-stone-600 uppercase">
                            <span className="shrink-0 text-signal-600">{t('sheet.photo')} 01</span>
                            <span className="min-w-0 truncate">{c.title}</span>
                            <span className="ml-auto hidden shrink-0 sm:inline">{sheet}</span>
                        </figcaption>
                    </figure>
                </div>
            </section>

            {/* Data kinerja */}
            <section data-tone="dark" data-section="case_results" className="grain relative mt-[var(--spacing-section-sm)] overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                <div aria-hidden="true" className="pointer-events-none absolute -top-1/3 left-1/3 h-[60vh] w-[60vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.28),transparent)]" />
                <div className="container-site section relative z-[2]">
                    <SheetLabel index={1} label={t('cases.results')} code={`${sheet}.1`} as="h2" />
                    <dl className="mt-10 grid border-t border-l border-paper-100/15 md:grid-cols-3">
                        {c.results.map((r, i) => (
                            <Reveal key={r.label} delay={i * 0.1} className="group relative flex flex-col-reverse justify-end gap-5 border-r border-b border-paper-100/15 p-6 md:p-8">
                                <span aria-hidden="true" className="absolute top-0 left-0 h-[3px] w-12 bg-signal-400 transition-[width] duration-700 ease-[var(--ease-brand-out)] group-hover:w-full" />
                                <dt className="max-w-[28ch] text-paper-100/70">{r.label}</dt>
                                <dd>
                                    <span aria-hidden="true" className="mb-5 block font-mono text-[0.62rem] tracking-[0.14em] text-signal-300">
                                        R-{pad(i + 1)} / {pad(c.results.length)}
                                    </span>
                                    <Counter value={r.value} decimals={r.decimals} prefix={r.prefix} suffix={r.suffix} className="font-display text-[clamp(3.25rem,2rem+4vw,6.5rem)] leading-[0.85] font-semibold tracking-[-0.03em] text-paper-50 [font-stretch:66%]" />
                                </dd>
                            </Reveal>
                        ))}
                    </dl>
                    <DurationRuler duration={c.duration} year={c.year} />
                </div>
            </section>

            {/* Tantangan → solusi */}
            <section className="section">
                <div className="container-site">
                    <SheetLabel index={2} label={`${t('cases.challenge')} → ${t('cases.solution')}`} code={`${sheet}.2`} />
                    <div className="mt-10 grid grid-cols-1 border-t-[3px] border-ink-950 lg:grid-cols-[1fr_auto_1fr]">
                        <div className="pt-8 lg:pr-10">
                            <h2 className="flex items-center gap-3 font-mono text-[0.68rem] tracking-[0.16em] uppercase">
                                <span className="grid h-7 w-7 place-items-center bg-ink-950 text-paper-50">01</span>
                                {t('cases.challenge')}
                            </h2>
                            <RichText html={c.challenge} className="mt-6" />
                        </div>
                        <div aria-hidden="true" className="relative hidden w-px bg-ink-950/15 lg:block">
                            <span className="absolute top-16 left-1/2 grid h-10 w-10 -translate-x-1/2 place-items-center bg-signal-500 text-ink-950">
                                <ArrowRight className="h-4 w-4" />
                            </span>
                        </div>
                        <div className="mt-10 border-t border-ink-950/15 pt-8 lg:mt-0 lg:border-t-0 lg:pl-10">
                            <h2 className="flex items-center gap-3 font-mono text-[0.68rem] tracking-[0.16em] uppercase">
                                <span className="grid h-7 w-7 place-items-center bg-signal-500 text-ink-950">02</span>
                                {t('cases.solution')}
                            </h2>
                            <RichText html={c.solution} className="mt-6" />
                        </div>
                    </div>
                </div>
            </section>

            {c.gallery.length > 0 && (
                <section aria-label={t('cases.gallery')} className="pb-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-4 md:grid-cols-2">
                        {c.gallery.map((img, i) => (
                            <figure key={img.src} className={`min-w-0 ${i % 2 === 1 ? 'md:mt-24' : ''}`}>
                                <ImageReveal delay={i * 0.1} className="relative aspect-[4/5]">
                                    <Picture image={img} sizes="(min-width:768px) 45vw, 92vw" className="h-full" />
                                    <CornerTicks className="m-3 text-paper-50" />
                                </ImageReveal>
                                <figcaption className="flex gap-3 border-x border-b border-ink-950/15 px-4 py-2.5 font-mono text-[0.62rem] tracking-[0.14em] text-stone-600 uppercase">
                                    <span className="text-signal-600">
                                        {t('sheet.photo')} {pad(i + 2)}
                                    </span>
                                    <span className="min-w-0 truncate">{img.alt}</span>
                                </figcaption>
                            </figure>
                        ))}
                    </div>
                </section>
            )}

            {c.body && (
                <section className="section border-t hairline">
                    <div className="container-site grid grid-cols-1 gap-x-10 gap-y-8 lg:grid-cols-12">
                        <div className="lg:col-span-3">
                            <SheetLabel index={3} label={t('cases.story')} code={`${sheet}.3`} as="h2" />
                        </div>
                        <div className="lg:col-span-7 lg:col-start-5">
                            <RichText html={c.body} className="prose-sheet" />
                        </div>
                    </div>
                </section>
            )}

            {c.testimonial && (
                <section data-tone="steel" className="grain relative overflow-hidden bg-steel-800 text-paper-100">
                    <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.05)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.05)_1px,transparent_1px)] [background-size:3rem_3rem] [mask-image:linear-gradient(to_left,#000,transparent_80%)]" />
                    <div className="container-site section relative z-[2]">
                        <figure className="relative border border-paper-100/20 p-7 md:p-14">
                            <CornerTicks className="-m-px text-signal-300" size="h-5 w-5" />
                            <span aria-hidden="true" className="display block text-[7rem] leading-[0.6] text-signal-300">
                                “
                            </span>
                            <SplitReveal as="blockquote" text={c.testimonial.quote} className="display mt-2 max-w-[32ch] text-display-md" />
                            <figcaption className="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-paper-100/15 pt-6">
                                <span className="font-medium text-paper-50">{c.testimonial.name}</span>
                                <span className="text-steel-100">{c.testimonial.role}</span>
                                <span aria-hidden="true" className="ml-auto font-mono text-[0.62rem] tracking-[0.14em] text-paper-100/50 uppercase">
                                    {sheet}.4
                                </span>
                            </figcaption>
                        </figure>
                    </div>
                </section>
            )}

            {next && (
                <section className="border-t hairline">
                    <Link href={next.url} data-cursor={t('common.view')} className="group container-site grid grid-cols-1 items-end gap-8 py-[var(--spacing-section-sm)] md:grid-cols-12">
                        <div className="relative hidden overflow-hidden md:col-span-3 md:block">
                            <Picture image={next.image} seed={next.id + 3} sizes="22vw" className="aspect-[4/3]" imgClassName="transition-transform duration-[1.2s] ease-[var(--ease-brand-out)] group-hover:scale-[1.06]" alt={next.title} />
                        </div>
                        <div className="md:col-span-7">
                            <p className="font-mono text-[0.64rem] tracking-[0.16em] text-signal-600 uppercase">
                                {t('cases.next')} · {code('SK', next.id)}
                            </p>
                            <p className="display mt-4 max-w-[24ch] text-display-md transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-x-3">{next.title}</p>
                        </div>
                        <div className="md:col-span-2 md:justify-self-end">
                            <ArrowBox size="h-16 w-16 md:h-20 md:w-20" />
                        </div>
                    </Link>
                    <div className="container-site pb-10">
                        <ArrowLink href={next.url.replace(/\/[^/]+$/, '')}>{t('cases.all')}</ArrowLink>
                    </div>
                </section>
            )}

            <CtaBand title={t('cases.cta_title')} text={t('cases.cta_text')} location="case_cta" />
        </>
    );
}

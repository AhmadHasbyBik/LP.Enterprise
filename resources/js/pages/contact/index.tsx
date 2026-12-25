import { useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ArrowLeft, ArrowUpRight } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { FormEvent } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { ConsentMap } from '@/components/sections/consent-map';
import { LedgerLine, pad, roman } from '@/components/sections/editorial';
import { FaqList } from '@/components/sections/faq-list';
import { Chapter } from '@/components/sections/home/chapter';
import { PageHero } from '@/components/sections/page-hero';
import { Button } from '@/components/ui/button';
import { ChoiceChip, Field, Honeypot, Select, TextArea, TextInput } from '@/components/ui/form';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT, useTRaw } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { Faq, PageData, SharedProps } from '@/types';

type Option = { value: string; label: string };

interface Props {
    page: PageData<{ form_title: string; form_text: string; response_promise: string; branches_title: string }>;
    services: { id: number; title: string }[];
    needs: Option[];
    sizes: Option[];
    budgets: Option[];
    timelines: Option[];
    faqs: Faq[];
    preselect: { service: number | null };
    formStartedAt: number;
}

const STEP_FIELDS: string[][] = [
    ['needs', 'service_id'],
    ['company', 'company_size', 'budget', 'timeline', 'message'],
    ['name', 'email', 'phone', 'position', 'consent'],
];

function readUtm(): Record<string, string> {
    try {
        const stored = JSON.parse(sessionStorage.getItem('saka:utm') ?? '{}');
        const params = new URLSearchParams(window.location.search);
        ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'].forEach((k) => {
            const v = params.get(k);

            if (v) {
                stored[k] = v;
            }
        });
        sessionStorage.setItem('saka:utm', JSON.stringify(stored));

        return stored;
    } catch {
        return {};
    }
}

/** Formulir konsultasi 3 langkah (kebutuhan → detail → data diri) dengan validasi per langkah. */
export default function Contact({ page, services, needs, sizes, budgets, timelines, faqs, preselect, formStartedAt }: Props) {
    const t = useT();
    const steps = useTRaw<string[]>('contact.steps') ?? ['1', '2', '3'];
    const { site, nav, edition } = usePage<SharedProps>().props;
    const [step, setStep] = useState(0);
    const [dir, setDir] = useState(1);
    const [local, setLocal] = useState<Record<string, string>>({});
    const panel = useRef<HTMLDivElement>(null);

    const form = useForm({
        needs: [] as string[],
        service_id: preselect.service ? String(preselect.service) : '',
        company: '',
        company_size: '',
        budget: '',
        timeline: '',
        message: '',
        name: '',
        email: '',
        phone: '',
        position: '',
        consent: false,
        website: '',
        started_at: formStartedAt,
        utm: {} as Record<string, string>,
        landing_page: '',
        referrer: '',
    });

    useEffect(() => {
        form.setData((d) => ({
            ...d,
            utm: readUtm(),
            landing_page: sessionStorage.getItem('saka:landing') ?? window.location.pathname,
            referrer: document.referrer.slice(0, 400),
        }));
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    const serverErrors = form.errors as Record<string, string>;
    const errors = { ...serverErrors, ...local };

    // Lompat ke langkah pertama yang memiliki error dari server.
    useEffect(() => {
        const keys = Object.keys(serverErrors);

        if (keys.length === 0) {
            return;
        }

        const idx = STEP_FIELDS.findIndex((fields) => fields.some((f) => keys.some((k) => k === f || k.startsWith(`${f}.`))));

        if (idx >= 0 && idx !== step) {
            setDir(idx > step ? 1 : -1);
            setStep(idx);
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [serverErrors]);

    const validate = (s: number): boolean => {
        const e: Record<string, string> = {};
        const d = form.data;
        const req = (k: string) => t('contact.attributes.' + k);

        if (s === 0 && d.needs.length === 0) {
            e.needs = `${t('contact.q_needs_hint')}`;
        }

        if (s === 1 && !d.company.trim()) {
            e.company = `${req('company')} ✱`;
        }

        if (s === 2) {
            if (d.name.trim().length < 2) {
                e.name = `${req('name')} ✱`;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) {
                e.email = `${req('email')} ✱`;
            }

            if (!/^\+?\d{8,16}$/.test(d.phone.replace(/[^\d+]/g, ''))) {
                e.phone = `${req('phone')} ✱`;
            }

            if (!d.consent) {
                e.consent = `${req('consent')} ✱`;
            }
        }

        setLocal(e);

        if (Object.keys(e).length) {
            window.setTimeout(() => panel.current?.querySelector<HTMLElement>('[aria-invalid="true"], input')?.focus(), 50);
        }

        return Object.keys(e).length === 0;
    };

    const go = (to: number) => {
        if (to > step && !validate(step)) {
            return;
        }

        setLocal({});
        setDir(to > step ? 1 : -1);
        setStep(to);
        track('form_step', { step: to + 1 });
        window.setTimeout(() => panel.current?.querySelector<HTMLElement>('h2, legend')?.focus(), 400);
    };

    const submit = (e: FormEvent) => {
        e.preventDefault();

        if (step < 2) {
            go(step + 1);

            return;
        }

        if (!validate(2)) {
            return;
        }

        form.post(nav.contactStore, { preserveScroll: true });
    };

    const toggleNeed = (v: string) => form.setData('needs', form.data.needs.includes(v) ? form.data.needs.filter((n) => n !== v) : [...form.data.needs, v]);

    const variants = {
        enter: (d: number) => ({ opacity: 0, x: d * 40 }),
        center: { opacity: 1, x: 0 },
        exit: (d: number) => ({ opacity: 0, x: d * -40 }),
    };

    return (
        <>
            <PageHero
                chapter={6}
                eyebrow={t('nav.contact')}
                title={page.title}
                lead={page.subtitle}
                meta={[
                    ...(site.branches.length > 0 ? [{ label: t('editorial.contact.offices'), value: pad(site.branches.length) }] : []),
                    ...(page.content.response_promise ? [{ label: t('editorial.contact.reply'), value: page.content.response_promise }] : []),
                    ...(site.hours ? [{ label: t('editorial.contact.hours'), value: site.hours }] : []),
                ]}
            />

            <section data-section="contact_form" className="section pt-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-y-14 lg:grid-cols-12 lg:gap-x-10">
                    <div className="min-w-0 lg:col-span-7">
                        <div className="relative rounded-[6px] bg-paper-50 shadow-e2 ring-1 ring-ink-950/[0.08]">
                            {/* Kepala formulir ala dokumen */}
                            <div className="flex items-center justify-between gap-4 border-b hairline px-6 py-3.5 font-mono text-[0.65rem] tracking-[0.14em] text-stone-600 uppercase sm:px-10">
                                <span>
                                    {site.name} · {t('editorial.contact.form_no')}
                                </span>
                                <span aria-live="polite">{t('contact.step_of', { current: step + 1, total: 3 })}</span>
                            </div>

                            <div className="p-6 sm:p-10">
                                {page.content.form_title && <h2 className="serif-display text-[clamp(2rem,1.4rem+1.8vw,3rem)] leading-[1.02] tracking-[-0.035em]">{page.content.form_title}</h2>}
                                {page.content.form_text && <p className="mt-4 max-w-[56ch] text-[0.95rem] text-[var(--site-muted)]">{page.content.form_text}</p>}

                                {/* Progres langkah: angka Romawi dengan garis lime */}
                                <ol className="mt-9 mb-10 grid grid-cols-3 border-t-[1.5px] border-ink-950">
                                    {steps.map((label, i) => (
                                        <li key={label} className={cn(i > 0 && 'border-l hairline')}>
                                            <button type="button" disabled={i > step} onClick={() => i < step && go(i)} className={cn('relative w-full py-3.5 text-left disabled:cursor-default', i > 0 && 'pl-3 sm:pl-5')} aria-current={i === step ? 'step' : undefined}>
                                                <m.span aria-hidden="true" className="absolute top-[-1.5px] left-0 h-[3px] w-full origin-left bg-lime-500" initial={false} animate={{ scaleX: i < step ? 1 : i === step ? 0.5 : 0 }} transition={{ duration: 0.6, ease: ease.out }} />
                                                <span className={cn('flex items-baseline gap-2 text-sm', i === step ? 'font-medium' : 'text-[var(--site-muted)]')}>
                                                    <span aria-hidden="true" className={cn('serif-italic text-[1.35rem] leading-none', i <= step ? 'text-lime-700' : '')}>
                                                        {roman(i + 1)}
                                                    </span>
                                                    <span className="truncate">{label}</span>
                                                </span>
                                            </button>
                                        </li>
                                    ))}
                                </ol>

                            <form onSubmit={submit} noValidate className="relative">
                                <Honeypot value={form.data.website} onChange={(v) => form.setData('website', v)} />
                                <div ref={panel} className="min-h-[22rem]">
                                    <AnimatePresence mode="wait" custom={dir} initial={false}>
                                        <m.div key={step} custom={dir} variants={variants} initial="enter" animate="center" exit="exit" transition={{ duration: 0.45, ease: ease.out }}>
                                            {step === 0 && (
                                                <fieldset>
                                                    <legend tabIndex={-1} className="serif-display text-[clamp(1.6rem,1.3rem+0.9vw,2.15rem)] leading-[1.1] tracking-[-0.03em] outline-none">
                                                        {t('contact.q_needs')}
                                                    </legend>
                                                    <p className="mt-2 text-sm text-[var(--site-muted)]">{t('contact.q_needs_hint')}</p>
                                                    <div className="mt-6 flex flex-wrap gap-2" aria-invalid={!!errors.needs}>
                                                        {needs.map((n) => (
                                                            <ChoiceChip key={n.value} name="needs" label={n.label} checked={form.data.needs.includes(n.value)} onChange={() => toggleNeed(n.value)} />
                                                        ))}
                                                    </div>
                                                    {errors.needs && (
                                                        <p role="alert" className="mt-3 text-sm text-red-700">
                                                            {errors.needs}
                                                        </p>
                                                    )}
                                                    <Field label={t('contact.q_service')} error={errors.service_id} className="mt-10">
                                                        {(p) => <Select {...p} value={form.data.service_id} onChange={(e) => form.setData('service_id', e.target.value)} placeholder={t('contact.choose')} options={services.map((s) => ({ value: s.id, label: s.title }))} />}
                                                    </Field>
                                                </fieldset>
                                            )}

                                            {step === 1 && (
                                                <fieldset className="grid gap-8 sm:grid-cols-2">
                                                    <legend tabIndex={-1} className="serif-display mb-8 text-[clamp(1.6rem,1.3rem+0.9vw,2.15rem)] leading-[1.1] tracking-[-0.03em] outline-none sm:col-span-2">
                                                        {t('contact.q_detail')}
                                                    </legend>
                                                    <Field label={t('contact.fields.company')} error={errors.company} required className="sm:col-span-2">
                                                        {(p) => <TextInput {...p} autoComplete="organization" value={form.data.company} onChange={(e) => form.setData('company', e.target.value)} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.company_size')} error={errors.company_size}>
                                                        {(p) => <Select {...p} value={form.data.company_size} onChange={(e) => form.setData('company_size', e.target.value)} placeholder={t('contact.choose')} options={sizes} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.timeline')} error={errors.timeline}>
                                                        {(p) => <Select {...p} value={form.data.timeline} onChange={(e) => form.setData('timeline', e.target.value)} placeholder={t('contact.choose')} options={timelines} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.budget')} error={errors.budget} className="sm:col-span-2">
                                                        {(p) => <Select {...p} value={form.data.budget} onChange={(e) => form.setData('budget', e.target.value)} placeholder={t('contact.choose')} options={budgets} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.message')} error={errors.message} className="sm:col-span-2">
                                                        {(p) => <TextArea {...p} placeholder={t('contact.fields.message_placeholder')} value={form.data.message} maxLength={3000} onChange={(e) => form.setData('message', e.target.value)} />}
                                                    </Field>
                                                </fieldset>
                                            )}

                                            {step === 2 && (
                                                <fieldset className="grid gap-8 sm:grid-cols-2">
                                                    <legend tabIndex={-1} className="serif-display mb-8 text-[clamp(1.6rem,1.3rem+0.9vw,2.15rem)] leading-[1.1] tracking-[-0.03em] outline-none sm:col-span-2">
                                                        {t('contact.q_contact')}
                                                    </legend>
                                                    <Field label={t('contact.fields.name')} error={errors.name} required>
                                                        {(p) => <TextInput {...p} autoComplete="name" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.position')} error={errors.position}>
                                                        {(p) => <TextInput {...p} autoComplete="organization-title" value={form.data.position} onChange={(e) => form.setData('position', e.target.value)} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.email')} error={errors.email} required>
                                                        {(p) => <TextInput {...p} type="email" autoComplete="email" value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} />}
                                                    </Field>
                                                    <Field label={t('contact.fields.phone')} error={errors.phone} required>
                                                        {(p) => <TextInput {...p} type="tel" inputMode="tel" autoComplete="tel" placeholder={edition === 'intl' ? '+1 404 555 0126' : '0812…'} value={form.data.phone} onChange={(e) => form.setData('phone', e.target.value)} />}
                                                    </Field>
                                                    <label className="flex items-start gap-3 text-sm sm:col-span-2">
                                                        <input type="checkbox" checked={form.data.consent} onChange={(e) => form.setData('consent', e.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-ink-950" aria-invalid={!!errors.consent} />
                                                        <span className="text-[var(--site-muted)]">
                                                            {t('contact.consent', { policy: '' }).replace(/\s+$/, '')}{' '}
                                                            <a href={nav.routes.privacy} target="_blank" rel="noopener" className="underline underline-offset-2">
                                                                {t('contact.consent_policy')}
                                                            </a>
                                                            {errors.consent && <span className="mt-1 block text-red-700">{errors.consent}</span>}
                                                        </span>
                                                    </label>
                                                </fieldset>
                                            )}
                                        </m.div>
                                    </AnimatePresence>
                                </div>

                                {(serverErrors.form || serverErrors.website) && (
                                    <p role="alert" className="mt-6 rounded-[3px] border-l-2 border-red-700 bg-red-50 p-3 text-sm text-red-800">
                                        {serverErrors.form || serverErrors.website}
                                    </p>
                                )}

                                <div className="mt-10 flex items-center justify-between gap-4 border-t hairline pt-6">
                                    {step > 0 ? (
                                        <button type="button" onClick={() => go(step - 1)} className="inline-flex items-center gap-2 text-sm font-medium">
                                            <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                            {t('contact.back')}
                                        </button>
                                    ) : (
                                        <span />
                                    )}
                                    <Button type="submit" size="lg" icon disabled={form.processing} cta={step === 2 ? 'contact_submit' : undefined}>
                                        {form.processing ? t('contact.sending') : step === 2 ? t('contact.submit') : t('contact.next')}
                                    </Button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>

                    <aside className="space-y-12 lg:col-span-4 lg:col-start-9">
                        <Reveal>
                            <p className="eyebrow mb-3 text-ink-950">{t('editorial.contact.direct')}</p>
                            <dl className="border-t-[1.5px] border-ink-950 text-[0.95rem]">
                                {site.phone && (
                                    <LedgerLine label={t('editorial.contact.phone')}>
                                        <a href={`tel:${site.phone.replace(/[^\d+]/g, '')}`} className="link-underline" data-cta-location="contact_aside">
                                            {site.phone}
                                        </a>
                                    </LedgerLine>
                                )}
                                {site.email && (
                                    <LedgerLine label="Email">
                                        <a href={`mailto:${site.email}`} className="link-underline [overflow-wrap:anywhere]" data-cta-location="contact_aside">
                                            {site.email}
                                        </a>
                                    </LedgerLine>
                                )}
                                {site.hours && <LedgerLine label={t('editorial.contact.hours')}>{site.hours}</LedgerLine>}
                            </dl>
                            <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                        </Reveal>

                        {site.whatsapp && (
                            <Reveal delay={0.1}>
                                <div data-tone="dark" className="grain relative overflow-hidden rounded-[6px] bg-[linear-gradient(165deg,var(--color-ink-800)_0%,var(--color-ink-950)_60%,var(--color-saka-950)_100%)] p-8 text-paper-100 shadow-e3">
                                    <span aria-hidden="true" className="pointer-events-none absolute inset-3 rounded-[3px] border border-lime-300/25" />
                                    <div className="relative flex items-center justify-between gap-4">
                                        <p className="font-mono text-[0.62rem] tracking-[0.2em] text-lime-300 uppercase">{t('editorial.contact.fast_lane')}</p>
                                        <WhatsAppIcon className="h-6 w-6 text-lime-300" />
                                    </div>
                                    <p className="serif-display relative mt-8 text-[clamp(1.7rem,1.3rem+1vw,2.3rem)] leading-[1.05] tracking-[-0.03em]">{t('contact.whatsapp')}</p>
                                    <p className="relative mt-3 text-sm text-paper-100/70">{t('contact.whatsapp_text')}</p>
                                    <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="contact_aside" className="group relative mt-7 inline-flex h-12 items-center gap-3 rounded-full bg-lime-400 pr-2 pl-6 font-medium text-ink-950 transition-colors hover:bg-lime-300">
                                        WhatsApp
                                        <span aria-hidden="true" className="grid h-8 w-8 place-items-center rounded-full bg-ink-950/10">
                                            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" />
                                        </span>
                                    </a>
                                </div>
                            </Reveal>
                        )}
                    </aside>
                </div>
            </section>

            {site.branches.length > 0 && (
                <section data-section="branches" className="section bg-paper-200/55">
                    <div className="container-site">
                        <Chapter number={1} label={t('editorial.contact.offices')} aside={t('editorial.contact.directory')} />
                        <h2 className="serif-display mt-[clamp(2.25rem,4.5vw,4rem)] mb-[clamp(2.5rem,5vw,4rem)] text-[clamp(2.25rem,1.3rem+3.2vw,4.75rem)] leading-[1.02] tracking-[-0.04em]">{page.content.branches_title || t('contact.branches')}</h2>
                        <ol className="border-t-[1.5px] border-ink-950">
                            {site.branches.map((b, i) => (
                                <Reveal as="li" key={b.name} delay={0.05} className="grid gap-x-10 gap-y-6 border-b hairline py-10 md:py-12 lg:grid-cols-12">
                                    <div className="lg:col-span-4">
                                        <p className="flex items-baseline gap-3 font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">
                                            <span className="num text-[var(--site-accent-text)]">{pad(i + 1)}</span>
                                            {b.isHq ? <span className="text-ink-950">{t('contact.hq')}</span> : <span>{b.province}</span>}
                                        </p>
                                        <h3 className="serif-display mt-4 text-[clamp(2rem,1.4rem+1.8vw,3.1rem)] leading-[1] tracking-[-0.035em]">{b.city}</h3>
                                        <p className="mt-2 text-[var(--site-muted)]">{b.name}</p>
                                    </div>
                                    <dl className="self-start text-[0.95rem] lg:col-span-4">
                                        <div className="border-b hairline pb-4">
                                            <dt className="font-mono text-[0.68rem] tracking-[0.1em] text-[var(--site-muted)] uppercase">{t('editorial.contact.address')}</dt>
                                            <dd className="mt-2 leading-relaxed">
                                                {b.address}, {b.city}, {b.province} {b.postalCode}
                                            </dd>
                                        </div>
                                        {b.phone && (
                                            <LedgerLine label={t('editorial.contact.phone')}>
                                                <a href={`tel:${b.phone.replace(/[^\d+]/g, '')}`} className="link-underline" data-cta-location="branch">
                                                    {b.phone}
                                                </a>
                                            </LedgerLine>
                                        )}
                                        {b.hours && <LedgerLine label={t('editorial.contact.hours')}>{b.hours}</LedgerLine>}
                                        {b.mapsUrl && (
                                            <div className="pt-5">
                                                <dt className="sr-only">Maps</dt>
                                                <dd>
                                                    <a href={b.mapsUrl} target="_blank" rel="noopener noreferrer" className="group inline-flex items-center gap-2 font-medium">
                                                        <span className="link-underline-static">{t('contact.open_maps')}</span>
                                                        <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
                                                    </a>
                                                </dd>
                                            </div>
                                        )}
                                    </dl>
                                    {b.lat && b.lng ? (
                                        <figure className="lg:col-span-4">
                                            <div className="overflow-hidden rounded-[4px] ring-1 ring-ink-950/[0.08]">
                                                <ConsentMap name={b.name} lat={b.lat} lng={b.lng} />
                                            </div>
                                            <figcaption className="mt-3 flex justify-between gap-4 font-mono text-[0.65rem] tracking-[0.1em] text-stone-600 uppercase">
                                                <span>
                                                    {t('home.figure')} {pad(i + 1)} — {b.city}
                                                </span>
                                                <span className="num">
                                                    {b.lat.toFixed(3)}, {b.lng.toFixed(3)}
                                                </span>
                                            </figcaption>
                                        </figure>
                                    ) : null}
                                </Reveal>
                            ))}
                        </ol>
                        <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                    </div>
                </section>
            )}

            {faqs.length > 0 && (
                <section data-section="contact_faq" className="section">
                    <div className="container-site">
                        <Chapter number={site.branches.length > 0 ? 2 : 1} label="FAQ" />
                        <div className="mt-10 grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                            <h2 className="serif-display text-[clamp(2rem,1.3rem+2.2vw,3.5rem)] leading-[1.02] tracking-[-0.035em] lg:col-span-4">{t('services.faq')}</h2>
                            <div className="lg:col-span-7 lg:col-start-6">
                                <FaqList faqs={faqs} />
                            </div>
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}

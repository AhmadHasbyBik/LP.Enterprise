import { useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ArrowLeft, Check, Clock, Mail, MapPin, Phone } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { FormEvent } from 'react';
import { NetworkMap } from '@/components/art/network-map';
import { Reveal } from '@/components/motion/reveal';
import { DarkPanel, SectionHead } from '@/components/sections/arus';
import { ConsentMap } from '@/components/sections/consent-map';
import { FaqList } from '@/components/sections/faq-list';
import { PageHero } from '@/components/sections/page-hero';
import { Button } from '@/components/ui/button';
import { ChoiceChip, Field, Honeypot, Select, TextArea, TextInput } from '@/components/ui/form';
import { WhatsAppIcon } from '@/components/ui/whatsapp-icon';
import { track } from '@/lib/analytics';
import { useT, useTRaw } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { useNetwork } from '@/lib/network';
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
        const stored = JSON.parse(sessionStorage.getItem('arus:utm') ?? '{}');
        const params = new URLSearchParams(window.location.search);
        ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'].forEach((k) => {
            const v = params.get(k);

            if (v) {
                stored[k] = v;
            }
        });
        sessionStorage.setItem('arus:utm', JSON.stringify(stored));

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
    const { cityToHub } = useNetwork();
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
            landing_page: sessionStorage.getItem('arus:landing') ?? window.location.pathname,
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
            <PageHero eyebrow={t('nav.contact')} title={page.title} lead={page.subtitle} overlap>
                {page.content.response_promise && (
                    <p className="inline-flex items-center gap-2.5 rounded-full bg-paper-100/[0.06] py-2 pr-4 pl-2 text-sm text-paper-100/85 ring-1 ring-paper-100/12 backdrop-blur">
                        <span aria-hidden="true" className="grid h-7 w-7 place-items-center rounded-full bg-emerald-400/15 text-emerald-300 ring-1 ring-emerald-400/35">
                            <Clock className="h-3.5 w-3.5" />
                        </span>
                        {page.content.response_promise}
                    </p>
                )}
            </PageHero>

            <section data-section="contact_form" className="relative z-[3] -mt-[clamp(4.5rem,9vw,7.5rem)] pb-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-5 lg:grid-cols-12">
                    <div className="lg:col-span-8">
                        <div className="rounded-[clamp(1.5rem,3vw,2.25rem)] bg-paper-50 p-5 shadow-[0_40px_100px_-40px_rgb(14_10_26/0.45)] ring-1 ring-ink-950/[0.06] sm:p-10 lg:p-12">
                            {/* Progres langkah sebagai rute tiga titik henti */}
                            <div className="mb-10">
                                <div className="mb-6 flex flex-wrap items-center justify-between gap-3">
                                    <span className="inline-flex items-center gap-2 rounded-2xl bg-ink-950 px-3 py-1.5 font-mono text-[0.62rem] tracking-[0.12em] text-paper-100 uppercase">
                                        <span aria-hidden="true" className="h-1.5 w-1.5 rounded-full bg-cargo-400" />
                                        {page.content.form_title || t('contact.quote_request')}
                                    </span>
                                    <span aria-live="polite" className="font-mono text-xs text-stone-600">
                                        {t('contact.step_of', { current: step + 1, total: 3 })}
                                    </span>
                                </div>
                                <ol className="relative grid grid-cols-3">
                                    <span aria-hidden="true" className="absolute top-[1.125rem] right-[16.66%] left-[16.66%] h-[3px] rounded-full bg-ink-950/10">
                                        <m.span className="block h-full origin-left rounded-full bg-gradient-to-r from-violet-500 to-cargo-400" initial={false} animate={{ scaleX: step / 2 }} transition={{ duration: 0.7, ease: ease.out }} />
                                    </span>
                                    {steps.map((label, i) => {
                                        const done = i < step;
                                        const on = i === step;

                                        return (
                                            <li key={label} className="relative flex justify-center">
                                                <button type="button" disabled={i > step} onClick={() => i < step && go(i)} className="flex flex-col items-center gap-2.5 rounded-xl px-1 text-center disabled:cursor-default" aria-current={on ? 'step' : undefined}>
                                                    <span
                                                        aria-hidden="true"
                                                        className={cn(
                                                            'grid h-9 w-9 place-items-center rounded-full font-mono text-[0.68rem] ring-4 ring-paper-50 transition-colors duration-500',
                                                            done && 'bg-violet-600 text-paper-50',
                                                            on && 'bg-cargo-400 text-ink-950 shadow-[0_0_0_7px_rgb(255_202_31/0.2)]',
                                                            !done && !on && 'bg-paper-50 text-stone-500 ring-paper-50 outline outline-[1.5px] outline-ink-950/20',
                                                        )}
                                                    >
                                                        {done ? <Check className="h-4 w-4" strokeWidth={3} /> : String(i + 1).padStart(2, '0')}
                                                    </span>
                                                    <span className={cn('text-sm', on ? 'font-medium text-ink-950' : 'text-stone-600')}>{label}</span>
                                                </button>
                                            </li>
                                        );
                                    })}
                                </ol>
                            </div>

                            <form onSubmit={submit} noValidate className="relative">
                                <Honeypot value={form.data.website} onChange={(v) => form.setData('website', v)} />
                                <div ref={panel} className="min-h-[22rem]">
                                    <AnimatePresence mode="wait" custom={dir} initial={false}>
                                        <m.div key={step} custom={dir} variants={variants} initial="enter" animate="center" exit="exit" transition={{ duration: 0.45, ease: ease.out }}>
                                            {step === 0 && (
                                                <fieldset>
                                                    <legend tabIndex={-1} className="font-display text-heading-lg font-semibold tracking-tight outline-none" style={{ fontStretch: '92%' }}>
                                                        {t('contact.q_needs')}
                                                    </legend>
                                                    <p className="mt-2 text-sm text-[var(--site-muted)]">{t('contact.q_needs_hint')}</p>
                                                    <div className="mt-6 flex flex-wrap gap-2" aria-invalid={!!errors.needs}>
                                                        {needs.map((n) => (
                                                            <ChoiceChip key={n.value} name="needs" label={n.label} checked={form.data.needs.includes(n.value)} onChange={() => toggleNeed(n.value)} />
                                                        ))}
                                                    </div>
                                                    {errors.needs && (
                                                        <p role="alert" className="mt-3 text-sm text-cargo-700">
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
                                                    <legend tabIndex={-1} className="mb-8 font-display text-heading-lg font-semibold tracking-tight outline-none sm:col-span-2" style={{ fontStretch: '92%' }}>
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
                                                    <legend tabIndex={-1} className="mb-8 font-display text-heading-lg font-semibold tracking-tight outline-none sm:col-span-2" style={{ fontStretch: '92%' }}>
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
                                                        <input type="checkbox" checked={form.data.consent} onChange={(e) => form.setData('consent', e.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-violet-600" aria-invalid={!!errors.consent} />
                                                        <span className="text-[var(--site-muted)]">
                                                            {t('contact.consent', { policy: '' }).replace(/\s+$/, '')}{' '}
                                                            <a href={nav.routes.privacy} target="_blank" rel="noopener" className="underline underline-offset-2">
                                                                {t('contact.consent_policy')}
                                                            </a>
                                                            {errors.consent && <span className="mt-1 block text-cargo-700">{errors.consent}</span>}
                                                        </span>
                                                    </label>
                                                </fieldset>
                                            )}
                                        </m.div>
                                    </AnimatePresence>
                                </div>

                                {(serverErrors.form || serverErrors.website) && (
                                    <p role="alert" className="mt-6 rounded-[var(--radius-sm)] bg-cargo-50 p-3 text-sm text-cargo-800">
                                        {serverErrors.form || serverErrors.website}
                                    </p>
                                )}

                                <div className="mt-10 flex items-center justify-between gap-4 border-t border-dashed border-ink-950/15 pt-6">
                                    {step > 0 ? (
                                        <button type="button" onClick={() => go(step - 1)} className="inline-flex h-11 items-center gap-2 rounded-full px-4 text-sm font-medium ring-1 ring-ink-950/10 transition-colors hover:bg-ink-950/[0.05]">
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

                    <aside className="space-y-5 lg:col-span-4">
                        {site.whatsapp && (
                            <Reveal>
                                <div data-tone="dark" className="grain relative overflow-hidden rounded-[var(--radius-2xl)] bg-violet-700 p-7 text-paper-100 shadow-[0_30px_70px_-35px_rgb(71_33_166/0.8)] md:p-8">
                                    <div aria-hidden="true" className="aurora pointer-events-none absolute -top-1/2 -right-1/3 h-[120%] w-[80%] rounded-full bg-violet-400/40 blur-[90px]" />
                                    <div className="relative">
                                        <span className="grid h-12 w-12 place-items-center rounded-2xl bg-cargo-400 text-ink-950 shadow-[0_12px_30px_-10px_rgb(255_202_31/0.6)]">
                                            <WhatsAppIcon className="h-5 w-5" />
                                        </span>
                                        <p className="mt-6 font-display text-heading-lg font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                            {t('contact.whatsapp')}
                                        </p>
                                        <p className="mt-2 text-sm text-violet-100">{t('contact.whatsapp_text')}</p>
                                        <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="contact_aside" className="btn-shine relative mt-6 inline-flex h-12 items-center gap-2 rounded-full bg-paper-100 px-6 font-medium text-ink-950 transition-colors hover:bg-cargo-400">
                                            WhatsApp ↗
                                        </a>
                                    </div>
                                </div>
                            </Reveal>
                        )}
                        <Reveal delay={0.1}>
                            <ul className="divide-y divide-dashed divide-ink-950/12 rounded-[var(--radius-2xl)] bg-paper-50 px-6 py-2 text-sm shadow-e2 ring-1 ring-ink-950/[0.06]">
                                {site.phone && (
                                    <li className="flex items-center gap-4 py-4">
                                        <span aria-hidden="true" className="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700">
                                            <Phone className="h-4 w-4" />
                                        </span>
                                        <a href={`tel:${site.phone.replace(/[^\d+]/g, '')}`} className="link-underline font-medium" data-cta-location="contact_aside">
                                            {site.phone}
                                        </a>
                                    </li>
                                )}
                                {site.email && (
                                    <li className="flex items-center gap-4 py-4">
                                        <span aria-hidden="true" className="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700">
                                            <Mail className="h-4 w-4" />
                                        </span>
                                        <a href={`mailto:${site.email}`} className="link-underline min-w-0 font-medium break-all" data-cta-location="contact_aside">
                                            {site.email}
                                        </a>
                                    </li>
                                )}
                                {site.hours && (
                                    <li className="flex items-center gap-4 py-4">
                                        <span aria-hidden="true" className="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700">
                                            <Clock className="h-4 w-4" />
                                        </span>
                                        <span className="text-stone-700">{site.hours}</span>
                                    </li>
                                )}
                            </ul>
                        </Reveal>
                        {page.content.form_text && (
                            <Reveal delay={0.15}>
                                <p className="px-2 text-sm text-[var(--site-muted)]">{page.content.form_text}</p>
                            </Reveal>
                        )}
                    </aside>
                </div>
            </section>

            {site.branches.length > 0 && (
                <DarkPanel section="branches" labelledBy="branches-title">
                    <SectionHead id="branches-title" eyebrow={t('contact.hubs')} title={page.content.branches_title || t('contact.branches')} />
                    <div className="relative mb-10 overflow-hidden rounded-[var(--radius-2xl)] bg-[radial-gradient(ellipse_at_50%_60%,rgb(84_41_196/0.35),transparent_70%)] px-2 py-4 ring-1 ring-paper-100/10 md:mb-12 md:py-8">
                        <div aria-hidden="true" className="absolute inset-0 opacity-50 [background-image:radial-gradient(circle_at_1px_1px,rgb(242_240_247/0.14)_1px,transparent_1.4px)] [background-size:1.25rem_1.25rem]" />
                        <div className="relative -mx-[35%] aspect-[1200/440] sm:mx-0">
                            <NetworkMap
                                labels="highlight"
                                highlight={site.branches.map((b) => ({ code: cityToHub(b.city) ?? '', label: b.city })).filter((h) => h.code)}
                            />
                        </div>
                    </div>
                    <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                        {site.branches.map((b, i) => {
                            const hub = cityToHub(b.city);

                            return (
                                <Reveal key={b.name} delay={i * 0.08} className="flex flex-col overflow-hidden rounded-[var(--radius-2xl)] bg-paper-100/[0.04] ring-1 ring-paper-100/10 backdrop-blur-md">
                                    <div className="m-2 overflow-hidden rounded-[calc(var(--radius-2xl)-0.5rem)]">{b.lat && b.lng ? <ConsentMap name={b.name} lat={b.lat} lng={b.lng} /> : null}</div>
                                    <div className="flex flex-1 flex-col p-6 pt-4">
                                        <div className="mb-4 flex flex-wrap items-center gap-2">
                                            {hub && <span className="num rounded-full bg-cargo-400 px-2.5 py-1 text-[0.62rem] text-ink-950">{hub}</span>}
                                            {b.isHq && <span className="rounded-full bg-violet-500/25 px-2.5 py-1 font-mono text-[0.6rem] tracking-[0.12em] text-violet-100 uppercase ring-1 ring-violet-300/35">{t('contact.hq')}</span>}
                                        </div>
                                        <h3 className="font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                            {b.name}
                                        </h3>
                                        <p className="mt-3 flex gap-2 text-sm text-paper-100/65">
                                            <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-violet-300" aria-hidden="true" />
                                            <span>
                                                {b.address}, {b.city}, {b.province} {b.postalCode}
                                            </span>
                                        </p>
                                        {b.phone && (
                                            <a href={`tel:${b.phone.replace(/[^\d+]/g, '')}`} className="mt-2 ml-6 text-sm text-paper-100/85 hover:text-cargo-300" data-cta-location="branch">
                                                {b.phone}
                                            </a>
                                        )}
                                        {b.mapsUrl && (
                                            <a href={b.mapsUrl} target="_blank" rel="noopener noreferrer" className="mt-auto inline-flex items-center gap-2 self-start pt-6 text-sm font-medium text-cargo-300">
                                                <span className="link-underline-static">{t('contact.open_maps')}</span> ↗
                                            </a>
                                        )}
                                    </div>
                                </Reveal>
                            );
                        })}
                    </div>
                </DarkPanel>
            )}

            {faqs.length > 0 && (
                <section data-section="contact_faq" className="py-[var(--spacing-section-sm)]">
                    <div className="container-site grid gap-10 lg:grid-cols-12">
                        <div className="lg:col-span-4">
                            <div className="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                                <p className="eyebrow eyebrow-dot mb-6">FAQ</p>
                                <h2 className="display text-display-md text-balance">{t('services.faq')}</h2>
                            </div>
                        </div>
                        <div className="lg:col-span-8">
                            <FaqList faqs={faqs} />
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}

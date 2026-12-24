import { useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ArrowLeft, Clock, Mail, MapPin, Phone } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { FormEvent } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { FaqList } from '@/components/sections/faq-list';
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
    const { site, nav } = usePage<SharedProps>().props;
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
            <PageHero eyebrow={t('nav.contact')} title={page.title} lead={page.subtitle} />

            <section data-section="contact_form" className="pb-[var(--spacing-section)]">
                <div className="container-site grid-12 gap-y-14">
                    <div className="col-span-4 md:col-span-7">
                        <div className="rounded-[var(--radius-xl)] bg-paper-50 p-6 shadow-e2 ring-1 ring-ink-950/6 sm:p-10">
                            {/* Progres langkah */}
                            <div className="mb-10">
                                <div className="mb-4 flex flex-col gap-1 font-mono text-xs text-[var(--site-muted)] sm:flex-row sm:items-center sm:justify-between">
                                    <span aria-live="polite">{t('contact.step_of', { current: step + 1, total: 3 })}</span>
                                    <span className="text-[var(--site-accent)] sm:text-right">{page.content.response_promise}</span>
                                </div>
                                <ol className="grid grid-cols-3 gap-2">
                                    {steps.map((label, i) => (
                                        <li key={label}>
                                            <button type="button" disabled={i > step} onClick={() => i < step && go(i)} className="w-full text-left disabled:cursor-default" aria-current={i === step ? 'step' : undefined}>
                                                <span className="block h-1 overflow-hidden rounded-full bg-ink-950/10">
                                                    <m.span className="block h-full bg-ink-950" initial={false} animate={{ width: i < step ? '100%' : i === step ? '50%' : '0%' }} transition={{ duration: 0.6, ease: ease.out }} />
                                                </span>
                                                <span className={cn('mt-2 block text-sm', i === step ? 'font-medium' : 'text-[var(--site-muted)]')}>
                                                    <span className="num mr-1.5">{String(i + 1).padStart(2, '0')}</span>
                                                    {label}
                                                </span>
                                            </button>
                                        </li>
                                    ))}
                                </ol>
                            </div>

                            <form onSubmit={submit} noValidate className="relative">
                                <Honeypot value={form.data.website} onChange={(v) => form.setData('website', v)} />
                                <div ref={panel} className="min-h-[22rem]">
                                    <AnimatePresence mode="wait" custom={dir} initial={false}>
                                        <m.div key={step} custom={dir} variants={variants} initial="enter" animate="center" exit="exit" transition={{ duration: 0.45, ease: ease.out }}>
                                            {step === 0 && (
                                                <fieldset>
                                                    <legend tabIndex={-1} className="display text-heading-lg outline-none">
                                                        {t('contact.q_needs')}
                                                    </legend>
                                                    <p className="mt-2 text-sm text-[var(--site-muted)]">{t('contact.q_needs_hint')}</p>
                                                    <div className="mt-6 flex flex-wrap gap-2" aria-invalid={!!errors.needs}>
                                                        {needs.map((n) => (
                                                            <ChoiceChip key={n.value} name="needs" label={n.label} checked={form.data.needs.includes(n.value)} onChange={() => toggleNeed(n.value)} />
                                                        ))}
                                                    </div>
                                                    {errors.needs && (
                                                        <p role="alert" className="mt-3 text-sm text-vermilion-700">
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
                                                    <legend tabIndex={-1} className="display mb-8 text-heading-lg outline-none sm:col-span-2">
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
                                                    <legend tabIndex={-1} className="display mb-8 text-heading-lg outline-none sm:col-span-2">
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
                                                        {(p) => <TextInput {...p} type="tel" inputMode="tel" autoComplete="tel" placeholder="0812…" value={form.data.phone} onChange={(e) => form.setData('phone', e.target.value)} />}
                                                    </Field>
                                                    <label className="flex items-start gap-3 text-sm sm:col-span-2">
                                                        <input type="checkbox" checked={form.data.consent} onChange={(e) => form.setData('consent', e.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-ink-950" aria-invalid={!!errors.consent} />
                                                        <span className="text-[var(--site-muted)]">
                                                            {t('contact.consent', { policy: '' }).replace(/\s+$/, '')}{' '}
                                                            <a href={nav.routes.privacy} target="_blank" rel="noopener" className="underline underline-offset-2">
                                                                {t('contact.consent_policy')}
                                                            </a>
                                                            {errors.consent && <span className="mt-1 block text-vermilion-700">{errors.consent}</span>}
                                                        </span>
                                                    </label>
                                                </fieldset>
                                            )}
                                        </m.div>
                                    </AnimatePresence>
                                </div>

                                {(serverErrors.form || serverErrors.website) && (
                                    <p role="alert" className="mt-6 rounded-[var(--radius-sm)] bg-vermilion-50 p-3 text-sm text-vermilion-800">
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

                    <aside className="col-span-4 space-y-10 md:col-span-4 md:col-start-9">
                        {site.whatsapp && (
                            <Reveal className="rounded-[var(--radius-lg)] bg-saka-800 p-8 text-paper-100" >
                                <WhatsAppIcon className="h-8 w-8 text-vermilion-300" />
                                <p className="display mt-6 text-heading-lg">{t('contact.whatsapp')}</p>
                                <p className="mt-2 text-sm text-saka-100">{t('contact.whatsapp_text')}</p>
                                <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="contact_aside" className="mt-6 inline-flex h-12 items-center rounded-full bg-paper-100 px-6 font-medium text-ink-950 transition-colors hover:bg-vermilion-400">
                                    WhatsApp ↗
                                </a>
                            </Reveal>
                        )}
                        <Reveal delay={0.1}>
                            <ul className="space-y-4 text-sm">
                                {site.phone && (
                                    <li className="flex items-center gap-3">
                                        <Phone className="h-4 w-4 text-[var(--site-accent)]" aria-hidden="true" />
                                        <a href={`tel:${site.phone.replace(/\s/g, '')}`} className="link-underline" data-cta-location="contact_aside">
                                            {site.phone}
                                        </a>
                                    </li>
                                )}
                                {site.email && (
                                    <li className="flex items-center gap-3">
                                        <Mail className="h-4 w-4 text-[var(--site-accent)]" aria-hidden="true" />
                                        <a href={`mailto:${site.email}`} className="link-underline" data-cta-location="contact_aside">
                                            {site.email}
                                        </a>
                                    </li>
                                )}
                                {site.hours && (
                                    <li className="flex items-center gap-3">
                                        <Clock className="h-4 w-4 text-[var(--site-accent)]" aria-hidden="true" />
                                        {site.hours}
                                    </li>
                                )}
                            </ul>
                        </Reveal>
                    </aside>
                </div>
            </section>

            {site.branches.length > 0 && (
                <section data-section="branches" className="section border-t hairline">
                    <div className="container-site">
                        <h2 className="display mb-12 text-display-md">{page.content.branches_title || t('contact.branches')}</h2>
                        <div className="grid gap-6 lg:grid-cols-3">
                            {site.branches.map((b, i) => (
                                <Reveal key={b.name} delay={i * 0.08} className="flex flex-col overflow-hidden rounded-[var(--radius-lg)] bg-paper-50 ring-1 ring-ink-950/6">
                                    {b.lat && b.lng ? (
                                        <iframe
                                            title={`Peta ${b.name}`}
                                            src={`https://maps.google.com/maps?q=${b.lat},${b.lng}&z=15&output=embed`}
                                            loading="lazy"
                                            referrerPolicy="no-referrer-when-downgrade"
                                            className="aspect-[16/10] w-full border-0 grayscale-[0.6]"
                                        />
                                    ) : null}
                                    <div className="flex flex-1 flex-col p-6">
                                        {b.isHq && <span className="eyebrow mb-2 text-[var(--site-accent)]">{t('contact.hq')}</span>}
                                        <h3 className="text-heading-md font-medium">{b.name}</h3>
                                        <p className="mt-3 flex gap-2 text-sm text-[var(--site-muted)]">
                                            <MapPin className="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true" />
                                            <span>
                                                {b.address}, {b.city}, {b.province} {b.postalCode}
                                            </span>
                                        </p>
                                        {b.phone && (
                                            <a href={`tel:${b.phone.replace(/\s/g, '')}`} className="mt-2 text-sm" data-cta-location="branch">
                                                {b.phone}
                                            </a>
                                        )}
                                        {b.mapsUrl && (
                                            <a href={b.mapsUrl} target="_blank" rel="noopener noreferrer" className="link-underline-static mt-auto self-start pt-6 text-sm font-medium">
                                                {t('contact.open_maps')} ↗
                                            </a>
                                        )}
                                    </div>
                                </Reveal>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {faqs.length > 0 && (
                <section className="section border-t hairline">
                    <div className="container-site grid-12 gap-y-10">
                        <h2 className="display col-span-4 text-display-md">FAQ</h2>
                        <div className="col-span-4 md:col-span-7 md:col-start-6">
                            <FaqList faqs={faqs} />
                        </div>
                    </div>
                </section>
            )}
        </>
    );
}

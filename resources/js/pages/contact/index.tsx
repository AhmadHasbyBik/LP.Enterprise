import { useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ArrowLeft, Clock, Mail, MapPin, Phone } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { FormEvent } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { ConsentMap } from '@/components/sections/consent-map';
import { FaqList } from '@/components/sections/faq-list';
import { PageHero } from '@/components/sections/page-hero';
import { CornerTicks, SheetLabel, code, dms, pad } from '@/components/sections/sheet';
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
        const stored = JSON.parse(sessionStorage.getItem('rangka:utm') ?? '{}');
        const params = new URLSearchParams(window.location.search);
        ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'].forEach((k) => {
            const v = params.get(k);

            if (v) {
                stored[k] = v;
            }
        });
        sessionStorage.setItem('rangka:utm', JSON.stringify(stored));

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
            landing_page: sessionStorage.getItem('rangka:landing') ?? window.location.pathname,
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
                eyebrow={t('nav.contact')}
                title={page.title}
                lead={page.subtitle}
                sheet="KT—00"
                art="site"
                caption={t('sheet.contact.art')}
                meta={[
                    { label: t('sheet.contact.response'), value: page.content.response_promise },
                    ...(site.hours ? [{ label: t('sheet.contact.hours'), value: site.hours }] : []),
                    { label: t('sheet.contact.offices'), value: pad(site.branches.length) },
                ]}
            />

            <section data-section="contact_form" className="section section-first">
                <div className="container-site">
                    <SheetLabel index={1} label={t('sheet.contact.form')} code="KT—01" />
                    <div className="mt-8 grid grid-cols-1 gap-x-10 gap-y-12 lg:grid-cols-12">
                    <div className="lg:col-span-8">
                        <div className="relative bg-paper-50 ring-1 ring-ink-950/15">
                            <span aria-hidden="true" className="hazard absolute inset-x-0 top-0 h-1.5" />
                            {/* Kepala formulir bergaya kotak judul */}
                            <div className="grid grid-cols-2 border-b border-ink-950/15 pt-1.5 font-mono text-[0.6rem] tracking-[0.14em] uppercase sm:grid-cols-[1fr_auto_auto]">
                                <p className="col-span-2 border-b border-ink-950/15 px-5 py-3 text-ink-950 sm:col-span-1 sm:border-b-0 md:px-8">{t('sheet.contact.form_title')}</p>
                                <p aria-live="polite" className="border-r border-ink-950/15 px-5 py-3 text-stone-600 sm:border-l">
                                    {t('contact.step_of', { current: step + 1, total: 3 })}
                                </p>
                                <p aria-hidden="true" className="px-5 py-3 text-signal-600">FR—0{step + 1}</p>
                            </div>
                            <div className="p-5 sm:p-8 md:p-10">
                            {/* Progres langkah */}
                            <div className="mb-10">
                                <ol className="grid grid-cols-3 border border-ink-950/15">
                                    {steps.map((label, i) => (
                                        <li key={label} className="border-r border-ink-950/15 last:border-r-0">
                                            <button type="button" disabled={i > step} onClick={() => i < step && go(i)} className="relative w-full px-3 py-3 text-left disabled:cursor-default sm:px-4" aria-current={i === step ? 'step' : undefined}>
                                                <span aria-hidden="true" className="absolute inset-x-0 top-0 block h-[3px] overflow-hidden bg-ink-950/[0.06]">
                                                    <m.span className="block h-full origin-left bg-signal-500" initial={false} animate={{ scaleX: i < step ? 1 : i === step ? 0.5 : 0 }} transition={{ duration: 0.6, ease: ease.out }} />
                                                </span>
                                                <span className={cn('block font-mono text-[0.6rem] tracking-[0.14em] uppercase', i <= step ? 'text-signal-600' : 'text-stone-500')}>{t('home.step')} {pad(i + 1)}</span>
                                                <span className={cn('mt-1 block truncate text-sm', i === step ? 'font-medium' : 'text-[var(--site-muted)]')}>{label}</span>
                                            </button>
                                        </li>
                                    ))}
                                </ol>
                                <p className="mt-3 flex items-center gap-2 text-[0.8125rem] text-[var(--site-muted)]">
                                    <Clock className="h-3.5 w-3.5 text-signal-600" aria-hidden="true" />
                                    {page.content.response_promise}
                                </p>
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
                                                        <p role="alert" className="mt-3 text-sm text-signal-700">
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
                                                        {(p) => <TextInput {...p} type="tel" inputMode="tel" autoComplete="tel" placeholder={edition === 'intl' ? '+1 404 555 0126' : '0812…'} value={form.data.phone} onChange={(e) => form.setData('phone', e.target.value)} />}
                                                    </Field>
                                                    <label className="flex items-start gap-3 text-sm sm:col-span-2">
                                                        <input type="checkbox" checked={form.data.consent} onChange={(e) => form.setData('consent', e.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-ink-950" aria-invalid={!!errors.consent} />
                                                        <span className="text-[var(--site-muted)]">
                                                            {t('contact.consent', { policy: '' }).replace(/\s+$/, '')}{' '}
                                                            <a href={nav.routes.privacy} target="_blank" rel="noopener" className="underline underline-offset-2">
                                                                {t('contact.consent_policy')}
                                                            </a>
                                                            {errors.consent && <span className="mt-1 block text-signal-700">{errors.consent}</span>}
                                                        </span>
                                                    </label>
                                                </fieldset>
                                            )}
                                        </m.div>
                                    </AnimatePresence>
                                </div>

                                {(serverErrors.form || serverErrors.website) && (
                                    <p role="alert" className="mt-6 border-l-2 border-signal-600 bg-signal-50 p-3 text-sm text-signal-800">
                                        {serverErrors.form || serverErrors.website}
                                    </p>
                                )}

                                <div className="mt-10 flex items-center justify-between gap-4 border-t hairline pt-6">
                                    {step > 0 ? (
                                        <button type="button" onClick={() => go(step - 1)} className="inline-flex h-11 items-center gap-2 border border-ink-950/15 px-4 text-sm font-medium transition-colors hover:border-ink-950">
                                            <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                            {t('contact.back')}
                                        </button>
                                    ) : (
                                        <span />
                                    )}
                                    <Button type="submit" size="lg" icon disabled={form.processing} cta={step === 2 ? 'contact_submit' : undefined} className="rounded-[2px]">
                                        {form.processing ? t('contact.sending') : step === 2 ? t('contact.submit') : t('contact.next')}
                                    </Button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>

                    <aside className="space-y-6 lg:col-span-4">
                        {site.whatsapp && (
                            <Reveal className="relative overflow-hidden bg-steel-800 p-7 text-paper-100">
                                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.05)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.05)_1px,transparent_1px)] [background-size:1.25rem_1.25rem]" />
                                <CornerTicks className="m-2.5 text-signal-300" />
                                <div className="relative">
                                    <span className="grid h-11 w-11 place-items-center bg-paper-100/10 text-signal-300">
                                        <WhatsAppIcon className="h-5 w-5" />
                                    </span>
                                    <p className="display mt-6 text-heading-lg">{t('contact.whatsapp')}</p>
                                    <p className="mt-2 text-sm text-steel-100">{t('contact.whatsapp_text')}</p>
                                    <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" data-cta-location="contact_aside" className="mt-6 inline-flex h-12 items-center gap-2 rounded-[2px] bg-paper-100 px-5 font-medium text-ink-950 transition-colors hover:bg-signal-400">
                                        WhatsApp <span aria-hidden="true">↗</span>
                                    </a>
                                </div>
                            </Reveal>
                        )}
                        <Reveal delay={0.1}>
                            <p className="border-b-[3px] border-ink-950 pb-3 font-mono text-[0.62rem] tracking-[0.16em] uppercase">{t('sheet.contact.direct')}</p>
                            <ul className="text-sm">
                                {site.phone && (
                                    <li className="grid grid-cols-[2rem_1fr] items-center gap-2 border-b border-ink-950/12 py-3.5">
                                        <Phone className="h-4 w-4 text-signal-600" aria-hidden="true" />
                                        <span>
                                            <span className="block font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('contact.call')}</span>
                                            <a href={`tel:${site.phone.replace(/\s/g, '')}`} className="link-underline font-medium" data-cta-location="contact_aside">
                                                {site.phone}
                                            </a>
                                        </span>
                                    </li>
                                )}
                                {site.email && (
                                    <li className="grid grid-cols-[2rem_1fr] items-center gap-2 border-b border-ink-950/12 py-3.5">
                                        <Mail className="h-4 w-4 text-signal-600" aria-hidden="true" />
                                        <span className="min-w-0">
                                            <span className="block font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('contact.email_us')}</span>
                                            <a href={`mailto:${site.email}`} className="link-underline font-medium break-all" data-cta-location="contact_aside">
                                                {site.email}
                                            </a>
                                        </span>
                                    </li>
                                )}
                                {site.hours && (
                                    <li className="grid grid-cols-[2rem_1fr] items-center gap-2 border-b border-ink-950/12 py-3.5">
                                        <Clock className="h-4 w-4 text-signal-600" aria-hidden="true" />
                                        <span>
                                            <span className="block font-mono text-[0.58rem] tracking-[0.16em] text-stone-600 uppercase">{t('sheet.contact.hours')}</span>
                                            <span className="font-medium">{site.hours}</span>
                                        </span>
                                    </li>
                                )}
                            </ul>
                        </Reveal>
                    </aside>
                    </div>
                </div>
            </section>

            {site.branches.length > 0 && (
                <section data-section="branches" className="section border-t hairline bg-paper-200/60">
                    <div className="container-site">
                        <SheetLabel index={2} label={t('sheet.contact.sites')} code="KT—02" />
                        <h2 className="display mt-[clamp(2rem,4vw,3.75rem)] mb-12 text-display-md">{page.content.branches_title || t('contact.branches')}</h2>
                        <div className="grid gap-4 lg:grid-cols-3">
                            {site.branches.map((b, i) => (
                                <Reveal key={b.name} delay={i * 0.08} className="flex flex-col bg-paper-50 ring-1 ring-ink-950/15">
                                    <div className="flex items-center justify-between border-b border-ink-950/15 px-5 py-2.5 font-mono text-[0.6rem] tracking-[0.14em] uppercase">
                                        <span className="flex items-center gap-2 text-signal-600">
                                            <span aria-hidden="true" className="h-2 w-2 rotate-45 bg-signal-500" />
                                            {code('K', i + 1)}
                                        </span>
                                        {b.lat && b.lng ? <span className="text-stone-600">{dms(b.lat, b.lng)}</span> : null}
                                    </div>
                                    {b.lat && b.lng ? <ConsentMap name={b.name} lat={b.lat} lng={b.lng} /> : null}
                                    <div className="flex flex-1 flex-col gap-y-0 p-5 md:p-6 [&>a:last-child]:mt-auto">
                                        {b.isHq && <span className="mb-3 self-start bg-ink-950 px-2 py-1 font-mono text-[0.6rem] tracking-[0.14em] text-paper-50 uppercase">{t('contact.hq')}</span>}
                                        <h3 className="font-display text-heading-md font-semibold [font-stretch:80%]">{b.name}</h3>
                                        <p className="mt-3 mb-6 flex gap-2 text-sm text-[var(--site-muted)]">
                                            <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-signal-600" aria-hidden="true" />
                                            <span>
                                                {b.address}, {b.city}, {b.province} {b.postalCode}
                                            </span>
                                        </p>
                                        {b.phone && (
                                            <a href={`tel:${b.phone.replace(/[^\d+]/g, '')}`} className="-mt-4 mb-6 pl-6 font-mono text-sm" data-cta-location="branch">
                                                {b.phone}
                                            </a>
                                        )}
                                        {b.mapsUrl && (
                                            <a href={b.mapsUrl} target="_blank" rel="noopener noreferrer" className="group flex items-center justify-between border-t border-ink-950/12 pt-4 text-sm font-medium">
                                                {t('contact.open_maps')}
                                                <span aria-hidden="true" className="grid h-8 w-8 place-items-center bg-ink-950 text-paper-50 transition-colors group-hover:bg-signal-500 group-hover:text-ink-950">↗</span>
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
                    <div className="container-site grid grid-cols-1 gap-x-10 gap-y-10 lg:grid-cols-12">
                        <div className="lg:col-span-4">
                            <SheetLabel index={3} label="FAQ" code="KT—03" />
                            <h2 className="display mt-8 text-display-md">FAQ</h2>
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

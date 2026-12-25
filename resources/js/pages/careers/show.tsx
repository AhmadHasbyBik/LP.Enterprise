import { Link, useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { ArrowDown, CalendarClock, CheckCircle2, FileText, MapPin, Upload } from 'lucide-react';
import { useRef, useState } from 'react';
import type { DragEvent, FormEvent } from 'react';
import { ControlPanel, DarkPanel, StatRibbon, StatusChip } from '@/components/sections/arus';
import { PageHero } from '@/components/sections/page-hero';
import { Button } from '@/components/ui/button';
import { Field, Honeypot, TextArea, TextInput } from '@/components/ui/form';
import { PreviewBanner } from '@/components/ui/preview-banner';
import { RichText } from '@/components/ui/rich-text';
import { track } from '@/lib/analytics';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import type { JobDetail, SharedProps } from '@/types';

export default function CareerShow({ job, preview }: { job: JobDetail; preview?: boolean }) {
    const t = useT();
    const { flash, nav } = usePage<SharedProps>().props;
    const fileInput = useRef<HTMLInputElement>(null);
    const [dragging, setDragging] = useState(false);
    const form = useForm({
        name: '',
        email: '',
        phone: '',
        linkedin_url: '',
        portfolio_url: '',
        cover_letter: '',
        cv: null as File | null,
        consent: false,
        website: '',
        started_at: Math.floor(Date.now() / 1000),
    });
    const e = form.errors as Record<string, string>;

    const submit = (ev: FormEvent) => {
        ev.preventDefault();
        form.post(job.applyUrl, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                track('job_apply', { job: job.title });
                form.reset();
            },
            onError: () => document.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus(),
        });
    };

    const pick = (file: File | undefined) => {
        if (file) {
            form.setData('cv', file);
            form.clearErrors('cv');
        }
    };

    const onDrop = (ev: DragEvent) => {
        ev.preventDefault();
        setDragging(false);
        pick(ev.dataTransfer.files?.[0]);
    };

    const facts = [
        { label: t('careers.department'), value: job.department },
        { label: t('careers.location'), value: job.location },
        { label: t('careers.type'), value: job.type },
        { label: t('careers.mode'), value: job.mode },
        { label: t('careers.salary'), value: job.salary },
        { label: t('careers.deadline'), value: job.closesAt },
    ].filter((f) => f.value);

    return (
        <>
            <PreviewBanner show={preview} />
            <PageHero
                eyebrow={job.department}
                title={job.title}
                lead={job.summary}
                size="md"
                panel={
                    <ControlPanel
                        label={t('careers.job_card')}
                        right={
                            job.isOpen ? (
                                <StatusChip tone="emerald">{t('careers.open')}</StatusChip>
                            ) : (
                                <StatusChip tone="glass">{t('careers.closed_short')}</StatusChip>
                            )
                        }
                    >
                        <StatRibbon items={facts.map((f, i) => ({ label: f.label, accent: i === 0, value: <span className="block text-[1.05rem] font-medium">{f.value}</span> }))} />
                    </ControlPanel>
                }
            >
                <div className="flex flex-wrap justify-center gap-3">
                    {job.isOpen && (
                        <a href="#lamar" className="btn-shine group relative inline-flex h-14 items-center gap-3 rounded-full bg-cargo-400 pr-2 pl-7 font-medium text-ink-950 transition-colors hover:bg-cargo-300" data-cta="job_apply_top">
                            {t('careers.apply')}
                            <span aria-hidden="true" className="grid h-10 w-10 place-items-center rounded-full bg-ink-950 text-paper-100">
                                <ArrowDown className="h-4 w-4 transition-transform duration-300 group-hover:translate-y-0.5" />
                            </span>
                        </a>
                    )}
                    {job.location && (
                        <span className="inline-flex h-14 items-center gap-2 rounded-full px-6 text-paper-100/85 ring-1 ring-paper-100/25">
                            <MapPin className="h-4 w-4 text-cargo-400" aria-hidden="true" />
                            {job.location}
                        </span>
                    )}
                </div>
            </PageHero>

            <section className="py-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-10 lg:grid-cols-12">
                    <div className="lg:col-span-7">
                        <RichText html={job.body} className="text-[1.0625rem]" />
                    </div>
                    <aside className="lg:col-span-4 lg:col-start-9">
                        <div data-tone="dark" className="grain relative overflow-hidden rounded-[var(--radius-2xl)] bg-ink-950 p-7 text-paper-100 shadow-e3 lg:sticky lg:top-[calc(var(--header-h)+1.5rem)]">
                            <div aria-hidden="true" className="aurora pointer-events-none absolute -top-1/2 -right-1/3 h-[120%] w-[80%] rounded-full bg-violet-600/35 blur-[90px]" />
                            <div className="relative">
                                <p className="eyebrow eyebrow-dot">{job.department}</p>
                                <p className="mt-4 font-display text-heading-md font-semibold tracking-tight" style={{ fontStretch: '92%' }}>
                                    {job.title}
                                </p>
                                <ul className="mt-6 space-y-2.5 text-sm">
                                    {[job.type, job.mode, job.location].filter(Boolean).map((x) => (
                                        <li key={x} className="flex items-center gap-2.5 text-paper-100/80">
                                            <span aria-hidden="true" className="h-1.5 w-1.5 rounded-full bg-violet-400" />
                                            {x}
                                        </li>
                                    ))}
                                </ul>
                                {job.closesAt && (
                                    <p className="mt-6 flex items-center gap-2 rounded-full bg-paper-100/[0.06] px-4 py-2.5 font-mono text-[0.68rem] text-paper-100/75 ring-1 ring-paper-100/10">
                                        <CalendarClock className="h-3.5 w-3.5 text-cargo-400" aria-hidden="true" />
                                        {t('careers.deadline')}: {job.closesAt}
                                    </p>
                                )}
                                {job.isOpen && (
                                    <a href="#lamar" className="mt-6 inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-paper-100 font-medium text-ink-950 transition-colors hover:bg-cargo-400" data-cta="job_apply_aside">
                                        {t('careers.apply')}
                                        <ArrowDown className="h-4 w-4" aria-hidden="true" />
                                    </a>
                                )}
                            </div>
                        </div>
                    </aside>
                </div>
            </section>

            <DarkPanel id="lamar" section="job_apply" labelledBy="apply-title">
                <div className="grid gap-12 lg:grid-cols-12">
                    <div className="lg:col-span-4">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                            <p className="eyebrow eyebrow-dot mb-6">{job.title}</p>
                            <h2 id="apply-title" className="display text-display-md text-balance">
                                {t('careers.apply_title')}
                            </h2>
                            <p className="mt-6 text-paper-100/70">{t('careers.apply_text')}</p>
                        </div>
                    </div>
                    <div className="rounded-[var(--radius-2xl)] bg-paper-100/[0.04] p-5 ring-1 ring-paper-100/10 backdrop-blur-md sm:p-8 lg:col-span-8 lg:p-10">
                        <AnimatePresence mode="wait">
                            {flash.applied ? (
                                <m.div key="done" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.7, ease: ease.out }} className="rounded-[var(--radius-xl)] bg-violet-800 p-8 ring-1 ring-paper-100/10 md:p-10" role="status">
                                    <CheckCircle2 className="h-10 w-10 text-cargo-400" aria-hidden="true" />
                                    <p className="display mt-6 text-heading-lg">{t('careers.applied')}</p>
                                    <p className="mt-3 text-violet-100">{t('careers.applied_text')}</p>
                                    <Link href={nav.routes['insights.index']} className="link-underline-static mt-6 inline-block">
                                        {t('nav.insights')} →
                                    </Link>
                                </m.div>
                            ) : !job.isOpen ? (
                                <p className="text-body-lg text-paper-100/80">{t('careers.closed')}</p>
                            ) : (
                                <m.form key="form" onSubmit={submit} noValidate className="relative grid gap-8 sm:grid-cols-2" exit={{ opacity: 0 }}>
                                    <Honeypot value={form.data.website} onChange={(v) => form.setData('website', v)} />
                                    <Field label={t('careers.fields.name')} error={e.name} required>
                                        {(p) => <TextInput {...p} autoComplete="name" value={form.data.name} onChange={(ev) => form.setData('name', ev.target.value)} />}
                                    </Field>
                                    <Field label={t('careers.fields.email')} error={e.email} required>
                                        {(p) => <TextInput {...p} type="email" autoComplete="email" value={form.data.email} onChange={(ev) => form.setData('email', ev.target.value)} />}
                                    </Field>
                                    <Field label={t('careers.fields.phone')} error={e.phone} required>
                                        {(p) => <TextInput {...p} type="tel" inputMode="tel" autoComplete="tel" value={form.data.phone} onChange={(ev) => form.setData('phone', ev.target.value)} />}
                                    </Field>
                                    <Field label={t('careers.fields.linkedin_url')} error={e.linkedin_url}>
                                        {(p) => <TextInput {...p} type="url" placeholder="https://linkedin.com/in/…" value={form.data.linkedin_url} onChange={(ev) => form.setData('linkedin_url', ev.target.value)} />}
                                    </Field>
                                    <Field label={t('careers.fields.portfolio_url')} error={e.portfolio_url} className="sm:col-span-2">
                                        {(p) => <TextInput {...p} type="url" value={form.data.portfolio_url} onChange={(ev) => form.setData('portfolio_url', ev.target.value)} />}
                                    </Field>
                                    <Field label={t('careers.fields.cover_letter')} error={e.cover_letter} className="sm:col-span-2">
                                        {(p) => <TextArea {...p} value={form.data.cover_letter} onChange={(ev) => form.setData('cover_letter', ev.target.value)} maxLength={4000} />}
                                    </Field>

                                    <div className="sm:col-span-2">
                                        <p id="cv-label" className="mb-2 text-sm font-medium text-paper-100/70">
                                            {t('careers.fields.cv')} <span className="text-cargo-400">*</span>
                                        </p>
                                        <button
                                            type="button"
                                            aria-labelledby="cv-label"
                                            aria-describedby="cv-hint"
                                            aria-invalid={!!e.cv}
                                            onClick={() => fileInput.current?.click()}
                                            onDragOver={(ev) => {
                                                ev.preventDefault();
                                                setDragging(true);
                                            }}
                                            onDragLeave={() => setDragging(false)}
                                            onDrop={onDrop}
                                            className={cn('flex w-full items-center gap-5 rounded-[var(--radius-xl)] border border-dashed p-6 text-left transition-colors', dragging ? 'border-cargo-400 bg-paper-100/5' : e.cv ? 'border-cargo-400' : 'border-paper-100/25 hover:border-paper-100/60')}
                                        >
                                            <span className="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-cargo-400 text-ink-950">{form.data.cv ? <FileText className="h-5 w-5" aria-hidden="true" /> : <Upload className="h-5 w-5" aria-hidden="true" />}</span>
                                            <span>
                                                <span className="block font-medium">{form.data.cv ? form.data.cv.name : t('careers.fields.cv_drop')}</span>
                                                <span id="cv-hint" className="block text-sm text-paper-100/60">
                                                    {form.data.cv ? `${(form.data.cv.size / 1024 / 1024).toFixed(2)} MB · ${t('careers.fields.cv_change')}` : t('careers.fields.cv_hint')}
                                                </span>
                                            </span>
                                        </button>
                                        <input ref={fileInput} type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" className="sr-only" tabIndex={-1} onChange={(ev) => pick(ev.target.files?.[0])} />
                                        {e.cv && (
                                            <p role="alert" className="mt-2 text-sm text-cargo-300">
                                                {e.cv}
                                            </p>
                                        )}
                                    </div>

                                    <label className="flex items-start gap-3 text-sm text-paper-100/80 sm:col-span-2">
                                        <input type="checkbox" checked={form.data.consent} onChange={(ev) => form.setData('consent', ev.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-cargo-500" aria-invalid={!!e.consent} />
                                        <span>
                                            {t('contact.consent', { policy: t('contact.consent_policy') })}
                                            {e.consent && <span className="mt-1 block text-cargo-300">{e.consent}</span>}
                                        </span>
                                    </label>

                                    {(e.form || e.website) && (
                                        <p role="alert" className="text-sm text-cargo-300 sm:col-span-2">
                                            {e.form || e.website}
                                        </p>
                                    )}

                                    <div className="sm:col-span-2">
                                        <Button type="submit" variant="light" size="lg" icon disabled={form.processing} cta="job_apply">
                                            {form.processing ? t('careers.fields.sending') : t('careers.fields.submit')}
                                        </Button>
                                        {form.progress && <progress value={form.progress.percentage} max={100} className="mt-4 block h-1 w-full accent-cargo-500" />}
                                    </div>
                                </m.form>
                            )}
                        </AnimatePresence>
                    </div>
                </div>
            </DarkPanel>
        </>
    );
}

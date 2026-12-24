import { Link, useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { CheckCircle2, FileText, MapPin, Upload } from 'lucide-react';
import { useRef, useState } from 'react';
import type { DragEvent, FormEvent } from 'react';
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
            <PageHero eyebrow={job.department} title={job.title} lead={job.summary}>
                <div className="mt-10 flex flex-wrap gap-3">
                    {job.location && (
                        <span className="inline-flex items-center gap-1.5 rounded-full border hairline px-4 py-2 text-sm">
                            <MapPin className="h-3.5 w-3.5" aria-hidden="true" />
                            {job.location}
                        </span>
                    )}
                    {job.isOpen && (
                        <a href="#lamar" className="inline-flex items-center rounded-full bg-ink-950 px-5 py-2 text-sm font-medium text-paper-100" data-cta="job_apply_top">
                            {t('careers.apply')} ↓
                        </a>
                    )}
                </div>
            </PageHero>

            <section className="pb-[var(--spacing-section-sm)]">
                <div className="container-site grid-12 gap-y-12">
                    <aside className="col-span-4 md:col-span-3">
                        <dl className="space-y-5 md:sticky md:top-[calc(var(--header-h)+1.5rem)]">
                            {facts.map((f) => (
                                <div key={f.label} className="border-b hairline pb-4">
                                    <dt className="eyebrow mb-1">{f.label}</dt>
                                    <dd className="font-medium">{f.value}</dd>
                                </div>
                            ))}
                        </dl>
                    </aside>
                    <div className="col-span-4 md:col-span-7 md:col-start-5">
                        <RichText html={job.body} />
                    </div>
                </div>
            </section>

            <section id="lamar" data-tone="dark" data-section="job_apply" className="grain relative scroll-mt-20 overflow-hidden bg-ink-950 text-paper-100">
                <div className="container-site section relative z-[2] grid-12 gap-y-12">
                    <div className="col-span-4 md:col-span-4">
                        <h2 className="display text-display-md">{t('careers.apply_title')}</h2>
                        <p className="mt-6 text-paper-100/70">{t('careers.apply_text')}</p>
                    </div>
                    <div className="col-span-4 md:col-span-7 md:col-start-6">
                        <AnimatePresence mode="wait">
                            {flash.applied ? (
                                <m.div key="done" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.7, ease: ease.out }} className="rounded-[var(--radius-lg)] bg-saka-800 p-10" role="status">
                                    <CheckCircle2 className="h-10 w-10 text-vermilion-400" aria-hidden="true" />
                                    <p className="display mt-6 text-heading-lg">{t('careers.applied')}</p>
                                    <p className="mt-3 text-saka-100">{t('careers.applied_text')}</p>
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
                                            {t('careers.fields.cv')} <span className="text-vermilion-400">*</span>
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
                                            className={cn('flex w-full items-center gap-5 rounded-[var(--radius-md)] border border-dashed p-6 text-left transition-colors', dragging ? 'border-vermilion-400 bg-paper-100/5' : e.cv ? 'border-vermilion-400' : 'border-paper-100/25 hover:border-paper-100/60')}
                                        >
                                            <span className="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-paper-100/10">{form.data.cv ? <FileText className="h-5 w-5" aria-hidden="true" /> : <Upload className="h-5 w-5" aria-hidden="true" />}</span>
                                            <span>
                                                <span className="block font-medium">{form.data.cv ? form.data.cv.name : t('careers.fields.cv_drop')}</span>
                                                <span id="cv-hint" className="block text-sm text-paper-100/60">
                                                    {form.data.cv ? `${(form.data.cv.size / 1024 / 1024).toFixed(2)} MB · ${t('careers.fields.cv_change')}` : t('careers.fields.cv_hint')}
                                                </span>
                                            </span>
                                        </button>
                                        <input ref={fileInput} type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" className="sr-only" tabIndex={-1} onChange={(ev) => pick(ev.target.files?.[0])} />
                                        {e.cv && (
                                            <p role="alert" className="mt-2 text-sm text-vermilion-300">
                                                {e.cv}
                                            </p>
                                        )}
                                    </div>

                                    <label className="flex items-start gap-3 text-sm text-paper-100/80 sm:col-span-2">
                                        <input type="checkbox" checked={form.data.consent} onChange={(ev) => form.setData('consent', ev.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-vermilion-500" aria-invalid={!!e.consent} />
                                        <span>
                                            {t('contact.consent', { policy: t('contact.consent_policy') })}
                                            {e.consent && <span className="mt-1 block text-vermilion-300">{e.consent}</span>}
                                        </span>
                                    </label>

                                    {(e.form || e.website) && (
                                        <p role="alert" className="text-sm text-vermilion-300 sm:col-span-2">
                                            {e.form || e.website}
                                        </p>
                                    )}

                                    <div className="sm:col-span-2">
                                        <Button type="submit" variant="light" size="lg" icon disabled={form.processing} cta="job_apply">
                                            {form.processing ? t('careers.fields.sending') : t('careers.fields.submit')}
                                        </Button>
                                        {form.progress && <progress value={form.progress.percentage} max={100} className="mt-4 block h-1 w-full accent-vermilion-500" />}
                                    </div>
                                </m.form>
                            )}
                        </AnimatePresence>
                    </div>
                </div>
            </section>
        </>
    );
}

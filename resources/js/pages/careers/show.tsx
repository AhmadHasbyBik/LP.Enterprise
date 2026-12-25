import { Link, useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { CheckCircle2, FileText, MapPin, Upload } from 'lucide-react';
import { useRef, useState } from 'react';
import type { DragEvent, FormEvent } from 'react';
import { PageHero } from '@/components/sections/page-hero';
import { SheetLabel, Tag, code } from '@/components/sections/sheet';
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
            <PageHero eyebrow={job.department} title={job.title} lead={job.summary} sheet={code('KR', job.id)} meta={facts.slice(0, 5)}>
                <div className="mt-9 flex flex-wrap items-center gap-3">
                    {job.isOpen && (
                        <a href="#lamar" className="inline-flex h-12 items-center gap-3 rounded-[2px] bg-signal-500 px-5 text-[0.9375rem] font-medium text-ink-950 transition-colors hover:bg-signal-400" data-cta="job_apply_top">
                            {t('careers.apply')}
                            <span aria-hidden="true">↓</span>
                        </a>
                    )}
                    <Tag tone={job.isOpen ? 'accent' : 'line'} className={job.isOpen ? '' : 'border-paper-100/25 text-paper-100/80'}>
                        <span aria-hidden="true" className={cn('h-1.5 w-1.5', job.isOpen ? 'bg-ink-950' : 'bg-paper-100/60')} />
                        {job.isOpen ? t('sheet.careers.open') : t('sheet.careers.closed')}
                    </Tag>
                    {job.location && (
                        <span className="inline-flex items-center gap-1.5 font-mono text-[0.7rem] tracking-[0.1em] text-paper-100/70 uppercase">
                            <MapPin className="h-3.5 w-3.5" aria-hidden="true" />
                            {job.location}
                        </span>
                    )}
                </div>
            </PageHero>

            <section className="section section-first">
                <div className="container-site grid grid-cols-1 gap-x-10 gap-y-12 lg:grid-cols-12">
                    <aside className="lg:col-span-4 xl:col-span-3">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+1.5rem)]">
                            <p className="flex items-end justify-between border-b-[3px] border-ink-950 pb-3 font-mono text-[0.62rem] tracking-[0.16em] uppercase">
                                {t('sheet.careers.summary')}
                                <span aria-hidden="true" className="text-signal-600">
                                    {code('KR', job.id)}
                                </span>
                            </p>
                            <dl>
                                {facts.map((f) => (
                                    <div key={f.label} className="grid grid-cols-[8.5rem_1fr] gap-3 border-b border-ink-950/12 py-3 text-sm">
                                        <dt className="font-mono text-[0.6rem] tracking-[0.14em] text-stone-600 uppercase">{f.label}</dt>
                                        <dd className="font-medium">{f.value}</dd>
                                    </div>
                                ))}
                            </dl>
                            {job.isOpen && (
                                <a href="#lamar" className="group mt-6 flex items-center justify-between gap-3 bg-ink-950 px-4 py-3.5 text-sm font-medium text-paper-50 transition-colors hover:bg-steel-700" data-cta="job_apply_aside">
                                    {t('careers.apply')}
                                    <span aria-hidden="true" className="transition-transform group-hover:translate-y-0.5">↓</span>
                                </a>
                            )}
                        </div>
                    </aside>
                    <div className="lg:col-span-8 lg:col-start-5 xl:col-span-7 xl:col-start-5">
                        <RichText html={job.body} className="prose-sheet max-w-[44rem]" />
                    </div>
                </div>
            </section>

            <section id="lamar" data-tone="dark" data-section="job_apply" className="grain relative scroll-mt-20 overflow-hidden bg-ink-950 text-paper-100">
                <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                <div aria-hidden="true" className="pointer-events-none absolute -top-1/4 right-0 h-[60vh] w-[55vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.28),transparent)]" />
                <div className="container-site section relative z-[2]">
                    <SheetLabel index={2} label={t('sheet.careers.form')} code={`${code('KR', job.id)}.F`} />
                    <div className="mt-[clamp(2rem,4vw,3.75rem)] grid grid-cols-1 gap-x-10 gap-y-12 lg:grid-cols-12">
                    <div className="lg:col-span-4">
                        <h2 className="display text-display-md">{t('careers.apply_title')}</h2>
                        <p className="mt-6 border-l-2 border-signal-400 pl-5 text-paper-100/70">{t('careers.apply_text')}</p>
                    </div>
                    <div className="relative border border-paper-100/15 bg-ink-900/40 p-6 sm:p-8 md:p-10 lg:col-span-8">
                        <span aria-hidden="true" className="hazard absolute inset-x-0 top-0 h-1.5" />
                        <AnimatePresence mode="wait">
                            {flash.applied ? (
                                <m.div key="done" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.7, ease: ease.out }} className="relative bg-steel-800 p-8 md:p-10" role="status">
                                    <CheckCircle2 className="h-10 w-10 text-signal-400" aria-hidden="true" />
                                    <p className="display mt-6 text-heading-lg">{t('careers.applied')}</p>
                                    <p className="mt-3 text-steel-100">{t('careers.applied_text')}</p>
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
                                            {t('careers.fields.cv')} <span className="text-signal-400">*</span>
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
                                            className={cn('flex w-full items-center gap-5 border border-dashed p-6 text-left transition-colors [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.04)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.04)_1px,transparent_1px)] [background-size:0.75rem_0.75rem]', dragging ? 'border-signal-400 bg-paper-100/5' : e.cv ? 'border-signal-400' : 'border-paper-100/25 hover:border-paper-100/60')}
                                        >
                                            <span className="grid h-12 w-12 shrink-0 place-items-center bg-signal-400 text-ink-950">{form.data.cv ? <FileText className="h-5 w-5" aria-hidden="true" /> : <Upload className="h-5 w-5" aria-hidden="true" />}</span>
                                            <span>
                                                <span className="block font-medium">{form.data.cv ? form.data.cv.name : t('careers.fields.cv_drop')}</span>
                                                <span id="cv-hint" className="block text-sm text-paper-100/60">
                                                    {form.data.cv ? `${(form.data.cv.size / 1024 / 1024).toFixed(2)} MB · ${t('careers.fields.cv_change')}` : t('careers.fields.cv_hint')}
                                                </span>
                                            </span>
                                        </button>
                                        <input ref={fileInput} type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" className="sr-only" tabIndex={-1} onChange={(ev) => pick(ev.target.files?.[0])} />
                                        {e.cv && (
                                            <p role="alert" className="mt-2 text-sm text-signal-300">
                                                {e.cv}
                                            </p>
                                        )}
                                    </div>

                                    <label className="flex items-start gap-3 text-sm text-paper-100/80 sm:col-span-2">
                                        <input type="checkbox" checked={form.data.consent} onChange={(ev) => form.setData('consent', ev.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-signal-500" aria-invalid={!!e.consent} />
                                        <span>
                                            {t('contact.consent', { policy: t('contact.consent_policy') })}
                                            {e.consent && <span className="mt-1 block text-signal-300">{e.consent}</span>}
                                        </span>
                                    </label>

                                    {(e.form || e.website) && (
                                        <p role="alert" className="text-sm text-signal-300 sm:col-span-2">
                                            {e.form || e.website}
                                        </p>
                                    )}

                                    <div className="sm:col-span-2">
                                        <Button type="submit" variant="accent" size="lg" icon disabled={form.processing} cta="job_apply" className="rounded-[2px]">
                                            {form.processing ? t('careers.fields.sending') : t('careers.fields.submit')}
                                        </Button>
                                        {form.progress && <progress value={form.progress.percentage} max={100} className="mt-4 block h-1 w-full accent-signal-500" />}
                                    </div>
                                </m.form>
                            )}
                        </AnimatePresence>
                    </div>
                    </div>
                </div>
            </section>
        </>
    );
}

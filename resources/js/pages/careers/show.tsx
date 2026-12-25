import { Link, useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, m } from 'framer-motion';
import { CheckCircle2, FileText, Upload } from 'lucide-react';
import { useRef, useState } from 'react';
import type { DragEvent, FormEvent } from 'react';
import { LedgerLine, pad } from '@/components/sections/editorial';
import { Chapter } from '@/components/sections/home/chapter';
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
                chapter={5}
                eyebrow={`${t('editorial.careers.opening')} · ${job.department}`}
                title={job.title}
                lead={job.summary}
                cover={false}
                meta={[
                    ...(job.location ? [{ label: t('careers.location'), value: job.location }] : []),
                    { label: t('careers.type'), value: job.type },
                    { label: t('careers.mode'), value: job.mode },
                    ...(job.closesAt ? [{ label: t('careers.deadline'), value: job.closesAt }] : []),
                ]}
            >
                {job.isOpen && (
                    <a href="#lamar" className="group mt-9 inline-flex h-14 items-center gap-3 rounded-full bg-ink-950 pr-3 pl-7 font-medium text-paper-100 transition-colors hover:bg-saka-900" data-cta="job_apply_top">
                        {t('careers.apply')}
                        <span aria-hidden="true" className="grid h-8 w-8 place-items-center rounded-full bg-paper-100/10 transition-colors group-hover:bg-lime-400 group-hover:text-ink-950">
                            ↓
                        </span>
                    </a>
                )}
            </PageHero>

            <section data-section="job_body" className="section pt-[var(--spacing-section-sm)]">
                <div className="container-site grid gap-y-12 lg:grid-cols-12 lg:gap-x-10">
                    <aside className="lg:col-span-3">
                        <div className="lg:sticky lg:top-[calc(var(--header-h)+2rem)]">
                            <p className="eyebrow mb-3 text-ink-950">{t('editorial.careers.summary')}</p>
                            <dl className="border-t-[1.5px] border-ink-950 text-[0.95rem]">
                                {facts.map((f) => (
                                    <LedgerLine key={f.label} label={f.label}>
                                        {f.value}
                                    </LedgerLine>
                                ))}
                            </dl>
                            <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
                        </div>
                    </aside>
                    <div className="min-w-0 lg:col-span-7 lg:col-start-5">
                        <RichText html={job.body} />
                    </div>
                </div>
            </section>

            <section id="lamar" data-tone="dark" data-section="job_apply" className="grain relative scroll-mt-20 overflow-hidden bg-ink-950 text-paper-100">
                <div className="container-site section relative z-[2] grid-12 gap-y-10 md:gap-y-14">
                    <div className="col-span-4 md:col-span-12">
                        <Chapter number={1} label={t('editorial.careers.form')} aside={`${t('editorial.careers.form_no')} ${pad(job.id)}`} />
                    </div>
                    <div className="col-span-4 md:col-span-4">
                        <h2 className="serif-display text-[clamp(2.2rem,1.3rem+3vw,4.25rem)] leading-[1] tracking-[-0.04em]">{t('careers.apply_title')}</h2>
                        <p className="mt-6 max-w-[40ch] text-paper-100/70">{t('careers.apply_text')}</p>
                        <p className="mt-8 border-t border-paper-100/15 pt-4 font-mono text-[0.68rem] tracking-[0.12em] text-paper-100/60 uppercase">
                            {t('editorial.careers.applying_for')} — <span className="text-paper-100">{job.title}</span>
                        </p>
                    </div>
                    <div className="col-span-4 md:col-span-7 md:col-start-6">
                        <AnimatePresence mode="wait">
                            {flash.applied ? (
                                <m.div key="done" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.7, ease: ease.out }} className="relative rounded-[6px] border border-lime-300/25 bg-saka-950/60 p-8 md:p-10" role="status">
                                    <CheckCircle2 className="h-10 w-10 text-lime-400" aria-hidden="true" />
                                    <p className="serif-display mt-6 text-[clamp(1.7rem,1.3rem+1.2vw,2.4rem)] leading-[1.1] tracking-[-0.03em]">{t('careers.applied')}</p>
                                    <p className="mt-3 text-saka-100">{t('careers.applied_text')}</p>
                                    <Link href={nav.routes['insights.index']} className="link-underline-static mt-6 inline-block">
                                        {t('nav.insights')} →
                                    </Link>
                                </m.div>
                            ) : !job.isOpen ? (
                                <p className="serif-display border-y-[1.5px] border-paper-100/60 py-10 text-[clamp(1.6rem,1.2rem+1.2vw,2.4rem)] tracking-[-0.03em] text-paper-100/85">{t('careers.closed')}</p>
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
                                            {t('careers.fields.cv')} <span className="text-lime-400">*</span>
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
                                            className={cn('flex w-full items-center gap-5 rounded-[4px] border border-dashed p-6 text-left transition-colors', dragging ? 'border-lime-400 bg-paper-100/5' : e.cv ? 'border-lime-400' : 'border-paper-100/25 hover:border-paper-100/60')}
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
                                            <p role="alert" className="mt-2 text-sm text-lime-300">
                                                {e.cv}
                                            </p>
                                        )}
                                    </div>

                                    <label className="flex items-start gap-3 text-sm text-paper-100/80 sm:col-span-2">
                                        <input type="checkbox" checked={form.data.consent} onChange={(ev) => form.setData('consent', ev.target.checked)} className="mt-0.5 h-5 w-5 shrink-0 accent-lime-500" aria-invalid={!!e.consent} />
                                        <span>
                                            {t('contact.consent', { policy: t('contact.consent_policy') })}
                                            {e.consent && <span className="mt-1 block text-lime-300">{e.consent}</span>}
                                        </span>
                                    </label>

                                    {(e.form || e.website) && (
                                        <p role="alert" className="text-sm text-lime-300 sm:col-span-2">
                                            {e.form || e.website}
                                        </p>
                                    )}

                                    <div className="sm:col-span-2">
                                        <Button type="submit" variant="light" size="lg" icon disabled={form.processing} cta="job_apply">
                                            {form.processing ? t('careers.fields.sending') : t('careers.fields.submit')}
                                        </Button>
                                        {form.progress && <progress value={form.progress.percentage} max={100} className="mt-4 block h-1 w-full accent-lime-500" />}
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

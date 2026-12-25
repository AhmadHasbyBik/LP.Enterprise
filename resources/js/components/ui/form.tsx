import { AnimatePresence, m } from 'framer-motion';
import { AlertCircle, Check } from 'lucide-react';
import { useId } from 'react';
import type { InputHTMLAttributes, ReactNode, SelectHTMLAttributes, TextareaHTMLAttributes } from 'react';
import { cn } from '@/lib/utils';

export function FieldError({ id, message }: { id: string; message?: string }) {
    return (
        <AnimatePresence>
            {message && (
                <m.p id={id} role="alert" initial={{ opacity: 0, y: -4 }} animate={{ opacity: 1, y: 0 }} exit={{ opacity: 0 }} className="mt-2 flex items-center gap-1.5 text-sm text-[#b42318] on-dark:text-[#fda29b]">
                    <AlertCircle className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                    {message}
                </m.p>
            )}
        </AnimatePresence>
    );
}

interface FieldProps {
    label: string;
    error?: string;
    hint?: string;
    required?: boolean;
    className?: string;
    children: (props: { id: string; 'aria-invalid': boolean; 'aria-describedby'?: string; required?: boolean }) => ReactNode;
}

/** Field dengan label mengambang, status valid/invalid yang hidup, dan pesan error yang terbaca screen reader. */
export function Field({ label, error, hint, required, className, children }: FieldProps) {
    const id = useId();
    const describedBy = [error ? `${id}-err` : null, hint ? `${id}-hint` : null].filter(Boolean).join(' ') || undefined;

    return (
        <div className={cn('group relative', className)}>
            <label htmlFor={id} className="mb-1 block text-sm font-medium text-[var(--site-muted)] transition-colors group-focus-within:text-[var(--site-fg)]">
                {label}
                {required && <span aria-hidden="true" className="ml-0.5 text-violet-600 on-dark:text-cargo-400">*</span>}
            </label>
            {children({ id, 'aria-invalid': !!error, 'aria-describedby': describedBy, required })}
            {hint && !error && (
                <p id={`${id}-hint`} className="mt-2 text-xs text-[var(--site-muted)]">
                    {hint}
                </p>
            )}
            <FieldError id={`${id}-err`} message={error} />
        </div>
    );
}

export function TextInput(props: InputHTMLAttributes<HTMLInputElement>) {
    return <input {...props} className={cn('field', props.className)} />;
}

export function TextArea(props: TextareaHTMLAttributes<HTMLTextAreaElement>) {
    return <textarea rows={4} {...props} className={cn('field resize-y', props.className)} />;
}

export function Select({ options, placeholder, ...props }: SelectHTMLAttributes<HTMLSelectElement> & { options: { value: string | number; label: string }[]; placeholder?: string }) {
    return (
        <select {...props} className={cn('field cursor-pointer appearance-none bg-[url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2712%27 height=%2712%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%235e6259%27 stroke-width=%272%27%3E%3Cpath d=%27m6 9 6 6 6-6%27/%3E%3C/svg%3E")] bg-[length:14px] bg-[right_0.25rem_center] bg-no-repeat pr-8', props.className)}>
            {placeholder !== undefined && <option value="">{placeholder}</option>}
            {options.map((o) => (
                <option key={o.value} value={o.value}>
                    {o.label}
                </option>
            ))}
        </select>
    );
}

/** Pilihan chip (checkbox/radio) besar yang ramah sentuh. */
export function ChoiceChip({ checked, onChange, label, type = 'checkbox', name }: { checked: boolean; onChange: () => void; label: string; type?: 'checkbox' | 'radio'; name: string }) {
    return (
        <label className={cn('relative flex min-h-12 cursor-pointer items-center gap-3 rounded-full border px-5 py-3 text-sm transition-all duration-300 select-none has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-violet-600', checked ? 'border-ink-950 bg-ink-950 text-paper-100' : 'hairline hover:border-ink-950')}>
            <input type={type} name={name} checked={checked} onChange={onChange} className="sr-only" />
            <span className={cn('grid h-5 w-5 shrink-0 place-items-center rounded-full border transition-colors', checked ? 'border-cargo-400 bg-cargo-400 text-ink-950' : 'border-current/30')}>
                {checked && <Check className="h-3 w-3" strokeWidth={3} aria-hidden="true" />}
            </span>
            {label}
        </label>
    );
}

export function Honeypot({ value, onChange }: { value: string; onChange: (v: string) => void }) {
    return (
        <div aria-hidden="true" className="absolute -left-[9999px] h-px w-px overflow-hidden">
            <label>
                Website
                <input type="text" name="website" tabIndex={-1} autoComplete="off" value={value} onChange={(e) => onChange(e.target.value)} />
            </label>
        </div>
    );
}

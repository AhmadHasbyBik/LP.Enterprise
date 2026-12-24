import { usePage } from '@inertiajs/react';
import { useCallback } from 'react';
import type { SharedProps } from '@/types';

type Replacements = Record<string, string | number>;

export function translate(dict: Record<string, any>, key: string, replacements: Replacements = {}): string {
    const value = key.split('.').reduce<any>((acc, part) => (acc && typeof acc === 'object' ? acc[part] : undefined), dict);

    if (typeof value !== 'string') {
        return key;
    }

    return Object.entries(replacements).reduce((text, [k, v]) => text.replaceAll(`:${k}`, String(v)), value);
}

/** Akses kamus UI (lang/{locale}/site.php) yang dibagikan lewat Inertia. */
export function useT() {
    const { t } = usePage<SharedProps>().props;

    return useCallback((key: string, replacements?: Replacements) => translate(t, key, replacements), [t]);
}

/** Mengambil nilai mentah (array/objek) dari kamus. */
export function useTRaw<T = unknown>(key: string): T | undefined {
    const { t } = usePage<SharedProps>().props;

    return key.split('.').reduce<any>((acc, part) => (acc && typeof acc === 'object' ? acc[part] : undefined), t) as T | undefined;
}

export function useLocale() {
    return usePage<SharedProps>().props.locale;
}

export function formatNumber(value: number, locale: string, decimals = 0): string {
    return new Intl.NumberFormat(locale === 'id' ? 'id-ID' : 'en-GB', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(value);
}

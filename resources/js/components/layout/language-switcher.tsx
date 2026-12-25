import { Link, usePage } from '@inertiajs/react';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

const labels: Record<string, { short: string; name: string }> = {
    id: { short: 'ID', name: 'Bahasa Indonesia' },
    en: { short: 'EN', name: 'English' },
};

/** Pengalih bahasa: menuju halaman padanan (hreflang) atau beranda bahasa tujuan. */
export function LanguageSwitcher({ className }: { className?: string }) {
    const { locale, defaultLocale, seo } = usePage<SharedProps>().props;
    const t = useT();
    // Bahasa utama (tanpa prefix URL) selalu ditampilkan lebih dulu.
    const codes = Object.keys(labels).sort((a, b) => Number(b === defaultLocale) - Number(a === defaultLocale));

    return (
        <nav aria-label={t('nav.language')} className={cn('flex items-center gap-1 font-mono text-xs', className)}>
            {codes.map((code, i) => {
                const href = seo?.urls?.[code as 'id' | 'en'] ?? (code === defaultLocale ? '/' : `/${code}`);
                const active = code === locale;

                return (
                    <span key={code} className="flex items-center gap-1">
                        {i > 0 && <span aria-hidden="true" className="opacity-40">/</span>}
                        {active ? (
                            <span aria-current="true" className="rounded-[2px] px-1.5 py-1 font-semibold ring-1 ring-current/25">
                                <span aria-hidden="true">{labels[code].short}</span>
                                <span className="sr-only">{labels[code].name}</span>
                            </span>
                        ) : (
                            <Link href={href} hrefLang={code} lang={code} className="rounded-[2px] px-1.5 py-1 opacity-60 transition-opacity hover:opacity-100" aria-label={t('a11y.switch_to', { lang: labels[code].name })}>
                                {labels[code].short}
                            </Link>
                        )}
                    </span>
                );
            })}
        </nav>
    );
}

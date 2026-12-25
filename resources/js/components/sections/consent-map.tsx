import { MapPin } from 'lucide-react';
import { useEffect, useState } from 'react';
import { getConsent, onConsentChange } from '@/lib/analytics';
import { useT } from '@/lib/i18n';

interface ConsentMapProps {
    name: string;
    lat: number;
    lng: number;
}

/**
 * Peta Google baru dimuat setelah pengunjung menyetujui cookie, atau saat ia sendiri
 * menekan "Tampilkan peta". Sebelum itu tidak ada request ke Google sama sekali.
 */
export function ConsentMap({ name, lat, lng }: ConsentMapProps) {
    const t = useT();
    const [show, setShow] = useState(false);
    const query = `${lat},${lng}`;

    useEffect(() => {
        if (getConsent() === 'granted') {
            setShow(true);
        }

        return onConsentChange((value) => {
            if (value === 'granted') {
                setShow(true);
            }
        });
    }, []);

    if (show) {
        return (
            <iframe
                title={t('contact.map_title', { name })}
                src={`https://maps.google.com/maps?q=${query}&z=15&output=embed`}
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
                className="aspect-[16/10] w-full border-0 grayscale-[0.6]"
            />
        );
    }

    return (
        <div className="relative grid aspect-[16/10] w-full place-items-center overflow-hidden bg-[var(--site-fg)]/[0.04] p-6 text-center">
            <div aria-hidden="true" className="absolute inset-0 opacity-70 [background-image:radial-gradient(circle_at_1px_1px,var(--site-line)_1px,transparent_1.4px)] [background-size:1rem_1rem] [mask-image:radial-gradient(ellipse_at_center,#000_30%,transparent_80%)]" />
            <div className="relative max-w-[30ch]">
                <span aria-hidden="true" className="relative mx-auto grid h-10 w-10 place-items-center rounded-full bg-cargo-400 text-ink-950 shadow-[0_0_0_8px_rgb(255_202_31/0.15)]">
                    <MapPin className="h-4 w-4" />
                </span>
                <p className="mt-4 text-sm text-[var(--site-muted)]">{t('contact.map_consent')}</p>
                <button
                    type="button"
                    onClick={() => setShow(true)}
                    className="mt-4 rounded-full bg-[var(--site-fg)] px-4 py-2 text-sm font-medium text-[var(--site-bg)] transition-colors hover:bg-cargo-400 hover:text-ink-950"
                    aria-label={`${t('contact.map_load')}: ${name}`}
                >
                    {t('contact.map_load')}
                </button>
            </div>
        </div>
    );
}

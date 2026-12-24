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
        <div className="grid aspect-[16/10] w-full place-items-center bg-ink-950/[0.04] p-6 text-center">
            <div className="max-w-[30ch]">
                <MapPin className="mx-auto h-5 w-5 text-[var(--site-accent)]" aria-hidden="true" />
                <p className="mt-3 text-sm text-[var(--site-muted)]">{t('contact.map_consent')}</p>
                <button
                    type="button"
                    onClick={() => setShow(true)}
                    className="mt-4 rounded-full bg-ink-950 px-4 py-2 text-sm font-medium text-paper-50 transition-colors hover:bg-ink-800"
                    aria-label={`${t('contact.map_load')}: ${name}`}
                >
                    {t('contact.map_load')}
                </button>
            </div>
        </div>
    );
}

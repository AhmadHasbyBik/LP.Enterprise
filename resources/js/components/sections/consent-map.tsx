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
        <div className="relative grid aspect-[16/10] w-full place-items-center overflow-hidden bg-paper-50 p-6 text-center">
            {/* Pelat peta: kisi koordinat tipis dan penanda lokasi, tanpa memuat Google */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0 [background-image:linear-gradient(to_right,var(--site-line)_1px,transparent_1px),linear-gradient(to_bottom,var(--site-line)_1px,transparent_1px)] [background-size:2.5rem_2.5rem] [mask-image:radial-gradient(circle_at_center,#000_30%,transparent_80%)]" />
            <span aria-hidden="true" className="absolute top-1/2 left-1/2 h-24 w-24 -translate-x-1/2 -translate-y-1/2 rounded-full border border-lime-500/40" />
            <div className="relative max-w-[30ch]">
                <MapPin className="mx-auto h-5 w-5 text-lime-700" aria-hidden="true" />
                <p className="mt-3 text-[0.85rem] text-[var(--site-muted)]">{t('contact.map_consent')}</p>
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

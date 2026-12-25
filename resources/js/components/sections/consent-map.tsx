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
 * menekan "Tampilkan peta". Sebelum itu tidak ada request ke Google sama sekali;
 * yang tampil adalah denah situasi bergaya cetak biru dengan penanda lokasi.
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
        <div className="relative aspect-[16/10] w-full overflow-hidden bg-steel-800 text-paper-100">
            {/* denah situasi dekoratif; viewBox 16:10 sama dengan kotak, jadi koordinat SVG = posisi persen */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.06)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.06)_1px,transparent_1px)] [background-size:1.25rem_1.25rem]" />
                <svg viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice" className="absolute inset-0 h-full w-full text-paper-100" fill="none">
                    <path d="M-10 120C60 110 120 140 190 130S300 100 340 108" stroke="currentColor" strokeOpacity={0.18} strokeWidth={10} />
                    <path d="M215 -10L190 210" stroke="currentColor" strokeOpacity={0.12} strokeWidth={7} />
                    <path d="M24 18H104V70H24ZM232 24H300V78H232ZM40 92H96V112H40Z" stroke="currentColor" strokeOpacity={0.3} />
                    <path d="M160 0V200M0 70H320" stroke="#ff7f3a" strokeOpacity={0.35} strokeDasharray="3 4" />
                    <circle cx={160} cy={70} r={22} stroke="#ff7f3a" strokeOpacity={0.6} />
                </svg>
                <span className="absolute top-[35%] left-1/2 grid h-9 w-9 -translate-x-1/2 -translate-y-1/2 place-items-center bg-signal-400 text-ink-950">
                    <MapPin className="h-4 w-4" />
                </span>
            </div>
            <div className="absolute inset-x-0 bottom-0 flex items-center gap-4 border-t border-paper-100/15 bg-steel-900/90 px-4 py-3">
                <p className="min-w-0 flex-1 text-[0.75rem] leading-snug text-paper-100/80">{t('contact.map_consent')}</p>
                <button
                    type="button"
                    onClick={() => setShow(true)}
                    className="shrink-0 rounded-[2px] bg-paper-100 px-3.5 py-2 font-mono text-[0.68rem] tracking-[0.12em] text-ink-950 uppercase transition-colors hover:bg-signal-400"
                    aria-label={`${t('contact.map_load')}: ${name}`}
                >
                    {t('contact.map_load')}
                </button>
            </div>
        </div>
    );
}

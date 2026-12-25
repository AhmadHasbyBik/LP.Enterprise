import { usePage } from '@inertiajs/react';
import type { SharedProps } from '@/types';

/** "+7.600" (meter) → "+25′-0″" (kaki, dibulatkan). Awalan seperti ±, + atau "R " dipertahankan. */
function toFeet(label: string): string {
    return label.replace(
        /\d+\.\d+/,
        (metres) => `${Math.round(Number(metres) * 3.28084)}′-0″`,
    );
}

/**
 * Keterangan pada gambar kerja (SVG) mengikuti edisi situs: ukuran metrik dan istilah lokal di edisi Indonesia,
 * kaki-inci dan istilah Amerika di edisi internasional.
 */
export function useDrawing() {
    const { edition, locale } = usePage<SharedProps>().props;
    const intl = edition === 'intl';

    return {
        dim: (label: string) => (intl ? toFeet(label) : label),
        pick: (id: string, us: string) => (intl ? us : id),
        /** Kata yang mengikuti bahasa halaman; edisi Indonesia memakai istilah aslinya di semua bahasa. */
        word: (id: string, en: string) => (intl && locale === 'en' ? en : id),
    };
}

/** Padanan kode lembar edisi internasional: LY (layanan) → SV (services), SK (studi kasus) → CS, dan seterusnya. */
const US_CODES: Record<string, string> = {
    LY: 'SV',
    SK: 'CS',
    CL: 'FN',
    TK: 'AB',
    KR: 'JB',
    KT: 'CT',
    PS: 'TM',
    RK: 'AC',
    K: 'O',
    DOK: 'DOC',
};

let codes: Record<string, string> = {};

/** Dipanggil sekali oleh SiteLayout; edisi tidak berubah selama situs dibuka. */
export const setCodeEdition = (edition: SharedProps['edition']) => {
    codes = edition === 'intl' ? US_CODES : {};
};

/** "LY—03" → "SV—03" di edisi internasional; tidak berubah di edisi Indonesia. */
export const sheetCode = (code: string) =>
    code.replace(/^[A-Z]+/, (prefix) => codes[prefix] ?? prefix);

/*
 * Peta jaringan Nusantara versi lebar (viewBox 1200×440). Posisi hub kira-kira mengikuti
 * bujur–lintang kota sebenarnya, sehingga bentuk kepulauan terbaca tanpa menggambar pulau.
 * Dipakai bersama oleh panorama hero beranda dan peta jaringan halaman dalam.
 */
export const W = 1200;
export const H = 440;

export const HUBS: Record<string, [number, number, 'major' | 'minor']> = {
    MES: [130, 98, 'major'],
    PDG: [171, 207, 'minor'],
    PLM: [279, 256, 'minor'],
    PNK: [388, 184, 'minor'],
    JKT: [327, 333, 'major'],
    SRG: [415, 352, 'minor'],
    SUB: [471, 359, 'major'],
    DPS: [532, 393, 'minor'],
    BPN: [573, 215, 'major'],
    UPG: [634, 306, 'major'],
    KOE: [736, 412, 'minor'],
    MDC: [766, 146, 'minor'],
    AMQ: [848, 273, 'minor'],
    SOQ: [924, 206, 'major'],
    DJJ: [1120, 244, 'minor'],
};

export type Mode = 'road' | 'sea' | 'air';

export const ROUTES: { from: string; to: string; mode: Mode; bend?: number }[] = [
    { from: 'JKT', to: 'SRG', mode: 'road', bend: 0.12 },
    { from: 'SRG', to: 'SUB', mode: 'road', bend: 0.12 },
    { from: 'SUB', to: 'DPS', mode: 'road', bend: 0.2 },
    { from: 'PLM', to: 'JKT', mode: 'road', bend: 0.14 },
    { from: 'MES', to: 'PDG', mode: 'road', bend: -0.16 },
    { from: 'PDG', to: 'PLM', mode: 'road', bend: -0.14 },
    { from: 'JKT', to: 'PNK', mode: 'sea', bend: 0.18 },
    { from: 'SUB', to: 'BPN', mode: 'sea', bend: -0.18 },
    { from: 'SUB', to: 'UPG', mode: 'sea', bend: 0.16 },
    { from: 'UPG', to: 'AMQ', mode: 'sea', bend: 0.18 },
    { from: 'AMQ', to: 'SOQ', mode: 'sea', bend: -0.2 },
    { from: 'UPG', to: 'KOE', mode: 'sea', bend: -0.16 },
    { from: 'JKT', to: 'MES', mode: 'air', bend: -0.32 },
    { from: 'JKT', to: 'UPG', mode: 'air', bend: -0.3 },
    { from: 'BPN', to: 'MDC', mode: 'air', bend: -0.28 },
    { from: 'UPG', to: 'DJJ', mode: 'air', bend: -0.3 },
];

export function routePath(from: string, to: string, bend = 0.18): string {
    const [x1, y1] = HUBS[from];
    const [x2, y2] = HUBS[to];
    const mx = (x1 + x2) / 2;
    const my = (y1 + y2) / 2;
    const cx = mx + (y1 - y2) * bend;
    const cy = my - (x2 - x1) * bend;

    return `M${x1} ${y1} Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2} ${y2}`;
}

export const MODE_STYLE: Record<Mode, { stroke: string; dash?: string; width: number; comet: string; dur: number }> = {
    road: { stroke: 'url(#net-road)', width: 2, comet: '#ffca1f', dur: 4.2 },
    sea: { stroke: 'rgb(177 152 255 / 0.55)', dash: '1 7', width: 2.2, comet: '#d0c1ff', dur: 6.5 },
    air: { stroke: 'rgb(255 202 31 / 0.38)', dash: '6 6', width: 1.2, comet: '#ffe27a', dur: 5.2 },
};

const CITY_HUB: [RegExp, string][] = [
    [/medan/i, 'MES'],
    [/padang/i, 'PDG'],
    [/palembang/i, 'PLM'],
    [/pontianak/i, 'PNK'],
    [/jakarta|bekasi|tangerang|cikarang|bogor|depok/i, 'JKT'],
    [/semarang/i, 'SRG'],
    [/surabaya|sidoarjo|gresik/i, 'SUB'],
    [/denpasar|bali/i, 'DPS'],
    [/balikpapan/i, 'BPN'],
    [/makassar/i, 'UPG'],
    [/kupang/i, 'KOE'],
    [/manado/i, 'MDC'],
    [/ambon/i, 'AMQ'],
    [/sorong/i, 'SOQ'],
    [/jayapura/i, 'DJJ'],
];

/** Kode hub (gaya kode bandara) dari nama kota cabang; null bila kota tidak ada di peta. */
export function cityToHub(city: string | null | undefined): string | null {
    if (!city) {
        return null;
    }

    return CITY_HUB.find(([re]) => re.test(city))?.[1] ?? null;
}

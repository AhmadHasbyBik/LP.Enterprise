import { usePage } from '@inertiajs/react';
import { useMemo } from 'react';
import type { SharedProps } from '@/types';

/*
 * Peta jaringan versi lebar (viewBox 1200×440): Nusantara di edisi Indonesia, Amerika Serikat di
 * edisi internasional. Posisi hub kira-kira mengikuti bujur–lintang kota sebenarnya, sehingga
 * bentuk wilayahnya terbaca tanpa menggambar pulau atau pantai.
 * Dipakai bersama oleh panorama hero beranda dan peta jaringan halaman dalam.
 */
export const W = 1200;
export const H = 440;

type Hubs = Record<string, [number, number, 'major' | 'minor']>;

const HUBS_ID: Hubs = {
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

type NetworkRoute = { from: string; to: string; mode: Mode; bend?: number };

const ROUTES_ID: NetworkRoute[] = [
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

const HUBS_INTL: Hubs = {
    SEA: [119, 52, 'major'],
    OAK: [121, 209, 'minor'],
    LAX: [190, 269, 'major'],
    PHX: [308, 277, 'minor'],
    SLC: [309, 160, 'minor'],
    DEN: [437, 176, 'minor'],
    DFW: [582, 285, 'major'],
    HOU: [613, 334, 'minor'],
    MSP: [649, 93, 'minor'],
    CHI: [752, 142, 'major'],
    ATL: [812, 272, 'major'],
    SAV: [882, 306, 'minor'],
    MIA: [889, 397, 'minor'],
    NYC: [1002, 161, 'major'],
};

const ROUTES_INTL: NetworkRoute[] = [
    { from: 'OAK', to: 'LAX', mode: 'road', bend: 0.14 },
    { from: 'LAX', to: 'PHX', mode: 'road', bend: 0.12 },
    { from: 'PHX', to: 'DFW', mode: 'road', bend: -0.12 },
    { from: 'DFW', to: 'HOU', mode: 'road', bend: 0.2 },
    { from: 'DFW', to: 'ATL', mode: 'road', bend: 0.14 },
    { from: 'ATL', to: 'SAV', mode: 'road', bend: 0.16 },
    { from: 'SLC', to: 'DEN', mode: 'road', bend: 0.14 },
    { from: 'MSP', to: 'CHI', mode: 'road', bend: 0.14 },
    { from: 'CHI', to: 'ATL', mode: 'road', bend: 0.16 },
    { from: 'SEA', to: 'OAK', mode: 'sea', bend: -0.28 },
    { from: 'HOU', to: 'MIA', mode: 'sea', bend: -0.24 },
    { from: 'MIA', to: 'SAV', mode: 'sea', bend: -0.2 },
    { from: 'SAV', to: 'NYC', mode: 'sea', bend: -0.3 },
    { from: 'SEA', to: 'CHI', mode: 'air', bend: 0.12 },
    { from: 'LAX', to: 'DEN', mode: 'air', bend: 0.18 },
    { from: 'CHI', to: 'NYC', mode: 'air', bend: 0.28 },
];

function routePath(
    hubs: Hubs,
    { from, to, bend = 0.18 }: NetworkRoute,
): string {
    const [x1, y1] = hubs[from];
    const [x2, y2] = hubs[to];
    const mx = (x1 + x2) / 2;
    const my = (y1 + y2) / 2;
    const cx = mx + (y1 - y2) * bend;
    const cy = my - (x2 - x1) * bend;

    return `M${x1} ${y1} Q${cx.toFixed(1)} ${cy.toFixed(1)} ${x2} ${y2}`;
}

export const MODE_STYLE: Record<
    Mode,
    { stroke: string; dash?: string; width: number; comet: string; dur: number }
> = {
    road: { stroke: 'url(#net-road)', width: 2, comet: '#ffca1f', dur: 4.2 },
    sea: {
        stroke: 'rgb(177 152 255 / 0.55)',
        dash: '1 7',
        width: 2.2,
        comet: '#d0c1ff',
        dur: 6.5,
    },
    air: {
        stroke: 'rgb(255 202 31 / 0.38)',
        dash: '6 6',
        width: 1.2,
        comet: '#ffe27a',
        dur: 5.2,
    },
};

const CITY_HUB_ID: [RegExp, string][] = [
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

const CITY_HUB_INTL: [RegExp, string][] = [
    [/seattle|tacoma/i, 'SEA'],
    [/oakland|san francisco/i, 'OAK'],
    [/los angeles|long beach|wilmington/i, 'LAX'],
    [/phoenix/i, 'PHX'],
    [/salt lake/i, 'SLC'],
    [/denver/i, 'DEN'],
    [/dallas|fort worth/i, 'DFW'],
    [/houston/i, 'HOU'],
    [/minneapolis/i, 'MSP'],
    [/chicago/i, 'CHI'],
    [/atlanta/i, 'ATL'],
    [/savannah/i, 'SAV'],
    [/miami/i, 'MIA'],
    [/new york|newark|jersey city/i, 'NYC'],
];

/** Jaringan sesuai edisi situs (SITE_EDITION). `story` = urutan hub pada ilustrasi perjalanan kiriman. */
const NETWORKS = {
    id: {
        hubs: HUBS_ID,
        routes: ROUTES_ID,
        cities: CITY_HUB_ID,
        story: ['JKT', 'SUB', 'UPG', 'SOQ'],
    },
    intl: {
        hubs: HUBS_INTL,
        routes: ROUTES_INTL,
        cities: CITY_HUB_INTL,
        story: ['LAX', 'DFW', 'ATL', 'NYC'],
    },
};

export function useNetwork() {
    const { edition } = usePage<SharedProps>().props;

    return useMemo(() => {
        const { hubs, routes, cities, story } = NETWORKS[edition];

        return {
            hubs,
            story,
            routes: routes.map((r) => ({ ...r, path: routePath(hubs, r) })),
            /** Kode hub (gaya kode bandara) dari nama kota cabang; null bila kota tidak ada di peta. */
            cityToHub: (city: string | null | undefined): string | null =>
                city
                    ? (cities.find(([re]) => re.test(city))?.[1] ?? null)
                    : null,
        };
    }, [edition]);
}

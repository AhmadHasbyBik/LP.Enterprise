<?php

namespace App\Filament\Support;

use Filament\Support\Colors\Color;

/**
 * Palet merek Rangka untuk Filament (lihat resources/css/tokens.css).
 */
final class Brand
{
    /** @return array<string, array<int, string>> */
    public static function colors(): array
    {
        return [
            // Biru baja (cetak biru)
            'primary' => [
                50 => '#eef3f8', 100 => '#d7e2ee', 200 => '#afc5dc', 300 => '#84a5c6', 400 => '#5a84ac',
                500 => '#3a6690', 600 => '#264f78', 700 => '#1d3f60', 800 => '#15304b', 900 => '#0f2438', 950 => '#091726',
            ],
            // Netral abu beton dengan ujung gelap arang.
            'gray' => [
                50 => '#f6f6f5', 100 => '#ebebe9', 200 => '#d8d8d5', 300 => '#bcbdb9', 400 => '#999a96',
                500 => '#787975', 600 => '#5b5c59', 700 => '#3a4047', 800 => '#1f2327', 900 => '#16191c', 950 => '#101214',
            ],
            // Merah bata (bahaya), dibedakan dari oranye aksen.
            'danger' => [
                50 => '#fef3f2', 100 => '#fee4e2', 200 => '#fecdca', 300 => '#fda29b', 400 => '#f97066',
                500 => '#e04530', 600 => '#c23b22', 700 => '#b42318', 800 => '#912018', 900 => '#7a271a', 950 => '#55160c',
            ],
            // Oranye keselamatan
            'warning' => [
                50 => '#fff4ec', 100 => '#ffe4cf', 200 => '#ffc89f', 300 => '#ffa766', 400 => '#ff8a35',
                500 => '#f26a0f', 600 => '#a94400', 700 => '#933b00', 800 => '#763104', 900 => '#5c2707', 950 => '#3a1803',
            ],
            'success' => Color::hex('#2f8a57'),
            'info' => Color::hex('#2f7d95'),
        ];
    }
}

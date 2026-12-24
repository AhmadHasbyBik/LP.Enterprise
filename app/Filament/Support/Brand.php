<?php

namespace App\Filament\Support;

use Filament\Support\Colors\Color;

/**
 * Palet merek Saka untuk Filament (lihat resources/css/tokens.css).
 */
final class Brand
{
    /** @return array<string, array<int, string>> */
    public static function colors(): array
    {
        return [
            // Hijau Saka
            'primary' => [
                50 => '#eef5f1', 100 => '#d6e7dd', 200 => '#afcfbd', 300 => '#80b198', 400 => '#4f8c70',
                500 => '#2f6e55', 600 => '#1f5744', 700 => '#164536', 800 => '#11362b', 900 => '#0d2921', 950 => '#071812',
            ],
            // Netral hangat (stone) dengan ujung gelap bernuansa tinta hijau-hitam.
            'gray' => [
                50 => '#f7f7f4', 100 => '#ecece7', 200 => '#d9dad3', 300 => '#bdbfb6', 400 => '#999c92',
                500 => '#787c72', 600 => '#5e6259', 700 => '#3a4740', 800 => '#1a2823', 900 => '#111c18', 950 => '#0b1310',
            ],
            // Vermilion
            'danger' => [
                50 => '#fff2ed', 100 => '#ffe1d6', 200 => '#ffc0aa', 300 => '#ff9773', 400 => '#f6703f',
                500 => '#e5532d', 600 => '#b0361a', 700 => '#a33318', 800 => '#842b18', 900 => '#6c2717', 950 => '#3d130a',
            ],
            // Oker / kunyit
            'warning' => Color::hex('#c98a1b'),
            // Hijau daun (lebih segar dari primer)
            'success' => Color::hex('#3a9a62'),
            // Biru petrol (bukan ungu-biru)
            'info' => Color::hex('#3b7d8f'),
        ];
    }
}

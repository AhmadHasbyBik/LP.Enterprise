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
            // Biru kobalt (cetak biru modern)
            'primary' => [
                50 => '#eef4ff', 100 => '#dbe6fe', 200 => '#bcd0fd', 300 => '#8eb0fb', 400 => '#5d87f7',
                500 => '#3a6cf5', 600 => '#2753d8', 700 => '#1f42ad', 800 => '#1c3787', 900 => '#1a2f6b', 950 => '#111c42',
            ],
            // Netral abu dingin dengan ujung grafit.
            'gray' => [
                50 => '#f9fafb', 100 => '#f3f4f6', 200 => '#e5e7eb', 300 => '#d1d5db', 400 => '#9ca3af',
                500 => '#6b7280', 600 => '#4b5563', 700 => '#353b47', 800 => '#1a1e26', 900 => '#11141a', 950 => '#0a0c10',
            ],
            // Merah bata (bahaya), dibedakan dari oranye aksen.
            'danger' => [
                50 => '#fef3f2', 100 => '#fee4e2', 200 => '#fecdca', 300 => '#fda29b', 400 => '#f97066',
                500 => '#e04530', 600 => '#c23b22', 700 => '#b42318', 800 => '#912018', 900 => '#7a271a', 950 => '#55160c',
            ],
            // Oranye keselamatan
            'warning' => [
                50 => '#fff5ed', 100 => '#ffe8d4', 200 => '#ffcba6', 300 => '#ffa66d', 400 => '#ff7f3a',
                500 => '#ff6114', 600 => '#c24700', 700 => '#a33c00', 800 => '#7f2f02', 900 => '#632605', 950 => '#3a1803',
            ],
            'success' => Color::Green,
            'info' => Color::Sky,
        ];
    }
}

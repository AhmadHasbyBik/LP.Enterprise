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
                50 => '#ecfdf4', 100 => '#d1fae4', 200 => '#a6f2cb', 300 => '#6be3a8', 400 => '#2fcb82',
                500 => '#10ad69', 600 => '#078a54', 700 => '#076e45', 800 => '#08573a', 900 => '#074630', 950 => '#02281b',
            ],
            // Netral hangat (stone) dengan ujung gelap bernuansa tinta hijau-hitam.
            'gray' => [
                50 => '#f7f8f7', 100 => '#eef0ef', 200 => '#dde1df', 300 => '#c3c9c6', 400 => '#9aa29e',
                500 => '#79817d', 600 => '#5d6561', 700 => '#3a4740', 800 => '#12211a', 900 => '#0b1712', 950 => '#060f0b',
            ],
            // Lime
            'danger' => Color::Red,
            // Oker / kunyit
            'warning' => Color::Amber,
            // Hijau daun (lebih segar dari primer)
            'success' => Color::Green,
            // Biru petrol (bukan ungu-biru)
            'info' => Color::Sky,
        ];
    }
}

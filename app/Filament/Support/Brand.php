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
            // Moss Saka (chartreuse gelap)
            'primary' => [
                50 => '#f6f9e8', 100 => '#ebf1cc', 200 => '#d6e39b', 300 => '#b8cd62', 400 => '#97b136',
                500 => '#7a951f', 600 => '#56700f', 700 => '#47600e', 800 => '#3a4d10', 900 => '#2f3f10', 950 => '#1a2408',
            ],
            // Netral hangat (stone) dengan ujung gelap bernuansa tinta hitam pekat.
            'gray' => [
                50 => '#f8f8f6', 100 => '#efefec', 200 => '#dfdfda', 300 => '#c6c6bf', 400 => '#9e9e96',
                500 => '#7d7d75', 600 => '#61615a', 700 => '#3e3e39', 800 => '#181a12', 900 => '#11130e', 950 => '#0a0b08',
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

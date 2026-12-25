<?php

namespace App\Filament\Support;

use Filament\Support\Colors\Color;

/**
 * Palet merek Arus untuk Filament (lihat resources/css/tokens.css).
 */
final class Brand
{
    /** @return array<string, array<int, string>> */
    public static function colors(): array
    {
        return [
            // Ungu Arus (violet)
            'primary' => [
                50 => '#f3efff', 100 => '#e7dfff', 200 => '#d0c1ff', 300 => '#b198ff', 400 => '#8f6cf8',
                500 => '#7246e8', 600 => '#5429c4', 700 => '#4721a6', 800 => '#3a1b85', 900 => '#2d1766', 950 => '#1b0e40',
            ],
            // Netral abu kabut dengan ujung tinta malam.
            'gray' => [
                50 => '#f6f7f9', 100 => '#eceef2', 200 => '#d9dce4', 300 => '#bcc0cc', 400 => '#9599a8',
                500 => '#737888', 600 => '#565b6b', 700 => '#3e355e', 800 => '#211a38', 900 => '#161127', 950 => '#0e0a1a',
            ],
            'danger' => [
                50 => '#fef3f2', 100 => '#fee4e2', 200 => '#fecdca', 300 => '#fda29b', 400 => '#f97066',
                500 => '#f04438', 600 => '#d92d20', 700 => '#b42318', 800 => '#912018', 900 => '#7a271a', 950 => '#55160c',
            ],
            // Kuning kargo
            'warning' => [
                50 => '#fffbea', 100 => '#fff3c4', 200 => '#ffe785', 300 => '#ffd84a', 400 => '#ffca1f',
                500 => '#f5b400', 600 => '#b98500', 700 => '#8a6100', 800 => '#704f00', 900 => '#573d00', 950 => '#3d2b00',
            ],
            'success' => Color::hex('#12a36d'),
            'info' => Color::hex('#0e8fb3'),
        ];
    }
}

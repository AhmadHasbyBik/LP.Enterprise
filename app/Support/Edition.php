<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Edisi situs: "id" (bawaan) atau "intl" (Inggris sebagai bahasa utama). Diatur lewat SITE_EDITION
 * di .env dan config/site.php; jangan membaca env() langsung agar aman dengan config:cache.
 */
final class Edition
{
    public static function isIntl(): bool
    {
        return config('site.edition') === 'intl';
    }

    /** Bahasa utama: beranda situs, panel admin, dan email notifikasi. */
    public static function locale(): string
    {
        return config('site.default_locale');
    }

    /** Pilih teks per edisi, untuk contoh isian dan kata yang padanannya bergantung konteks. */
    public static function pick(string $id, string $intl): string
    {
        return self::isIntl() ? $intl : $id;
    }

    public static function timezone(): string
    {
        return config('site.timezone');
    }

    /** Slug panel admin / tipe pratinjau sesuai edisi (lihat config/site.php → intl_slugs). */
    public static function slug(string $slug): string
    {
        return self::isIntl() ? (config('site.intl_slugs')[$slug] ?? $slug) : $slug;
    }

    /** Waktu bisnis lengkap dengan zona waktunya, mis. "25 Des 2026, 14:05 WIB" / "Dec 25, 2026, 2:05 PM EST". */
    public static function stamp(?CarbonInterface $at, string $format = 'd F Y, H:i'): string
    {
        $local = $at?->timezone(self::timezone());

        return $local ? $local->translatedFormat(__($format)).' '.($local->timezoneName === 'Asia/Jakarta' ? 'WIB' : $local->format('T')) : '';
    }

    public static function number(int|float $value, int $decimals = 0): string
    {
        return self::isIntl() ? number_format($value, $decimals) : number_format($value, $decimals, ',', '.');
    }
}

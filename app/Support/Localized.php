<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Helper URL multibahasa. Rute publik bernama "{locale}.{nama}" (lihat config/site.php).
 */
class Localized
{
    public static function locales(): array
    {
        return config('site.locales');
    }

    public static function default(): string
    {
        return config('site.default_locale');
    }

    public static function route(string $name, array $parameters = [], ?string $locale = null, bool $absolute = true): string
    {
        $locale ??= app()->getLocale();

        return route("{$locale}.{$name}", $parameters, $absolute);
    }

    public static function has(string $name, ?string $locale = null): bool
    {
        return Route::has(($locale ?? app()->getLocale()).".{$name}");
    }

    /** Awal path sebuah rute (sebelum {slug}) beserta prefix bahasanya, mis. "/layanan/" atau "/en/services/". */
    public static function prefix(string $name, string $locale): string
    {
        $path = Str::before(config('site.routes')[$name][$locale], '{');

        return '/'.($locale === self::default() ? '' : $locale.'/').$path;
    }

    /** Nama parameter filter kategori di halaman Wawasan. Edisi Indonesia selalu memakai "kategori" pada tautannya. */
    public static function categoryParam(): string
    {
        return Edition::isIntl() && app()->getLocale() !== 'id' ? 'category' : 'kategori';
    }

    /**
     * URL alternatif per bahasa untuk halaman saat ini.
     *
     * @param  array<string, array>|callable(string): ?array  $parameters  parameter per bahasa, atau callback(locale) → parameter|null
     * @return array<string, string>
     */
    public static function alternates(string $name, array|callable $parameters = []): array
    {
        $urls = [];

        foreach (self::locales() as $locale) {
            $params = is_callable($parameters) ? $parameters($locale) : ($parameters[$locale] ?? $parameters);

            if ($params === null) {
                continue;
            }

            $urls[$locale] = self::route($name, $params, $locale);
        }

        return $urls;
    }
}

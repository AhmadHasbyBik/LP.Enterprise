<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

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

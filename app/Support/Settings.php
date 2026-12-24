<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Pengaturan situs (tabel `settings`, key → json). Di-cache dan dibersihkan otomatis.
 */
class Settings
{
    protected static ?array $memo = null;

    public static function all(): array
    {
        if (static::$memo !== null) {
            return static::$memo;
        }

        try {
            $load = fn () => Setting::query()->pluck('value', 'key')->all();

            $values = app()->runningUnitTests()
                ? $load()
                : Cache::remember('settings:v'.ContentCache::version(), ContentCache::TTL, $load);
        } catch (Throwable) {
            $values = [];
        }

        return static::$memo = array_replace(static::defaults(), $values);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return data_get(static::all(), $key, $default);
    }

    /** Nilai terjemahan ({"id": "...", "en": "..."}) untuk bahasa aktif dengan fallback. */
    public static function t(string $key, ?string $locale = null, mixed $default = null): mixed
    {
        $value = static::get($key, $default);
        $locale ??= app()->getLocale();

        if (is_array($value) && (array_key_exists('id', $value) || array_key_exists('en', $value))) {
            return $value[$locale] ?? $value[config('site.default_locale')] ?? $default;
        }

        return $value;
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        static::flush();
    }

    public static function flush(): void
    {
        static::$memo = null;
        ContentCache::flush();
    }

    public static function defaults(): array
    {
        return [
            'company_name' => config('app.name'),
            'brand_name' => config('app.name'),
            'tagline' => ['id' => '', 'en' => ''],
            'description' => ['id' => '', 'en' => ''],
            'email' => null,
            'lead_email' => config('site.lead_notification_email'),
            'careers_email' => null,
            'phone' => null,
            'whatsapp' => null,
            'whatsapp_message' => ['id' => '', 'en' => ''],
            'hours' => ['id' => '', 'en' => ''],
            'founded_year' => null,
            'branches' => [],
            'socials' => [],
            'ga4_id' => null,
            'meta_pixel_id' => null,
            'google_site_verification' => null,
            'default_og_image' => null,
            'seo_title_suffix' => null,
            'appearance' => [
                'preloader' => true,
                'custom_cursor' => true,
                'smooth_scroll' => true,
                'whatsapp_button' => true,
                'hero_video' => null,
                'hero_poster' => null,
            ],
            'cookie_banner' => true,
        ];
    }
}

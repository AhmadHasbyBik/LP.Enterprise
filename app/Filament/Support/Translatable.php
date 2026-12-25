<?php

namespace App\Filament\Support;

use App\Filament\Concerns\InteractsWithTranslations;
use Closure;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

/**
 * Tab bahasa (ID/EN) untuk atribut spatie/laravel-translatable.
 *
 * Pemakaian:
 *   Translatable::tabs(fn (string $locale, bool $required) => [
 *       TextInput::make("title.{$locale}")->label('Judul')->required($required),
 *   ])
 *
 * Field memakai path "atribut.locale" sehingga state form = ['title' => ['id' => .., 'en' => ..]].
 * Model menerima array asosiatif tersebut lewat setAttribute() → setTranslations().
 * Saat mengisi form, gunakan trait {@see InteractsWithTranslations}
 * (atau Translatable::fill()) agar setiap atribut terisi lengkap per bahasa.
 */
final class Translatable
{
    /** @return array<string, string> */
    public static function locales(): array
    {
        return array_map(fn (string $name): string => __($name), config('site.locale_names', ['id' => 'Bahasa Indonesia', 'en' => 'English']));
    }

    public static function default(): string
    {
        return config('site.default_locale', 'id');
    }

    /** Bahasa kedua situs (terjemahan opsional). */
    public static function secondary(): string
    {
        return collect(self::locales())->keys()->first(fn (string $locale): bool => ! self::isDefault($locale));
    }

    public static function isDefault(string $locale): bool
    {
        return $locale === self::default();
    }

    /**
     * @param  Closure(string $locale, bool $required): array<mixed>  $fields
     */
    public static function tabs(Closure $fields, ?string $id = null): Tabs
    {
        $tabs = [];

        foreach (self::locales() as $locale => $name) {
            $required = self::isDefault($locale);

            $tabs[] = Tab::make($name)
                ->key(($id ?? 'translations').'-'.$locale)
                ->icon(Heroicon::OutlinedLanguage)
                ->badge($required ? __('Wajib') : __('Opsional'))
                ->badgeColor($required ? 'primary' : 'gray')
                ->schema($fields($locale, $required));
        }

        return Tabs::make(__('Bahasa'))
            ->key($id ?? 'translations')
            ->extraAttributes(['class' => 'saka-locale-tabs'])
            ->tabs($tabs);
    }

    /**
     * Lengkapi data form dengan seluruh terjemahan setiap atribut.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function fill(Model $record, array $data): array
    {
        if (! method_exists($record, 'getTranslatableAttributes')) {
            return $data;
        }

        foreach ($record->getTranslatableAttributes() as $attribute) {
            $translations = $record->getTranslations($attribute);
            $isList = collect($translations)->contains(fn ($value) => is_array($value));

            foreach (array_keys(self::locales()) as $locale) {
                $translations[$locale] ??= $isList ? [] : null;
            }

            $data[$attribute] = $translations;
        }

        return $data;
    }

    /** Ambil nilai per bahasa dari string atau array {id, en}. */
    public static function pick(mixed $value, ?string $locale = null): ?string
    {
        $locale ??= self::default();

        if (is_array($value)) {
            $text = $value[$locale] ?? null;

            return filled($text) ? (string) $text : (filled($value[self::default()] ?? null) ? (string) $value[self::default()] : null);
        }

        return filled($value) ? (string) $value : null;
    }

    /**
     * Normalisasi nilai campuran (string | {id,en}) menjadi {id, en}.
     *
     * @return array<string, mixed>
     */
    public static function split(mixed $value): array
    {
        $out = [];

        foreach (array_keys(self::locales()) as $locale) {
            $out[$locale] = is_array($value) ? ($value[$locale] ?? null) : $value;
        }

        return $out;
    }
}

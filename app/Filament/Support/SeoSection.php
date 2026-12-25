<?php

namespace App\Filament\Support;

use App\Support\Edition;
use App\Support\Localized;
use App\Support\Settings;
use Closure;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

/**
 * Bagian SEO (kolom json `seo`) + gambar OG + pratinjau Google & kartu sosial langsung.
 */
final class SeoSection
{
    public const TITLE_MAX = 60;

    public const DESCRIPTION_MAX = 160;

    /**
     * @param  string  $titleField  atribut judul (translatable) sebagai fallback judul SEO
     * @param  string|null  $descriptionField  atribut ringkasan (translatable) sebagai fallback deskripsi
     * @param  string|null  $route  nama rute publik (tanpa prefix bahasa) yang menerima {slug}
     * @param  Closure(Get, string, ?Model): ?string|null  $url  pembuat URL khusus (mis. halaman statis)
     */
    public static function make(
        string $titleField = 'title',
        ?string $descriptionField = 'excerpt',
        ?string $route = null,
        ?Closure $url = null,
        bool $withOgImage = true,
    ): Section {
        $schema = [
            Translatable::tabs(fn (string $locale) => [
                TextInput::make("seo.title.{$locale}")
                    ->label(__('Judul SEO'))
                    ->placeholder(__('Kosongkan untuk memakai judul konten'))
                    ->maxLength(90)
                    ->live(debounce: 400)
                    ->hint(fn (?string $state): string => mb_strlen((string) $state).' / '.self::TITLE_MAX)
                    ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > self::TITLE_MAX ? 'danger' : 'gray'),
                Textarea::make("seo.description.{$locale}")
                    ->label(__('Deskripsi meta'))
                    ->placeholder(__('Kosongkan untuk memakai ringkasan'))
                    ->rows(3)
                    ->maxLength(300)
                    ->live(debounce: 400)
                    ->hint(fn (?string $state): string => mb_strlen((string) $state).' / '.self::DESCRIPTION_MAX)
                    ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > self::DESCRIPTION_MAX ? 'danger' : 'gray'),
                View::make('filament.components.seo-preview')
                    ->viewData(fn (Get $get, ?Model $record): array => self::previewData($get, $record, $locale, $titleField, $descriptionField, $route, $url)),
            ], 'seo-locales'),
            Toggle::make('seo.noindex')
                ->label(__('Sembunyikan dari mesin pencari (noindex)'))
                ->helperText(__('Aktifkan untuk halaman yang tidak ingin muncul di Google.')),
        ];

        if ($withOgImage) {
            $schema[] = MediaField::image('og', __('Gambar berbagi (Open Graph)'), helperText: __('Ukuran ideal 1200×630 px. Jika kosong, gambar sampul dipakai.'), aspectRatio: '1.91:1');
        }

        return Section::make(__('SEO & berbagi'))
            ->description(__('Judul dan deskripsi untuk Google serta pratinjau saat tautan dibagikan.'))
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->collapsible()
            ->schema($schema);
    }

    /**
     * @return array<string, mixed>
     */
    public static function previewData(Get $get, ?Model $record, string $locale, string $titleField, ?string $descriptionField, ?string $route, ?Closure $url): array
    {
        $pick = fn (?string $path): ?string => $path ? (filled($v = $get($path)) && is_string($v) ? $v : null) : null;

        $title = $pick("seo.title.{$locale}")
            ?? $pick("{$titleField}.{$locale}")
            ?? $pick("{$titleField}.".Translatable::default())
            ?? __('Judul halaman');

        $suffix = Settings::get('seo_title_suffix') ?: (' — '.(Settings::get('brand_name') ?: config('app.name')));

        $description = $pick("seo.description.{$locale}")
            ?? ($descriptionField ? strip_tags((string) ($pick("{$descriptionField}.{$locale}") ?? $pick("{$descriptionField}.".Translatable::default()))) : null)
            ?: (string) Settings::t('description', $locale, '');

        try {
            if ($url) {
                $link = $url($get, $locale, $record);
            } elseif ($route) {
                $slug = $pick("slug.{$locale}") ?? Str::slug((string) ($pick("{$titleField}.{$locale}") ?? $pick("{$titleField}.".Translatable::default()) ?? 'slug'));
                $link = Localized::route($route, ['slug' => $slug ?: 'slug'], $locale);
            } else {
                $link = url('/');
            }
        } catch (Throwable) {
            $link = url('/');
        }

        $image = null;

        if ($record && method_exists($record, 'ogImageUrl')) {
            try {
                $image = $record->ogImageUrl();
            } catch (Throwable) {
                $image = null;
            }
        }

        $image ??= ($default = Settings::get('default_og_image')) ? asset('storage/'.ltrim((string) $default, '/')) : null;

        return [
            'locale' => $locale,
            'seoTitle' => Str::limit($title.$suffix, 70),
            'socialTitle' => $title,
            'description' => Str::limit(trim(preg_replace('/\s+/', ' ', (string) $description)), 160),
            'url' => $link,
            'host' => parse_url((string) $link, PHP_URL_HOST) ?: Edition::pick('aruslogistik.co.id', 'www.example.com'),
            'breadcrumb' => trim((string) parse_url((string) $link, PHP_URL_PATH), '/'),
            'image' => $image,
            'titleLength' => mb_strlen($title.$suffix),
        ];
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;
use Stevebauman\Purify\Facades\Purify;

/**
 * Halaman statis (beranda, tentang, kontak, dst). `content` = blok terstruktur per bahasa.
 */
class Page extends Model implements HasMedia
{
    use HasResponsiveMedia, HasSeo, HasTranslations, LogsContentActivity, SanitizesRichText;

    public const KEYS = [
        'home' => 'Beranda',
        'about' => 'Tentang',
        'services' => 'Layanan',
        'cases' => 'Studi Kasus',
        'insights' => 'Wawasan',
        'careers' => 'Karier',
        'contact' => 'Kontak',
        'privacy' => 'Kebijakan Privasi',
    ];

    protected $fillable = ['key', 'title', 'subtitle', 'body', 'content', 'seo'];

    public array $translatable = ['title', 'subtitle', 'body'];

    protected array $richText = ['body'];

    protected array $mediaSlots = ['cover' => true, 'og' => true];

    protected function casts(): array
    {
        return ['content' => 'array'];
    }

    protected static function booted(): void
    {
        // Blok konten bertipe HTML (kunci "body") ikut dibersihkan dari XSS.
        static::saving(function (self $page): void {
            if (! $page->isDirty('content') || ! is_array($page->content)) {
                return;
            }

            $clean = function (array $data) use (&$clean): array {
                foreach ($data as $key => $value) {
                    if (is_array($value)) {
                        $data[$key] = $clean($value);
                    } elseif ($key === 'body' && is_string($value)) {
                        $data[$key] = Purify::clean($value);
                    }
                }

                return $data;
            };

            $page->content = $clean($page->content);
        });
    }

    public static function findByKey(string $key): ?self
    {
        return static::query()->where('key', $key)->first();
    }

    /** Blok konten untuk bahasa aktif (fallback ke bahasa default). */
    public function blocks(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $content = $this->content ?? [];

        return array_replace_recursive($content[config('site.default_locale')] ?? [], $content[$locale] ?? []);
    }

    public function block(string $key, mixed $default = null, ?string $locale = null): mixed
    {
        return data_get($this->blocks($locale), $key, $default);
    }

    public function routeName(): ?string
    {
        return match ($this->key) {
            'home' => 'home',
            'about' => 'about',
            'services' => 'services.index',
            'cases' => 'cases.index',
            'insights' => 'insights.index',
            'careers' => 'careers.index',
            'contact' => 'contact',
            'privacy' => 'privacy',
            default => null,
        };
    }
}

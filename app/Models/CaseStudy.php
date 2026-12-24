<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedSlug;
use App\Models\Concerns\HasPublishing;
use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class CaseStudy extends Model implements HasMedia
{
    use HasLocalizedSlug, HasPublishing, HasResponsiveMedia, HasSeo, HasTranslations, LogsContentActivity, SanitizesRichText;

    protected $fillable = [
        'service_id', 'testimonial_id', 'title', 'slug', 'client_name', 'industry', 'year', 'duration',
        'summary', 'challenge', 'solution', 'body', 'results', 'is_featured', 'status', 'published_at', 'sort', 'seo',
    ];

    public array $translatable = ['title', 'slug', 'industry', 'duration', 'summary', 'challenge', 'solution', 'body'];

    protected array $richText = ['challenge', 'solution', 'body'];

    protected array $mediaSlots = ['cover' => true, 'gallery' => false, 'og' => true, 'logo' => true];

    protected function casts(): array
    {
        return ['results' => 'array', 'is_featured' => 'boolean'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function testimonial(): BelongsTo
    {
        return $this->belongsTo(Testimonial::class);
    }

    /** Hasil (angka besar) untuk bahasa tertentu. */
    public function resultsFor(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return collect($this->results ?? [])->map(fn (array $r) => [
            'value' => (float) ($r['value'] ?? 0),
            'decimals' => (int) ($r['decimals'] ?? 0),
            'prefix' => self::pick($r['prefix'] ?? '', $locale),
            'suffix' => self::pick($r['suffix'] ?? '', $locale),
            'label' => self::pick($r['label'] ?? '', $locale),
        ])->all();
    }

    public static function pick(mixed $value, string $locale): string
    {
        if (is_array($value)) {
            return (string) ($value[$locale] ?? $value[config('site.default_locale')] ?? '');
        }

        return (string) $value;
    }
}

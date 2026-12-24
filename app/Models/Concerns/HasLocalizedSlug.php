<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Slug yang diterjemahkan (kolom JSON `slug`) — dibuat otomatis dari `title`/`name`.
 */
trait HasLocalizedSlug
{
    public static function bootHasLocalizedSlug(): void
    {
        static::saving(function (self $model): void {
            $source = $model->slugSourceAttribute();

            foreach (config('site.locales') as $locale) {
                $slug = $model->getTranslation('slug', $locale, false);
                $text = $model->getTranslation($source, $locale, false);

                if (blank($slug) && filled($text)) {
                    $slug = $text;
                }

                if (filled($slug)) {
                    $model->setTranslation('slug', $locale, $model->uniqueSlug(Str::slug($slug), $locale));
                }
            }
        });
    }

    protected function slugSourceAttribute(): string
    {
        return in_array('title', $this->translatable, true) ? 'title' : 'name';
    }

    protected function uniqueSlug(string $slug, string $locale): string
    {
        $base = Str::limit($slug, 90, '') ?: Str::lower(Str::random(6));
        $candidate = $base;
        $i = 2;

        while (static::query()
            ->where("slug->{$locale}", $candidate)
            ->when($this->exists, fn (Builder $q) => $q->whereKeyNot($this->getKey()))
            ->exists()) {
            $candidate = "{$base}-{$i}";
            $i++;
        }

        return $candidate;
    }

    public function scopeWhereSlug(Builder $query, string $slug, ?string $locale = null): Builder
    {
        $locale ??= app()->getLocale();

        return $query->where("slug->{$locale}", $slug);
    }

    public function slugFor(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $this->getTranslation('slug', $locale, false)
            ?: $this->getTranslation('slug', config('site.default_locale'), false);
    }
}

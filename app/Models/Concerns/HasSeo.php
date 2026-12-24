<?php

namespace App\Models\Concerns;

/**
 * Kolom `seo` (json): {"title": {"id": "", "en": ""}, "description": {...}, "noindex": false}.
 * Gambar OG memakai koleksi media `og` (fallback ke `cover`).
 */
trait HasSeo
{
    public function initializeHasSeo(): void
    {
        $this->mergeCasts(['seo' => 'array']);
    }

    public function seoTitle(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return data_get($this->seo, "title.{$locale}") ?: null;
    }

    public function seoDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return data_get($this->seo, "description.{$locale}") ?: null;
    }

    public function seoNoindex(): bool
    {
        return (bool) data_get($this->seo, 'noindex', false);
    }

    public function ogImageUrl(): ?string
    {
        if (! method_exists($this, 'getFirstMedia')) {
            return null;
        }

        $media = $this->getFirstMedia('og') ?: $this->getFirstMedia('cover');

        return $media?->hasGeneratedConversion('og') ? $media->getFullUrl('og') : $media?->getFullUrl();
    }
}

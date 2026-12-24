<?php

namespace App\Support;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Mengubah media menjadi data gambar responsif untuk React (<img srcset>).
 */
class MediaPresenter
{
    public const WIDTHS = ['sm' => 640, 'md' => 1024, 'lg' => 1600];

    public static function present(?Media $media, ?string $locale = null): ?array
    {
        if (! $media) {
            return null;
        }

        $locale ??= app()->getLocale();
        $srcset = [];

        foreach (self::WIDTHS as $name => $width) {
            if ($media->hasGeneratedConversion($name)) {
                $srcset[] = $media->getUrl($name).' '.min($width, (int) ($media->getCustomProperty('width') ?: $width)).'w';
            }
        }

        $src = $media->hasGeneratedConversion('md') ? $media->getUrl('md') : $media->getUrl();

        return [
            'src' => $src,
            'srcset' => implode(', ', array_unique($srcset)),
            'alt' => self::alt($media, $locale),
            'width' => (int) $media->getCustomProperty('width') ?: null,
            'height' => (int) $media->getCustomProperty('height') ?: null,
            'color' => $media->getCustomProperty('color'),
        ];
    }

    public static function alt(Media $media, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $alt = $media->getCustomProperty('alt');

        if (is_array($alt)) {
            return (string) ($alt[$locale] ?? $alt[config('site.default_locale')] ?? '');
        }

        return (string) ($alt ?? '');
    }
}

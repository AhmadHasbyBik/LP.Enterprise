<?php

namespace App\Models\Concerns;

use App\Support\MediaPresenter;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Media dengan konversi WebP otomatis (sm/md/lg) + gambar OG 1200×630.
 * Model mendefinisikan `protected array $mediaSlots = ['cover' => true]` (true = single file).
 */
trait HasResponsiveMedia
{
    use InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaSlots ?? ['cover' => true] as $name => $single) {
            $collection = $this->addMediaCollection($name)
                ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif']);

            if ($single) {
                $collection->singleFile();
            }
        }
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        foreach (MediaPresenter::WIDTHS as $name => $width) {
            $this->addMediaConversion($name)
                ->format('webp')
                ->quality(78)
                ->fit(Fit::Max, $width, $width * 2)
                ->nonQueued();
        }

        $this->addMediaConversion('og')
            ->format('jpg')
            ->quality(82)
            ->fit(Fit::Crop, 1200, 630)
            ->performOnCollections('cover', 'og', 'photo')
            ->nonQueued();

        $this->addMediaConversion('thumb')
            ->format('webp')
            ->quality(70)
            ->fit(Fit::Crop, 320, 240)
            ->nonQueued();
    }

    public function image(string $collection = 'cover', ?string $locale = null): ?array
    {
        return MediaPresenter::present($this->getFirstMedia($collection), $locale);
    }

    public function images(string $collection = 'gallery', ?string $locale = null): array
    {
        return $this->getMedia($collection)
            ->map(fn (Media $m) => MediaPresenter::present($m, $locale))
            ->filter()
            ->values()
            ->all();
    }
}

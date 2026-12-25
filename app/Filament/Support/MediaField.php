<?php

namespace App\Filament\Support;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Field unggah gambar (spatie media library) + teks alt wajib (ID/EN).
 *
 * Teks alt disimpan di custom_properties.alt = ['id' => .., 'en' => ..] pada setiap media
 * di koleksi tersebut — saat unggah baru (customProperties) maupun saat alt diubah
 * tanpa unggah ulang (saveRelationshipsUsing pada grup, berjalan setelah unggahan tersimpan).
 */
final class MediaField
{
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'];

    public const MAX_KB = 6144;

    public static function image(
        string $collection,
        ?string $label = null,
        bool $multiple = false,
        ?string $helperText = null,
        bool $required = false,
        ?string $aspectRatio = null,
    ): Group {
        $altPath = fn (string $locale): string => "media_alt.{$collection}.{$locale}";

        $upload = SpatieMediaLibraryFileUpload::make($collection)
            ->label($label ?? __('Gambar'))
            ->collection($collection)
            ->image()
            ->imageEditor()
            ->imageEditorAspectRatioOptions([null, '16:9', '4:3', '1:1', '1.91:1'])
            ->acceptedFileTypes(self::IMAGE_TYPES)
            ->maxSize(self::MAX_KB)
            ->required($required)
            ->helperText($helperText ?? __('JPG, PNG, WebP, atau AVIF, maks. 6 MB. Versi WebP dibuat otomatis.'))
            ->customProperties(fn (Get $get): array => ['alt' => [
                'id' => $get($altPath('id')),
                'en' => $get($altPath('en')),
            ]])
            ->live();

        if ($multiple) {
            $upload->multiple()->reorderable()->appendFiles()->panelLayout('grid');
        } else {
            $upload->imagePreviewHeight('200');

            if ($aspectRatio) {
                $upload->imageCropAspectRatio($aspectRatio);
            }
        }

        $altInput = fn (string $locale): TextInput => TextInput::make($altPath($locale))
            ->label(__('Teks alt').' ('.Translatable::locales()[$locale].')')
            ->placeholder($locale === 'id' ? __('Jelaskan isi gambar secara singkat') : 'Describe the image briefly')
            ->maxLength(180)
            ->dehydrated(false)
            ->required(fn (Get $get): bool => $locale === Translatable::default() && filled($get($collection)))
            ->validationMessages(['required' => __('Teks alt wajib diisi untuk aksesibilitas & SEO.')])
            ->afterStateHydrated(function (TextInput $component, ?Model $record) use ($collection, $locale): void {
                if (! $record instanceof HasMedia || ! $record->exists) {
                    return;
                }

                $alt = $record->getFirstMedia($collection)?->getCustomProperty('alt');
                $component->state(is_array($alt) ? ($alt[$locale] ?? null) : $alt);
            });

        return Group::make([
            $upload,
            Grid::make(['default' => 1, 'md' => 2])
                ->schema(array_map($altInput, array_keys(Translatable::locales())))
                ->visible(fn (Get $get): bool => filled($get($collection))),
        ])
            ->extraAttributes(['class' => 'saka-media-field'])
            ->columnSpanFull()
            ->saveRelationshipsUsing(function (Model $record, Get $get) use ($collection, $multiple, $altPath): void {
                if (! $record instanceof HasMedia) {
                    return;
                }

                $alt = ['id' => $get($altPath('id')), 'en' => $get($altPath('en'))];

                if (blank($alt['id']) && blank($alt['en'])) {
                    return;
                }

                $record->media()
                    ->where('collection_name', $collection)
                    ->get()
                    ->each(function (Media $media) use ($alt, $multiple): void {
                        $current = $media->getCustomProperty('alt');

                        // Galeri: alt dasar hanya untuk gambar yang belum punya alt (alt per gambar di Pustaka Media).
                        if ($multiple && is_array($current) && filled($current[Translatable::default()] ?? null)) {
                            return;
                        }

                        if ($current !== $alt) {
                            $media->setCustomProperty('alt', $alt)->save();
                        }
                    });
            });
    }
}

<?php

namespace App\Filament\Support;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * Field form yang dipakai berulang di resource konten.
 */
final class Fields
{
    /** Rich editor dengan toolbar yang sesuai HTML yang diizinkan Purify. */
    public static function richText(string $path, ?string $label = null): RichEditor
    {
        return RichEditor::make($path)
            ->label($label ?? __('Isi'))
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'strike', 'link'],
                ['h2', 'h3', 'blockquote'],
                ['bulletList', 'orderedList'],
                ['attachFiles'],
                ['undo', 'redo'],
            ])
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('editor')
            ->fileAttachmentsVisibility('public')
            ->extraInputAttributes(['style' => 'min-height: 16rem']);
    }

    /**
     * Judul translatable yang mengisi slug otomatis (selama slug belum diubah manual).
     */
    public static function titleWithSlug(string $locale, bool $required, string $attribute = 'title', ?string $label = null): TextInput
    {
        return TextInput::make("{$attribute}.{$locale}")
            ->label($label ?? __('Judul'))
            ->required($required)
            ->maxLength(180)
            ->live(onBlur: true)
            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) use ($locale): void {
                $currentSlug = $get("slug.{$locale}");

                if (blank($currentSlug) || $currentSlug === Str::slug((string) $old)) {
                    $set("slug.{$locale}", Str::slug((string) $state));
                }
            });
    }

    public static function slug(string $locale, ?string $prefix = null): TextInput
    {
        return TextInput::make("slug.{$locale}")
            ->label(__('Slug URL'))
            ->prefix($prefix)
            ->maxLength(120)
            ->rules(['nullable', 'alpha_dash'])
            ->helperText(__('Dibuat otomatis dari judul. Hanya huruf kecil, angka, dan tanda hubung.'));
    }
}

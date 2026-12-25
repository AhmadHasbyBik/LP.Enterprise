<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\Fields;
use App\Filament\Support\MediaField;
use App\Filament\Support\Publishing;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
use App\Support\Edition;
use App\Support\Localized;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Konten layanan'))
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required),
                                Fields::slug($locale, Localized::prefix('services.show', $locale)),
                                Textarea::make("excerpt.{$locale}")->label(__('Ringkasan'))->rows(3)->maxLength(400)->required($required),
                                Fields::richText("problem.{$locale}", __('Masalah yang dihadapi klien')),
                                Fields::richText("approach.{$locale}", __('Pendekatan kami')),
                                Fields::richText("outcome.{$locale}", __('Hasil yang didapat')),
                            ], 'service-content'),
                        ]),
                    Section::make(__('Proses, keluaran & industri'))
                        ->icon(Heroicon::OutlinedQueueList)
                        ->collapsible()
                        ->schema([
                            Translatable::tabs(fn (string $locale) => [
                                Repeater::make("process.{$locale}")
                                    ->label(__('Tahapan proses'))
                                    ->schema([
                                        TextInput::make('title')->label(__('Tahap'))->required()->maxLength(80),
                                        Textarea::make('text')->label(__('Penjelasan'))->rows(2)->required(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                    ->addActionLabel(__('Tambah tahap'))
                                    ->reorderableWithButtons()
                                    ->collapsible()
                                    ->defaultItems(0),
                                Repeater::make("deliverables.{$locale}")
                                    ->label(__('Yang Anda terima (deliverables)'))
                                    ->simple(TextInput::make('value')->required()->maxLength(200))
                                    ->addActionLabel(__('Tambah keluaran'))
                                    ->reorderableWithButtons()
                                    ->defaultItems(0),
                                TagsInput::make("industries.{$locale}")
                                    ->label(__('Industri yang dilayani'))
                                    ->placeholder(__('Ketik lalu Enter')),
                            ], 'service-lists'),
                        ]),
                    Section::make(__('Angka unggulan'))
                        ->description(__('Ditampilkan sebagai angka besar beranimasi di halaman layanan.'))
                        ->icon(Heroicon::OutlinedChartBar)
                        ->collapsible()
                        ->schema([self::statsRepeater('highlights')]),
                    SeoSection::make(descriptionField: 'excerpt', route: 'services.show'),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section([
                        Toggle::make('is_featured')->label(__('Tampilkan di beranda (unggulan)')),
                    ]),
                    Section::make(__('Identitas'))
                        ->icon(Heroicon::OutlinedTag)
                        ->schema([
                            TextInput::make('key')
                                ->label(__('Kunci internal'))
                                ->helperText(__('Opsional, dipakai kode situs (mis. compliance).'))
                                ->alphaDash()
                                ->maxLength(64)
                                ->unique(ignoreRecord: true),
                            TextInput::make('icon')
                                ->label(__('Ikon'))
                                ->helperText(__('Nama ikon Lucide, mis. ClipboardCheck, Scale, Network.'))
                                ->maxLength(64),
                        ]),
                    Section::make(__('Gambar sampul'))
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([MediaField::image('cover', __('Sampul'), aspectRatio: null)]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    /**
     * Repeater angka (nilai, awalan, akhiran & label per bahasa). Dipakai layanan & studi kasus.
     */
    public static function statsRepeater(string $name): Repeater
    {
        return Repeater::make($name)
            ->hiddenLabel()
            ->schema([
                Grid::make(['default' => 2, 'md' => 4])->schema([
                    TextInput::make('value')->label(__('Nilai'))->numeric()->required(),
                    TextInput::make('decimals')->label(__('Desimal'))->numeric()->minValue(0)->maxValue(3)->default(0),
                    ...self::perLocale('prefix', __('Awalan'), 12),
                    ...self::perLocale('suffix', __('Akhiran'), 16),
                ]),
                Grid::make(['default' => 1, 'md' => 2])->schema(self::perLocale('label', __('Label'), 120, required: true)),
            ])
            ->itemLabel(fn (array $state): ?string => trim(Translatable::pick($state['prefix'] ?? '').($state['value'] ?? '').Translatable::pick($state['suffix'] ?? '').' '.Translatable::pick($state['label'] ?? '')) ?: null)
            ->addActionLabel(__('Tambah angka'))
            ->reorderableWithButtons()
            ->collapsible()
            ->defaultItems(0);
    }

    /**
     * Satu isian per bahasa (bahasa utama lebih dulu), mis. "Awalan (ID)" dan "Awalan (EN)".
     *
     * @return array<int, TextInput>
     */
    private static function perLocale(string $key, string $label, int $max, bool $required = false): array
    {
        $examples = Edition::isIntl()
            ? ['prefix.en' => '$', 'suffix.en' => '%']
            : ['prefix.id' => 'Rp', 'suffix.id' => ' M', 'suffix.en' => ' bn'];

        return array_map(fn (string $locale): TextInput => TextInput::make("{$key}.{$locale}")
            ->label($label.' ('.strtoupper($locale).')')
            ->required($required && Translatable::isDefault($locale))
            ->maxLength($max)
            ->placeholder($examples["{$key}.{$locale}"] ?? null), array_keys(Translatable::locales()));
    }

    /**
     * Ubah item angka lama (awalan/akhiran/label berupa string) menjadi {id, en}.
     *
     * @param  array<int, array<string, mixed>>|null  $items
     * @return array<int, array<string, mixed>>
     */
    public static function normalizeStats(?array $items): array
    {
        return collect($items ?? [])->map(fn (array $item): array => [
            'value' => $item['value'] ?? null,
            'decimals' => (int) ($item['decimals'] ?? 0),
            'prefix' => Translatable::split($item['prefix'] ?? ''),
            'suffix' => Translatable::split($item['suffix'] ?? ''),
            'label' => Translatable::split($item['label'] ?? ''),
        ])->values()->all();
    }
}

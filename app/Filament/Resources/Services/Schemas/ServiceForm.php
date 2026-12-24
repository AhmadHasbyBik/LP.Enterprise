<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\Fields;
use App\Filament\Support\MediaField;
use App\Filament\Support\Publishing;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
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
                    Section::make('Konten layanan')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required),
                                Fields::slug($locale, $locale === 'id' ? '/layanan/' : '/en/services/'),
                                Textarea::make("excerpt.{$locale}")->label('Ringkasan')->rows(3)->maxLength(400)->required($required),
                                Fields::richText("problem.{$locale}", 'Masalah yang dihadapi klien'),
                                Fields::richText("approach.{$locale}", 'Pendekatan kami'),
                                Fields::richText("outcome.{$locale}", 'Hasil yang didapat'),
                            ], 'service-content'),
                        ]),
                    Section::make('Proses, keluaran & industri')
                        ->icon(Heroicon::OutlinedQueueList)
                        ->collapsible()
                        ->schema([
                            Translatable::tabs(fn (string $locale) => [
                                Repeater::make("process.{$locale}")
                                    ->label('Tahapan proses')
                                    ->schema([
                                        TextInput::make('title')->label('Tahap')->required()->maxLength(80),
                                        Textarea::make('text')->label('Penjelasan')->rows(2)->required(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                    ->addActionLabel('Tambah tahap')
                                    ->reorderableWithButtons()
                                    ->collapsible()
                                    ->defaultItems(0),
                                Repeater::make("deliverables.{$locale}")
                                    ->label('Yang Anda terima (deliverables)')
                                    ->simple(TextInput::make('value')->required()->maxLength(200))
                                    ->addActionLabel('Tambah keluaran')
                                    ->reorderableWithButtons()
                                    ->defaultItems(0),
                                TagsInput::make("industries.{$locale}")
                                    ->label('Industri yang dilayani')
                                    ->placeholder('Ketik lalu Enter'),
                            ], 'service-lists'),
                        ]),
                    Section::make('Angka unggulan')
                        ->description('Ditampilkan sebagai angka besar beranimasi di halaman layanan.')
                        ->icon(Heroicon::OutlinedChartBar)
                        ->collapsible()
                        ->schema([self::statsRepeater('highlights')]),
                    SeoSection::make(descriptionField: 'excerpt', route: 'services.show'),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section([
                        Toggle::make('is_featured')->label('Tampilkan di beranda (unggulan)'),
                    ]),
                    Section::make('Identitas')
                        ->icon(Heroicon::OutlinedTag)
                        ->schema([
                            TextInput::make('key')
                                ->label('Kunci internal')
                                ->helperText('Opsional, dipakai kode situs (mis. compliance).')
                                ->alphaDash()
                                ->maxLength(64)
                                ->unique(ignoreRecord: true),
                            TextInput::make('icon')
                                ->label('Ikon')
                                ->helperText('Nama ikon Lucide, mis. ClipboardCheck, Scale, Network.')
                                ->maxLength(64),
                        ]),
                    Section::make('Gambar sampul')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([MediaField::image('cover', 'Sampul', aspectRatio: null)]),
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
                    TextInput::make('value')->label('Nilai')->numeric()->required(),
                    TextInput::make('decimals')->label('Desimal')->numeric()->minValue(0)->maxValue(3)->default(0),
                    TextInput::make('prefix.id')->label('Awalan (ID)')->maxLength(12)->placeholder('Rp'),
                    TextInput::make('prefix.en')->label('Awalan (EN)')->maxLength(12),
                    TextInput::make('suffix.id')->label('Akhiran (ID)')->maxLength(16)->placeholder(' M'),
                    TextInput::make('suffix.en')->label('Akhiran (EN)')->maxLength(16)->placeholder(' bn'),
                ]),
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextInput::make('label.id')->label('Label (ID)')->required()->maxLength(120),
                    TextInput::make('label.en')->label('Label (EN)')->maxLength(120),
                ]),
            ])
            ->itemLabel(fn (array $state): ?string => trim(($state['prefix']['id'] ?? '').($state['value'] ?? '').($state['suffix']['id'] ?? '').' '.($state['label']['id'] ?? '')) ?: null)
            ->addActionLabel('Tambah angka')
            ->reorderableWithButtons()
            ->collapsible()
            ->defaultItems(0);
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

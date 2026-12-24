<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Filament\Support\Fields;
use App\Filament\Support\MediaField;
use App\Filament\Support\Publishing;
use App\Filament\Support\SeoSection;
use App\Filament\Support\Translatable;
use App\Models\Service;
use App\Models\Testimonial;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make('Cerita studi kasus')
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required),
                                Fields::slug($locale, $locale === 'id' ? '/studi-kasus/' : '/en/case-studies/'),
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make("industry.{$locale}")->label('Industri')->maxLength(120),
                                    TextInput::make("duration.{$locale}")->label('Durasi perikatan')->placeholder($locale === 'id' ? '9 bulan' : '9 months')->maxLength(60),
                                ]),
                                Textarea::make("summary.{$locale}")->label('Ringkasan')->rows(3)->maxLength(500)->required($required),
                                Fields::richText("challenge.{$locale}", 'Tantangan'),
                                Fields::richText("solution.{$locale}", 'Solusi'),
                                Fields::richText("body.{$locale}", 'Cerita lengkap'),
                            ], 'case-content'),
                        ]),
                    Section::make('Angka hasil')
                        ->description('Angka besar yang menghitung naik di halaman studi kasus.')
                        ->icon(Heroicon::OutlinedChartBar)
                        ->collapsible()
                        ->schema([ServiceForm::statsRepeater('results')]),
                    Section::make('Galeri')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->collapsible()
                        ->schema([MediaField::image('gallery', 'Foto galeri', multiple: true, helperText: 'Seret untuk mengurutkan. Teks alt di bawah dipakai untuk foto baru; ubah alt per foto di Pustaka Media.')]),
                    SeoSection::make(descriptionField: 'summary', route: 'cases.show'),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section([
                        Toggle::make('is_featured')->label('Unggulan (tampil di beranda)'),
                    ]),
                    Section::make('Klien & keterkaitan')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            TextInput::make('client_name')->label('Nama klien')->required()->maxLength(160),
                            TextInput::make('year')->label('Tahun')->numeric()->minValue(1990)->maxValue(2100),
                            Select::make('service_id')
                                ->label('Layanan terkait')
                                ->options(fn (): array => Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', 'id', false)])->all())
                                ->searchable()
                                ->placeholder('Pilih layanan'),
                            Select::make('testimonial_id')
                                ->label('Testimoni')
                                ->options(fn (): array => Testimonial::query()->orderBy('sort')->get()->mapWithKeys(fn (Testimonial $t) => [$t->id => trim($t->author_name.($t->company ? ' — '.$t->company : ''))])->all())
                                ->searchable()
                                ->placeholder('Tanpa testimoni'),
                            MediaField::image('logo', 'Logo klien'),
                        ]),
                    Section::make('Gambar sampul')
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([MediaField::image('cover', 'Sampul')]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}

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
use App\Support\Edition;
use App\Support\Localized;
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
                    Section::make(__('Cerita studi kasus'))
                        ->icon(Heroicon::OutlinedDocumentText)
                        ->schema([
                            Translatable::tabs(fn (string $locale, bool $required) => [
                                Fields::titleWithSlug($locale, $required),
                                Fields::slug($locale, Localized::prefix('cases.show', $locale)),
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make("industry.{$locale}")->label(__('Industri'))->maxLength(120),
                                    TextInput::make("duration.{$locale}")->label(__('Durasi perikatan'))->placeholder($locale === 'id' ? '9 bulan' : '9 months')->maxLength(60),
                                ]),
                                Textarea::make("summary.{$locale}")->label(__('Ringkasan'))->rows(3)->maxLength(500)->required($required),
                                Fields::richText("challenge.{$locale}", __('Tantangan')),
                                Fields::richText("solution.{$locale}", __('Solusi')),
                                Fields::richText("body.{$locale}", __('Cerita lengkap')),
                            ], 'case-content'),
                        ]),
                    Section::make(__('Angka hasil'))
                        ->description(__('Angka besar yang menghitung naik di halaman studi kasus.'))
                        ->icon(Heroicon::OutlinedChartBar)
                        ->collapsible()
                        ->schema([ServiceForm::statsRepeater('results')]),
                    Section::make(__('Galeri'))
                        ->icon(Heroicon::OutlinedPhoto)
                        ->collapsible()
                        ->schema([MediaField::image('gallery', __('Foto galeri'), multiple: true, helperText: __('Seret untuk mengurutkan. Teks alt di bawah dipakai untuk foto baru; ubah alt per foto di Pustaka Media.'))]),
                    SeoSection::make(descriptionField: 'summary', route: 'cases.show'),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Publishing::section([
                        Toggle::make('is_featured')->label(__('Unggulan (tampil di beranda)')),
                    ]),
                    Section::make(__('Klien & keterkaitan'))
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->schema([
                            TextInput::make('client_name')->label(__('Nama klien'))->required()->maxLength(160),
                            TextInput::make('year')->label(__('Tahun'))->numeric()->minValue(1990)->maxValue(2100),
                            Select::make('service_id')
                                ->label(__('Layanan terkait'))
                                ->options(fn (): array => Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', Edition::locale(), false)])->all())
                                ->searchable()
                                ->placeholder(__('Pilih layanan')),
                            Select::make('testimonial_id')
                                ->label(__('Testimoni'))
                                ->options(fn (): array => Testimonial::query()->orderBy('sort')->get()->mapWithKeys(fn (Testimonial $t) => [$t->id => trim($t->author_name.($t->company ? ' — '.$t->company : ''))])->all())
                                ->searchable()
                                ->placeholder(__('Tanpa testimoni')),
                            MediaField::image('logo', __('Logo klien')),
                        ]),
                    Section::make(__('Gambar sampul'))
                        ->icon(Heroicon::OutlinedPhoto)
                        ->schema([MediaField::image('cover', __('Sampul'))]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
use App\Models\Service;
use App\Support\Edition;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Kontak'))
                        ->icon(Heroicon::OutlinedUser)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('name')->label(__('Nama'))->required()->maxLength(255),
                            TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
                            TextInput::make('phone')->label(Edition::pick('Telepon / WhatsApp', 'Phone'))->tel()->maxLength(32),
                            TextInput::make('position')->label(__('Jabatan'))->maxLength(255),
                        ]),
                    Section::make(__('Perusahaan & kebutuhan'))
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('company')->label(__('Perusahaan'))->maxLength(255),
                            Select::make('company_size')->label(__('Jumlah karyawan'))->options(Lead::options('company_sizes')),
                            Select::make('service_id')
                                ->label(__('Layanan diminati'))
                                ->options(fn (): array => Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', Edition::locale(), false)])->all())
                                ->searchable(),
                            Select::make('budget')->label(__('Anggaran'))->options(Lead::options('budgets')),
                            Select::make('timeline')->label(__('Waktu mulai'))->options(Lead::options('timelines')),
                            CheckboxList::make('needs')
                                ->label(__('Kebutuhan'))
                                ->options(LeadFormat::needsOptions())
                                ->columns(2)
                                ->columnSpanFull(),
                            Textarea::make('message')->label(__('Pesan'))->rows(4)->columnSpanFull(),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Pipeline')
                        ->icon(Heroicon::OutlinedFunnel)
                        ->schema([
                            ToggleButtons::make('status')
                                ->label('Status')
                                ->options(LeadStatus::class)
                                ->default(LeadStatus::New)
                                ->required()
                                ->columns(2),
                            Select::make('assigned_to')
                                ->label(__('Penanggung jawab'))
                                ->options(fn (): array => LeadFormat::assignableOptions())
                                ->searchable()
                                ->placeholder(__('Belum ditugaskan')),
                            TextInput::make('value_estimate')
                                ->label(__('Estimasi nilai'))
                                ->numeric()
                                ->minValue(0)
                                ->prefix(config('site.currency_symbol'))
                                ->helperText(__('Perkiraan nilai perikatan (rupiah).')),
                        ]),
                    Section::make(__('Sumber'))
                        ->icon(Heroicon::OutlinedMegaphone)
                        ->schema([
                            Select::make('source')->label(__('Sumber'))->options(LeadSource::class)->default(LeadSource::Website)->required(),
                            Grid::make(2)->schema([
                                Select::make('locale')->label(__('Bahasa'))->options(['id' => __('Indonesia'), 'en' => 'English'])->default(Edition::locale()),
                            ]),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}

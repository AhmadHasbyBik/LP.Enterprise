<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
use App\Models\Service;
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
                    Section::make('Kontak')
                        ->icon(Heroicon::OutlinedUser)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('name')->label('Nama')->required()->maxLength(255),
                            TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
                            TextInput::make('phone')->label('Telepon / WhatsApp')->tel()->maxLength(32),
                            TextInput::make('position')->label('Jabatan')->maxLength(255),
                        ]),
                    Section::make('Perusahaan & kebutuhan')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('company')->label('Perusahaan')->maxLength(255),
                            Select::make('company_size')->label('Jumlah karyawan')->options(Lead::COMPANY_SIZES),
                            Select::make('service_id')
                                ->label('Layanan diminati')
                                ->options(fn (): array => Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', 'id', false)])->all())
                                ->searchable(),
                            Select::make('budget')->label('Anggaran')->options(Lead::BUDGETS),
                            Select::make('timeline')->label('Waktu mulai')->options(Lead::TIMELINES),
                            CheckboxList::make('needs')
                                ->label('Kebutuhan')
                                ->options(LeadFormat::needsOptions())
                                ->columns(2)
                                ->columnSpanFull(),
                            Textarea::make('message')->label('Pesan')->rows(4)->columnSpanFull(),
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
                                ->label('Penanggung jawab')
                                ->options(fn (): array => LeadFormat::assignableOptions())
                                ->searchable()
                                ->placeholder('Belum ditugaskan'),
                            TextInput::make('value_estimate')
                                ->label('Estimasi nilai')
                                ->numeric()
                                ->minValue(0)
                                ->prefix('Rp')
                                ->helperText('Perkiraan nilai perikatan (rupiah).'),
                        ]),
                    Section::make('Sumber')
                        ->icon(Heroicon::OutlinedMegaphone)
                        ->schema([
                            Select::make('source')->label('Sumber')->options(LeadSource::class)->default(LeadSource::Website)->required(),
                            Grid::make(2)->schema([
                                Select::make('locale')->label('Bahasa')->options(['id' => 'Indonesia', 'en' => 'English'])->default('id'),
                            ]),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}

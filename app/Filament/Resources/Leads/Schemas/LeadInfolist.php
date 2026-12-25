<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
use App\Support\Edition;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class LeadInfolist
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
                            TextEntry::make('name')->label(__('Nama'))->weight(FontWeight::SemiBold)->size('lg'),
                            TextEntry::make('position')->label(__('Jabatan'))->placeholder('—'),
                            TextEntry::make('email')->label('Email')->icon(Heroicon::OutlinedEnvelope)->copyable()->copyMessage(__('Email disalin')),
                            TextEntry::make('phone')->label(__('Telepon'))->icon(Heroicon::OutlinedPhone)->copyable()->copyMessage(__('Nomor disalin'))->placeholder('—'),
                        ]),
                    Section::make(__('Perusahaan & kebutuhan'))
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextEntry::make('company')->label(__('Perusahaan'))->placeholder('—'),
                            TextEntry::make('company_size')->label(__('Jumlah karyawan'))
                                ->formatStateUsing(fn (?string $state): ?string => $state ? __(':jumlah karyawan', ['jumlah' => Lead::options('company_sizes')[$state] ?? $state]) : null)
                                ->placeholder('—'),
                            TextEntry::make('service.title')->label(__('Layanan diminati'))
                                ->getStateUsing(fn (Lead $record): ?string => $record->service?->getTranslation('title', Edition::locale(), false))
                                ->placeholder('—'),
                            TextEntry::make('budget')->label(__('Anggaran'))
                                ->formatStateUsing(fn (?string $state): ?string => $state ? (Lead::options('budgets')[$state] ?? $state) : null)
                                ->placeholder('—'),
                            TextEntry::make('timeline')->label(__('Waktu mulai'))
                                ->formatStateUsing(fn (?string $state): ?string => $state ? (Lead::options('timelines')[$state] ?? $state) : null)
                                ->placeholder('—'),
                            TextEntry::make('needs')->label(__('Kebutuhan'))
                                ->getStateUsing(fn (Lead $record): array => $record->needsLabels())
                                ->badge()
                                ->color('primary')
                                ->placeholder('—'),
                            TextEntry::make('message')->label(__('Pesan'))
                                ->columnSpanFull()
                                ->prose()
                                ->placeholder(__('Tidak ada pesan.')),
                        ]),
                    Section::make(__('Riwayat perubahan'))
                        ->description(__('Perubahan status, penanggung jawab, dan nilai.'))
                        ->icon(Heroicon::OutlinedClock)
                        ->collapsible()
                        ->schema([
                            View::make('filament.crm.lead-activity')
                                ->viewData(fn (Lead $record): array => ['items' => LeadHistory::for($record)]),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Pipeline')
                        ->icon(Heroicon::OutlinedFunnel)
                        ->schema([
                            TextEntry::make('status')->label('Status')->badge(),
                            TextEntry::make('assignee.name')->label(__('Penanggung jawab'))->icon(Heroicon::OutlinedUserCircle)->placeholder(__('Belum ditugaskan')),
                            TextEntry::make('value_estimate')->label(__('Estimasi nilai'))
                                ->formatStateUsing(fn ($state): ?string => LeadFormat::rupiah($state))
                                ->weight(FontWeight::SemiBold)
                                ->placeholder(__('Belum diisi')),
                            TextEntry::make('created_at')->label(__('Masuk'))->dateTime(__('d M Y, H:i'))->since(),
                            TextEntry::make('last_contacted_at')->label(__('Terakhir dihubungi'))->since()->placeholder(__('Belum pernah')),
                            TextEntry::make('closed_at')->label(__('Ditutup'))->dateTime(__('d M Y'))->placeholder('—'),
                        ]),
                    Section::make(__('Atribusi'))
                        ->icon(Heroicon::OutlinedMegaphone)
                        ->collapsible()
                        ->schema([
                            TextEntry::make('source')->label(__('Sumber'))->badge(),
                            TextEntry::make('locale')->label(__('Bahasa formulir'))->formatStateUsing(fn (?string $state): string => $state === 'en' ? 'English' : __('Indonesia')),
                            TextEntry::make('landing_page')->label(__('Halaman masuk'))->placeholder('—')->copyable(),
                            TextEntry::make('referrer')->label(__('Perujuk'))->placeholder('—')->limit(60),
                            KeyValueEntry::make('utm')->label('UTM')
                                ->keyLabel('Parameter')->valueLabel(__('Nilai'))
                                ->visible(fn (Lead $record): bool => filled($record->utm)),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}

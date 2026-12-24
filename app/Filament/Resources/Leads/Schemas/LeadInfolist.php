<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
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
                    Section::make('Kontak')
                        ->icon(Heroicon::OutlinedUser)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextEntry::make('name')->label('Nama')->weight(FontWeight::SemiBold)->size('lg'),
                            TextEntry::make('position')->label('Jabatan')->placeholder('—'),
                            TextEntry::make('email')->label('Email')->icon(Heroicon::OutlinedEnvelope)->copyable()->copyMessage('Email disalin'),
                            TextEntry::make('phone')->label('Telepon')->icon(Heroicon::OutlinedPhone)->copyable()->copyMessage('Nomor disalin')->placeholder('—'),
                        ]),
                    Section::make('Perusahaan & kebutuhan')
                        ->icon(Heroicon::OutlinedBuildingOffice2)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextEntry::make('company')->label('Perusahaan')->placeholder('—'),
                            TextEntry::make('company_size')->label('Jumlah karyawan')
                                ->formatStateUsing(fn (?string $state): ?string => $state ? (Lead::COMPANY_SIZES[$state] ?? $state).' karyawan' : null)
                                ->placeholder('—'),
                            TextEntry::make('service.title')->label('Layanan diminati')
                                ->getStateUsing(fn (Lead $record): ?string => $record->service?->getTranslation('title', 'id', false))
                                ->placeholder('—'),
                            TextEntry::make('budget')->label('Anggaran')
                                ->formatStateUsing(fn (?string $state): ?string => $state ? (Lead::BUDGETS[$state] ?? $state) : null)
                                ->placeholder('—'),
                            TextEntry::make('timeline')->label('Waktu mulai')
                                ->formatStateUsing(fn (?string $state): ?string => $state ? (Lead::TIMELINES[$state] ?? $state) : null)
                                ->placeholder('—'),
                            TextEntry::make('needs')->label('Kebutuhan')
                                ->getStateUsing(fn (Lead $record): array => $record->needsLabels())
                                ->badge()
                                ->color('primary')
                                ->placeholder('—'),
                            TextEntry::make('message')->label('Pesan')
                                ->columnSpanFull()
                                ->prose()
                                ->placeholder('Tidak ada pesan.'),
                        ]),
                    Section::make('Riwayat perubahan')
                        ->description('Perubahan status, penanggung jawab, dan nilai.')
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
                            TextEntry::make('assignee.name')->label('Penanggung jawab')->icon(Heroicon::OutlinedUserCircle)->placeholder('Belum ditugaskan'),
                            TextEntry::make('value_estimate')->label('Estimasi nilai')
                                ->formatStateUsing(fn ($state): ?string => LeadFormat::rupiah($state))
                                ->weight(FontWeight::SemiBold)
                                ->placeholder('Belum diisi'),
                            TextEntry::make('created_at')->label('Masuk')->dateTime('d M Y, H:i')->since(),
                            TextEntry::make('last_contacted_at')->label('Terakhir dihubungi')->since()->placeholder('Belum pernah'),
                            TextEntry::make('closed_at')->label('Ditutup')->dateTime('d M Y')->placeholder('—'),
                        ]),
                    Section::make('Atribusi')
                        ->icon(Heroicon::OutlinedMegaphone)
                        ->collapsible()
                        ->schema([
                            TextEntry::make('source')->label('Sumber')->badge(),
                            TextEntry::make('locale')->label('Bahasa formulir')->formatStateUsing(fn (?string $state): string => $state === 'en' ? 'English' : 'Indonesia'),
                            TextEntry::make('landing_page')->label('Halaman masuk')->placeholder('—')->copyable(),
                            TextEntry::make('referrer')->label('Perujuk')->placeholder('—')->limit(60),
                            KeyValueEntry::make('utm')->label('UTM')
                                ->keyLabel('Parameter')->valueLabel('Nilai')
                                ->visible(fn (Lead $record): bool => filled($record->utm)),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}

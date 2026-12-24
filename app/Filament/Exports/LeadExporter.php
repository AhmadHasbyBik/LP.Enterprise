<?php

namespace App\Filament\Exports;

use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

/**
 * Ekspor prospek ke CSV / XLSX.
 */
class LeadExporter extends Exporter
{
    protected static ?string $model = Lead::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('created_at')->label('Tanggal masuk')->formatStateUsing(fn ($state) => $state?->timezone('Asia/Jakarta')->format('Y-m-d H:i')),
            ExportColumn::make('name')->label('Nama'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('phone')->label('Telepon'),
            ExportColumn::make('company')->label('Perusahaan'),
            ExportColumn::make('position')->label('Jabatan'),
            ExportColumn::make('company_size')->label('Jumlah karyawan')->formatStateUsing(fn (?string $state) => $state ? (Lead::COMPANY_SIZES[$state] ?? $state) : null),
            ExportColumn::make('service_title')->label('Layanan')->state(fn (Lead $record): ?string => $record->service?->getTranslation('title', 'id', false)),
            ExportColumn::make('needs')->label('Kebutuhan')->state(fn (Lead $record): string => implode(', ', $record->needsLabels())),
            ExportColumn::make('budget')->label('Anggaran')->formatStateUsing(fn (?string $state) => $state ? (Lead::BUDGETS[$state] ?? $state) : null),
            ExportColumn::make('timeline')->label('Waktu mulai')->formatStateUsing(fn (?string $state) => $state ? (Lead::TIMELINES[$state] ?? $state) : null),
            ExportColumn::make('message')->label('Pesan')->enabledByDefault(false),
            ExportColumn::make('status')->label('Status')->formatStateUsing(fn ($state) => LeadFormat::statusLabel($state)),
            ExportColumn::make('source')->label('Sumber')->formatStateUsing(fn ($state) => $state?->getLabel()),
            ExportColumn::make('assignee.name')->label('Penanggung jawab'),
            ExportColumn::make('value_estimate')->label('Estimasi nilai (Rp)'),
            ExportColumn::make('last_contacted_at')->label('Terakhir dihubungi')->formatStateUsing(fn ($state) => $state?->timezone('Asia/Jakarta')->format('Y-m-d H:i')),
            ExportColumn::make('utm_source')->label('UTM source')->state(fn (Lead $record) => data_get($record->utm, 'utm_source', data_get($record->utm, 'source')))->enabledByDefault(false),
            ExportColumn::make('utm_campaign')->label('UTM campaign')->state(fn (Lead $record) => data_get($record->utm, 'utm_campaign', data_get($record->utm, 'campaign')))->enabledByDefault(false),
            ExportColumn::make('landing_page')->label('Halaman masuk')->enabledByDefault(false),
            ExportColumn::make('referrer')->label('Perujuk')->enabledByDefault(false),
            ExportColumn::make('locale')->label('Bahasa')->enabledByDefault(false),
        ];
    }

    public static function getCompletedNotificationTitle(Export $export): string
    {
        return 'Ekspor prospek selesai';
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = Number::format($export->successful_rows, locale: 'id').' prospek berhasil diekspor.';

        if ($failed = $export->getFailedRowsCount()) {
            $body .= ' '.Number::format($failed, locale: 'id').' baris gagal.';
        }

        return $body;
    }
}

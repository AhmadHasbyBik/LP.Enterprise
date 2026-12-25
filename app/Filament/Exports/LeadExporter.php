<?php

namespace App\Filament\Exports;

use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
use App\Support\Edition;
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
            ExportColumn::make('created_at')->label(__('Tanggal masuk'))->formatStateUsing(fn ($state) => $state?->timezone(Edition::timezone())->format('Y-m-d H:i')),
            ExportColumn::make('name')->label(__('Nama')),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('phone')->label(__('Telepon')),
            ExportColumn::make('company')->label(__('Perusahaan')),
            ExportColumn::make('position')->label(__('Jabatan')),
            ExportColumn::make('company_size')->label(__('Jumlah karyawan'))->formatStateUsing(fn (?string $state) => $state ? (Lead::options('company_sizes')[$state] ?? $state) : null),
            ExportColumn::make('service_title')->label(__('Layanan'))->state(fn (Lead $record): ?string => $record->service?->getTranslation('title', Edition::locale(), false)),
            ExportColumn::make('needs')->label(__('Kebutuhan'))->state(fn (Lead $record): string => implode(', ', $record->needsLabels())),
            ExportColumn::make('budget')->label(__('Anggaran'))->formatStateUsing(fn (?string $state) => $state ? (Lead::options('budgets')[$state] ?? $state) : null),
            ExportColumn::make('timeline')->label(__('Waktu mulai'))->formatStateUsing(fn (?string $state) => $state ? (Lead::options('timelines')[$state] ?? $state) : null),
            ExportColumn::make('message')->label(__('Pesan'))->enabledByDefault(false),
            ExportColumn::make('status')->label('Status')->formatStateUsing(fn ($state) => LeadFormat::statusLabel($state)),
            ExportColumn::make('source')->label(__('Sumber'))->formatStateUsing(fn ($state) => $state?->getLabel()),
            ExportColumn::make('assignee.name')->label(__('Penanggung jawab')),
            ExportColumn::make('value_estimate')->label(__('Estimasi nilai (Rp)')),
            ExportColumn::make('last_contacted_at')->label(__('Terakhir dihubungi'))->formatStateUsing(fn ($state) => $state?->timezone(Edition::timezone())->format('Y-m-d H:i')),
            ExportColumn::make('utm_source')->label('UTM source')->state(fn (Lead $record) => data_get($record->utm, 'utm_source', data_get($record->utm, 'source')))->enabledByDefault(false),
            ExportColumn::make('utm_campaign')->label('UTM campaign')->state(fn (Lead $record) => data_get($record->utm, 'utm_campaign', data_get($record->utm, 'campaign')))->enabledByDefault(false),
            ExportColumn::make('landing_page')->label(__('Halaman masuk'))->enabledByDefault(false),
            ExportColumn::make('referrer')->label(__('Perujuk'))->enabledByDefault(false),
            ExportColumn::make('locale')->label(__('Bahasa'))->enabledByDefault(false),
        ];
    }

    public static function getCompletedNotificationTitle(Export $export): string
    {
        return __('Ekspor prospek selesai');
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = __(':jumlah prospek berhasil diekspor.', ['jumlah' => Number::format($export->successful_rows, locale: Edition::locale())]);

        if ($failed = $export->getFailedRowsCount()) {
            $body .= ' '.__(':jumlah baris gagal.', ['jumlah' => Number::format($failed, locale: Edition::locale())]);
        }

        return $body;
    }
}

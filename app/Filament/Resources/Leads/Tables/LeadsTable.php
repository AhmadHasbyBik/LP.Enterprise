<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Filament\Exports\LeadExporter;
use App\Filament\Resources\Leads\Actions\LeadActions;
use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Support\EmptyState;
use App\Models\Lead;
use App\Models\Service;
use App\Support\Edition;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['service', 'assignee']))
            ->columns([
                TextColumn::make('name')
                    ->label(__('Nama'))
                    ->description(fn (Lead $record): string => $record->email)
                    ->weight('medium')
                    ->searchable(['name', 'email', 'phone'])
                    ->sortable(),
                TextColumn::make('company')
                    ->label(__('Perusahaan'))
                    ->description(fn (Lead $record): ?string => $record->company_size ? __(':jumlah karyawan', ['jumlah' => Lead::options('company_sizes')[$record->company_size] ?? $record->company_size]) : null)
                    ->searchable()
                    ->sortable()
                    ->placeholder('—')
                    ->wrap(),
                TextColumn::make('service_id')
                    ->label(__('Layanan'))
                    ->formatStateUsing(fn (Lead $record): ?string => $record->service?->getTranslation('title', Edition::locale(), false))
                    ->placeholder('—')
                    ->limit(28)
                    ->toggleable(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
                TextColumn::make('source')->label(__('Sumber'))->badge()->toggleable(),
                TextColumn::make('assignee.name')->label(__('Penanggung jawab'))->placeholder('—')->toggleable(),
                TextColumn::make('value_estimate')
                    ->label(__('Estimasi nilai'))
                    ->formatStateUsing(fn ($state): ?string => $state ? LeadFormat::compact($state) : null)
                    ->placeholder('—')
                    ->alignEnd()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('Masuk'))
                    ->since()
                    ->dateTimeTooltip(__('d M Y, H:i'))
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(LeadStatus::class)->multiple(),
                SelectFilter::make('service_id')
                    ->label(__('Layanan'))
                    ->options(fn (): array => Service::query()->orderBy('sort')->get()->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', Edition::locale(), false)])->all()),
                SelectFilter::make('source')->label(__('Sumber'))->options(LeadSource::class),
                SelectFilter::make('assigned_to')
                    ->label(__('Penanggung jawab'))
                    ->options(fn (): array => ['none' => __('Belum ditugaskan')] + LeadFormat::assignableOptions())
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        null, '' => $query,
                        'none' => $query->whereNull('assigned_to'),
                        default => $query->where('assigned_to', $data['value']),
                    }),
                Filter::make('created_at')
                    ->label(__('Tanggal masuk'))
                    ->schema([
                        DatePicker::make('from')->label(__('Dari tanggal'))->native(false),
                        DatePicker::make('until')->label(__('Sampai tanggal'))->native(false),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date)))
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['from'] ?? null) {
                            $indicators[] = Indicator::make(__('Dari :tanggal', ['tanggal' => Carbon::parse($data['from'])->translatedFormat(__('d M Y'))]))->removeField('from');
                        }

                        if ($data['until'] ?? null) {
                            $indicators[] = Indicator::make(__('Sampai :tanggal', ['tanggal' => Carbon::parse($data['until'])->translatedFormat(__('d M Y'))]))->removeField('until');
                        }

                        return $indicators;
                    }),
            ])
            ->filtersFormColumns(2)
            ->recordActions([
                ViewAction::make()->iconButton()->tooltip(__('Lihat')),
                ActionGroup::make([
                    LeadActions::whatsapp(),
                    LeadActions::email(),
                    LeadActions::changeStatus(),
                    LeadActions::assign(),
                    EditAction::make(),
                ])->tooltip(__('Aksi cepat')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportBulkAction::make()
                        ->label(__('Ekspor terpilih'))
                        ->exporter(LeadExporter::class)
                        ->formats([ExportFormat::Xlsx, ExportFormat::Csv]),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateIcon(EmptyState::illustration('inbox'))
            ->emptyStateHeading(__('Belum ada prospek'))
            ->emptyStateDescription(__('Prospek dari formulir kontak situs akan muncul di sini secara otomatis.'));
    }
}

<?php

namespace App\Filament\Support;

use App\Enums\PublishStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Facades\FilamentTimezone;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Komponen draf/terbit + jadwal terbit untuk model dengan HasPublishing.
 */
final class Publishing
{
    /**
     * @param  array<mixed>  $extra  field tambahan di bagian publikasi (mis. unggulan)
     */
    public static function section(array $extra = []): Section
    {
        return Section::make(__('Publikasi'))
            ->icon(Heroicon::OutlinedCalendarDays)
            ->schema([
                ToggleButtons::make('status')
                    ->label('Status')
                    ->options(PublishStatus::class)
                    ->default(PublishStatus::Draft)
                    ->inline()
                    ->required()
                    ->live(),
                DateTimePicker::make('published_at')
                    ->label(__('Tanggal terbit'))
                    ->seconds(false)
                    ->native(false)
                    ->displayFormat(__('d M Y, H:i'))
                    ->helperText(__('Kosongkan untuk terbit segera. Isi tanggal mendatang untuk menjadwalkan.'))
                    ->live(onBlur: true),
                Text::make(fn (Get $get): string => self::stateLabel($get('status'), $get('published_at')))
                    ->extraAttributes(['class' => 'saka-publish-state']),
                ...$extra,
            ]);
    }

    public static function stateLabel(mixed $status, mixed $publishedAt): string
    {
        $status = $status instanceof PublishStatus ? $status : PublishStatus::tryFrom((string) $status);

        if ($status !== PublishStatus::Published) {
            return __('Draf: belum tampil di situs.');
        }

        if (filled($publishedAt) && ($date = Carbon::parse($publishedAt, FilamentTimezone::get()))->isFuture()) {
            return __('Terjadwal: tampil otomatis pada :tanggal.', ['tanggal' => $date->translatedFormat(__('d F Y, H:i'))]);
        }

        return __('Terbit: tampil di situs.');
    }

    public static function statusColumn(): TextColumn
    {
        return TextColumn::make('status')
            ->label('Status')
            ->badge()
            ->formatStateUsing(fn (PublishStatus $state, Model $record): string => method_exists($record, 'isScheduled') && $record->isScheduled() ? __('Terjadwal') : $state->getLabel())
            ->color(fn (PublishStatus $state, Model $record): string => method_exists($record, 'isScheduled') && $record->isScheduled() ? 'warning' : $state->getColor())
            ->icon(fn (PublishStatus $state, Model $record): string => method_exists($record, 'isScheduled') && $record->isScheduled() ? 'heroicon-o-clock' : $state->getIcon())
            ->description(fn (Model $record): ?string => $record->published_at?->translatedFormat(__('d M Y')))
            ->sortable();
    }

    public static function statusFilter(): SelectFilter
    {
        return SelectFilter::make('publication')
            ->label('Status')
            ->options([
                'live' => __('Terbit'),
                'scheduled' => __('Terjadwal'),
                'draft' => __('Draf'),
            ])
            ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                'live' => $query->published(),
                'scheduled' => $query->where('status', PublishStatus::Published->value)->where('published_at', '>', now()),
                'draft' => $query->where('status', PublishStatus::Draft->value),
                default => $query,
            });
    }
}

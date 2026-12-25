<?php

namespace App\Filament\Resources\Leads\Actions;

use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/**
 * Aksi cepat prospek yang dipakai di tabel, halaman detail, dan widget.
 */
final class LeadActions
{
    public static function whatsapp(): Action
    {
        return Action::make('whatsapp')
            ->label('WhatsApp')
            ->icon(Heroicon::OutlinedChatBubbleOvalLeft)
            ->color('success')
            ->url(fn (Lead $record): ?string => $record->whatsappUrl(__('Halo :nama, kami dari :merek menindaklanjuti permintaan konsultasi Anda.', ['nama' => str($record->name)->before(' '), 'merek' => config('app.name')])), shouldOpenInNewTab: true)
            ->visible(fn (Lead $record): bool => filled($record->phone) && LeadFormat::whatsappEnabled());
    }

    public static function email(): Action
    {
        return Action::make('email')
            ->label('Email')
            ->icon(Heroicon::OutlinedEnvelope)
            ->color('gray')
            ->url(fn (Lead $record): string => 'mailto:'.$record->email.'?subject='.rawurlencode(__('Tindak lanjut konsultasi — :merek', ['merek' => config('app.name')])))
            ->visible(fn (Lead $record): bool => filled($record->email));
    }

    public static function changeStatus(): Action
    {
        return Action::make('changeStatus')
            ->label(__('Ubah status'))
            ->icon(Heroicon::OutlinedArrowsRightLeft)
            ->color('primary')
            ->modalHeading(__('Ubah status prospek'))
            ->modalSubmitActionLabel(__('Simpan status'))
            ->modalWidth('lg')
            ->fillForm(fn (Lead $record): array => ['status' => $record->status])
            ->schema([
                ToggleButtons::make('status')
                    ->label(__('Status baru'))
                    ->options(LeadStatus::class)
                    ->inline()
                    ->required(),
            ])
            ->action(function (Lead $record, array $data): void {
                $record->status = $data['status'];
                $record->save();

                Notification::make()
                    ->title(__('Status diperbarui: :status', ['status' => LeadFormat::statusLabel($record->status)]))
                    ->success()
                    ->send();
            })
            ->authorize(fn (Lead $record): bool => LeadResource::canEdit($record));
    }

    public static function assign(): Action
    {
        return Action::make('assign')
            ->label(__('Tugaskan'))
            ->icon(Heroicon::OutlinedUserPlus)
            ->color('gray')
            ->modalHeading(__('Tugaskan penanggung jawab'))
            ->modalSubmitActionLabel(__('Tugaskan'))
            ->modalWidth('md')
            ->fillForm(fn (Lead $record): array => ['assigned_to' => $record->assigned_to])
            ->schema([
                Select::make('assigned_to')
                    ->label(__('Penanggung jawab'))
                    ->options(fn (): array => LeadFormat::assignableOptions())
                    ->searchable()
                    ->placeholder(__('Belum ditugaskan')),
            ])
            ->action(function (Lead $record, array $data): void {
                $record->assigned_to = $data['assigned_to'] ?: null;
                $record->save();

                Notification::make()
                    ->title($record->assigned_to ? __('Prospek ditugaskan ke :nama', ['nama' => $record->assignee?->name]) : __('Penugasan dihapus'))
                    ->success()
                    ->send();
            })
            ->authorize(fn (Lead $record): bool => LeadResource::canEdit($record));
    }
}

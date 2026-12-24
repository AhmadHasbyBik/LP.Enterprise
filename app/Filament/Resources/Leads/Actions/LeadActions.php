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
            ->url(fn (Lead $record): ?string => $record->whatsappUrl('Halo '.str($record->name)->before(' ').', kami dari '.config('app.name').' menindaklanjuti permintaan konsultasi Anda.'), shouldOpenInNewTab: true)
            ->visible(fn (Lead $record): bool => filled($record->phone));
    }

    public static function email(): Action
    {
        return Action::make('email')
            ->label('Email')
            ->icon(Heroicon::OutlinedEnvelope)
            ->color('gray')
            ->url(fn (Lead $record): string => 'mailto:'.$record->email.'?subject='.rawurlencode('Tindak lanjut konsultasi — '.config('app.name')))
            ->visible(fn (Lead $record): bool => filled($record->email));
    }

    public static function changeStatus(): Action
    {
        return Action::make('changeStatus')
            ->label('Ubah status')
            ->icon(Heroicon::OutlinedArrowsRightLeft)
            ->color('primary')
            ->modalHeading('Ubah status prospek')
            ->modalSubmitActionLabel('Simpan status')
            ->modalWidth('lg')
            ->fillForm(fn (Lead $record): array => ['status' => $record->status])
            ->schema([
                ToggleButtons::make('status')
                    ->label('Status baru')
                    ->options(LeadStatus::class)
                    ->inline()
                    ->required(),
            ])
            ->action(function (Lead $record, array $data): void {
                $record->status = $data['status'];
                $record->save();

                Notification::make()
                    ->title('Status diperbarui: '.LeadFormat::statusLabel($record->status))
                    ->success()
                    ->send();
            })
            ->authorize(fn (Lead $record): bool => LeadResource::canEdit($record));
    }

    public static function assign(): Action
    {
        return Action::make('assign')
            ->label('Tugaskan')
            ->icon(Heroicon::OutlinedUserPlus)
            ->color('gray')
            ->modalHeading('Tugaskan penanggung jawab')
            ->modalSubmitActionLabel('Tugaskan')
            ->modalWidth('md')
            ->fillForm(fn (Lead $record): array => ['assigned_to' => $record->assigned_to])
            ->schema([
                Select::make('assigned_to')
                    ->label('Penanggung jawab')
                    ->options(fn (): array => LeadFormat::assignableOptions())
                    ->searchable()
                    ->placeholder('Belum ditugaskan'),
            ])
            ->action(function (Lead $record, array $data): void {
                $record->assigned_to = $data['assigned_to'] ?: null;
                $record->save();

                Notification::make()
                    ->title($record->assigned_to ? 'Prospek ditugaskan ke '.$record->assignee?->name : 'Penugasan dihapus')
                    ->success()
                    ->send();
            })
            ->authorize(fn (Lead $record): bool => LeadResource::canEdit($record));
    }
}

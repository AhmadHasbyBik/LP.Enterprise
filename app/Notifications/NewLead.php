<?php

namespace App\Notifications;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLead extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lead $lead) {}

    public function via(object $notifiable): array
    {
        return $notifiable instanceof AnonymousNotifiable ? ['mail'] : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $lead = $this->lead->loadMissing('service');

        return (new MailMessage)
            ->subject('Lead baru: '.$lead->name.($lead->company ? ' — '.$lead->company : ''))
            ->greeting('Ada calon klien baru!')
            ->line('**Nama:** '.$lead->name)
            ->line('**Perusahaan:** '.($lead->company ?: '-').' ('.($lead->company_size ?: '-').' karyawan)')
            ->line('**Email:** '.$lead->email)
            ->line('**Telepon:** '.($lead->phone ?: '-'))
            ->line('**Layanan:** '.($lead->service?->getTranslation('title', 'id') ?: '-'))
            ->line('**Kebutuhan:** '.(implode(', ', $lead->needsLabels()) ?: '-'))
            ->line('**Pesan:** '.($lead->message ?: '-'))
            ->action('Buka di panel admin', LeadResource::getUrl('view', ['record' => $lead], panel: 'admin'))
            ->salutation('— Sistem situs '.config('app.name'));
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Lead baru: '.$this->lead->name)
            ->body(trim(($this->lead->company ?: '').' · '.($this->lead->email), ' ·'))
            ->icon('heroicon-o-sparkles')
            ->iconColor('primary')
            ->actions([
                Action::make('open')->label('Buka lead')->url(LeadResource::getUrl('view', ['record' => $this->lead], panel: 'admin'))->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}

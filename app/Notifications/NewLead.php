<?php

namespace App\Notifications;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use App\Support\Edition;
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

    public function __construct(public Lead $lead)
    {
        // Email & lonceng memakai bahasa panel, bukan bahasa pengunjung yang mengisi formulir.
        $this->locale(Edition::locale());
    }

    public function via(object $notifiable): array
    {
        return $notifiable instanceof AnonymousNotifiable ? ['mail'] : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $lead = $this->lead->loadMissing('service');

        return (new MailMessage)
            ->subject(__('Lead baru: :nama', ['nama' => $lead->name]).($lead->company ? ' — '.$lead->company : ''))
            ->greeting(__('Ada calon klien baru!'))
            ->line('**'.__('Nama').':** '.$lead->name)
            ->line('**'.__('Perusahaan').':** '.($lead->company ?: '-').' ('.__(':jumlah karyawan', ['jumlah' => $lead->company_size ?: '-']).')')
            ->line('**Email:** '.$lead->email)
            ->line('**'.__('Telepon').':** '.($lead->phone ?: '-'))
            ->line('**'.__('Layanan').':** '.($lead->service?->getTranslation('title', Edition::locale()) ?: '-'))
            ->line('**'.__('Kebutuhan').':** '.(implode(', ', $lead->needsLabels()) ?: '-'))
            ->line('**'.__('Pesan').':** '.($lead->message ?: '-'))
            ->action(__('Buka di panel admin'), LeadResource::getUrl('view', ['record' => $lead], panel: 'admin'))
            ->salutation(__('— Sistem situs :merek', ['merek' => config('app.name')]));
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title(__('Lead baru: :nama', ['nama' => $this->lead->name]))
            ->body(trim(($this->lead->company ?: '').' · '.($this->lead->email), ' ·'))
            ->icon('heroicon-o-sparkles')
            ->iconColor('primary')
            ->actions([
                Action::make('open')->label(__('Buka lead'))->url(LeadResource::getUrl('view', ['record' => $this->lead], panel: 'admin'))->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}

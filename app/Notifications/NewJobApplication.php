<?php

namespace App\Notifications;

use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Models\JobApplication;
use App\Support\Edition;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewJobApplication extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public JobApplication $application)
    {
        $this->locale(Edition::locale());
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $job = $this->application->jobOpening?->getTranslation('title', Edition::locale());

        return FilamentNotification::make()
            ->title(__('Lamaran baru: :nama', ['nama' => $this->application->name]))
            ->body($job ? __('Posisi: :posisi', ['posisi' => $job]) : null)
            ->icon('heroicon-o-briefcase')
            ->iconColor('success')
            ->actions([
                Action::make('open')->label(__('Lihat lamaran'))->url(JobApplicationResource::getUrl('view', ['record' => $this->application], panel: 'admin'))->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}

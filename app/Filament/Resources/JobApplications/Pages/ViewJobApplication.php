<?php

namespace App\Filament\Resources\JobApplications\Pages;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\JobApplications\Actions\ApplicationActions;
use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Support\Edition;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJobApplication extends ViewRecord
{
    protected static string $resource = JobApplicationResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Lamaran yang dibuka otomatis dianggap mulai ditinjau.
        if ($this->getRecord()->status === ApplicationStatus::New && auth()->user()?->can('update', $this->getRecord())) {
            $this->getRecord()->update(['status' => ApplicationStatus::Reviewing]);
        }
    }

    public function getSubheading(): ?string
    {
        return $this->getRecord()->jobOpening?->getTranslation('title', Edition::locale(), false);
    }

    protected function getHeaderActions(): array
    {
        return [
            ApplicationActions::downloadCv(),
            ApplicationActions::changeStatus(),
            ActionGroup::make([
                ApplicationActions::rate(),
                ApplicationActions::editNotes(),
                DeleteAction::make(),
            ])->button()->label(Edition::pick('Lainnya', 'More'))->color('gray'),
        ];
    }
}

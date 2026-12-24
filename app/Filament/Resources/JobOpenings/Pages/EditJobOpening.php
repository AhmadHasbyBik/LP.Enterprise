<?php

namespace App\Filament\Resources\JobOpenings\Pages;

use App\Filament\Concerns\InteractsWithTranslations;
use App\Filament\Resources\JobOpenings\JobOpeningResource;
use App\Filament\Support\SiteLinks;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJobOpening extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = JobOpeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SiteLinks::preview('lowongan'),
            SiteLinks::view('careers.show'),
            DeleteAction::make(),
        ];
    }
}

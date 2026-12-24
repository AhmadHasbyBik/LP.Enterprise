<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Concerns\InteractsWithTranslations;
use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Support\SiteLinks;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditService extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ServiceResource::class;

    protected function afterTranslationsFilled(array $data): array
    {
        $data['highlights'] = ServiceForm::normalizeStats($data['highlights'] ?? []);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            SiteLinks::preview('layanan'),
            SiteLinks::view('services.show'),
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\CaseStudies\Pages;

use App\Filament\Concerns\InteractsWithTranslations;
use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Filament\Support\SiteLinks;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCaseStudy extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = CaseStudyResource::class;

    protected function afterTranslationsFilled(array $data): array
    {
        $data['results'] = ServiceForm::normalizeStats($data['results'] ?? []);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            SiteLinks::preview('studi-kasus'),
            SiteLinks::view('cases.show'),
            DeleteAction::make(),
        ];
    }
}

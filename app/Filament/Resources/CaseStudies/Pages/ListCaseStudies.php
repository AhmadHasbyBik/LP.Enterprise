<?php

namespace App\Filament\Resources\CaseStudies\Pages;

use App\Filament\Resources\CaseStudies\CaseStudyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCaseStudies extends ListRecords
{
    protected static string $resource = CaseStudyResource::class;

    protected ?string $subheading = 'Kisah keberhasilan klien dengan angka hasil. Aktifkan mode urut untuk menyeret kartu.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Tambah studi kasus')];
    }
}

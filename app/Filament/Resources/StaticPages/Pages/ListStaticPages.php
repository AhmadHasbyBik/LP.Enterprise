<?php

namespace App\Filament\Resources\StaticPages\Pages;

use App\Filament\Resources\StaticPages\StaticPageResource;
use Filament\Resources\Pages\ListRecords;

class ListStaticPages extends ListRecords
{
    protected static string $resource = StaticPageResource::class;

    public function getSubheading(): ?string
    {
        return __('Teks setiap halaman situs dalam dua bahasa. Halaman detail (layanan, artikel, dll.) dikelola di menunya masing-masing.');
    }
}

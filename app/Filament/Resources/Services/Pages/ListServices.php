<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServices extends ListRecords
{
    protected static string $resource = ServiceResource::class;

    public function getSubheading(): ?string
    {
        return __('Seret baris untuk mengubah urutan tampil di situs.');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(__('Tambah layanan')),
        ];
    }
}

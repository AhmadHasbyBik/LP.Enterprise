<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    public function getSubheading(): ?string
    {
        return __('Kelola akun tim dan peran aksesnya.');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(__('Tambah pengguna')),
        ];
    }
}

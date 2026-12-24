<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected ?string $subheading = 'Kelola akun tim dan peran aksesnya.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah pengguna'),
        ];
    }
}

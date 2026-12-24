<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Jangan kirim data sensitif ke browser.
        unset($data['password'], $data['remember_token'], $data['app_authentication_secret'], $data['app_authentication_recovery_codes']);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            UserResource::resetMfaAction(),
            DeleteAction::make()->hidden(fn (): bool => UserResource::isSelf($this->getRecord())),
        ];
    }
}

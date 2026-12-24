<?php

namespace App\Filament\Resources\TeamMembers\Pages;

use App\Filament\Concerns\InteractsWithTranslations;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeamMember extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = TeamMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}

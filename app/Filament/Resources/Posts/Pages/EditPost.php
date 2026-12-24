<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Concerns\InteractsWithTranslations;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Support\SiteLinks;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            SiteLinks::preview('artikel'),
            SiteLinks::view('insights.show'),
            DeleteAction::make(),
        ];
    }
}

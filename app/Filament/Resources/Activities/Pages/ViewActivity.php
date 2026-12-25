<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewActivity extends ViewRecord
{
    protected static string $resource = ActivityResource::class;

    public function getTitle(): string|Htmlable
    {
        return __('Detail aktivitas');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return ActivityResource::eventLabel($this->getRecord()->event).' · '.ActivityResource::subjectLabel($this->getRecord());
    }
}

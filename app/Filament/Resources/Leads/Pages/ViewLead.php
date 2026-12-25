<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Resources\Leads\Actions\LeadActions;
use App\Filament\Resources\Leads\LeadResource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewLead extends ViewRecord
{
    protected static string $resource = LeadResource::class;

    public function getTitle(): string|Htmlable
    {
        return $this->getRecord()->name;
    }

    public function getSubheading(): ?string
    {
        $record = $this->getRecord();

        return trim(__(':perusahaan · masuk :waktu', ['perusahaan' => $record->company ?: __('Tanpa perusahaan'), 'waktu' => $record->created_at?->diffForHumans()]));
    }

    protected function getHeaderActions(): array
    {
        return [
            LeadActions::whatsapp(),
            LeadActions::email(),
            LeadActions::changeStatus(),
            LeadActions::assign(),
            ActionGroup::make([
                EditAction::make(),
                DeleteAction::make(),
            ]),
        ];
    }
}

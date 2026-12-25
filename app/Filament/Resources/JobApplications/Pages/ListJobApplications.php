<?php

namespace App\Filament\Resources\JobApplications\Pages;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Models\JobApplication;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListJobApplications extends ListRecords
{
    protected static string $resource = JobApplicationResource::class;

    public function getTabs(): array
    {
        $counts = JobApplication::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'all' => Tab::make(__('Semua'))->badge((string) $counts->sum()),
            'new' => Tab::make(__('Baru'))->badge((string) ($counts[ApplicationStatus::New->value] ?? 0))->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $q): Builder => $q->where('status', ApplicationStatus::New->value)),
            'process' => Tab::make(__('Diproses'))
                ->modifyQueryUsing(fn (Builder $q): Builder => $q->whereIn('status', [ApplicationStatus::Reviewing->value, ApplicationStatus::Interview->value, ApplicationStatus::Offered->value])),
            'done' => Tab::make(__('Selesai'))
                ->modifyQueryUsing(fn (Builder $q): Builder => $q->whereIn('status', [ApplicationStatus::Hired->value, ApplicationStatus::Rejected->value])),
        ];
    }
}

<?php

namespace App\Filament\Pages;

use App\Enums\LeadStatus;
use App\Filament\Concerns\TranslatesPageLabels;
use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use App\Models\Service;
use App\Support\Edition;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use UnitEnum;

/**
 * Papan Kanban prospek: seret kartu antar kolom untuk mengubah status & urutan.
 */
class LeadBoard extends Page
{
    use HasPageShield, TranslatesPageLabels;

    /** Jumlah kartu maksimum per kolom (sisanya lewat daftar prospek). */
    public const PER_COLUMN = 60;

    protected string $view = 'filament.pages.lead-board';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedViewColumns;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ViewColumns;

    protected static string|UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Papan prospek';

    protected static ?string $title = 'Papan prospek';

    protected static ?string $slug = 'papan-prospek';

    public bool $onlyMine = false;

    public ?int $serviceId = null;

    /** Nama parameter URL mengikuti bahasa panel. */
    protected function queryString(): array
    {
        return [
            'onlyMine' => ['as' => Edition::pick('saya', 'mine'), 'history' => false],
            'serviceId' => ['as' => Edition::pick('layanan', 'service'), 'history' => false],
        ];
    }

    public function getSubheading(): ?string
    {
        return __('Seret kartu ke kolom lain untuk mengubah status. Urutan di dalam kolom ikut tersimpan.');
    }

    /** @return array<string, LeadStatus> */
    public static function statuses(): array
    {
        return [
            LeadStatus::New->value => LeadStatus::New,
            LeadStatus::Contacted->value => LeadStatus::Contacted,
            LeadStatus::Negotiation->value => LeadStatus::Negotiation,
            LeadStatus::Won->value => LeadStatus::Won,
            LeadStatus::Lost->value => LeadStatus::Lost,
        ];
    }

    protected function baseQuery(): Builder
    {
        return Lead::query()
            ->when($this->onlyMine, fn (Builder $q) => $q->where('assigned_to', auth()->id()))
            ->when($this->serviceId, fn (Builder $q) => $q->where('service_id', $this->serviceId));
    }

    /**
     * @return array<int, array{status: LeadStatus, count: int, total: int, leads: Collection<int, Lead>}>
     */
    public function getColumns(): array
    {
        $aggregates = $this->baseQuery()
            ->select('status', DB::raw('COUNT(*) as aggregate_count'), DB::raw('COALESCE(SUM(value_estimate), 0) as aggregate_total'))
            ->groupBy('status')
            ->get()
            ->keyBy(fn (Lead $row) => $row->status instanceof LeadStatus ? $row->status->value : (string) $row->status);

        $columns = [];

        foreach (self::statuses() as $value => $status) {
            $columns[] = [
                'status' => $status,
                'count' => (int) ($aggregates[$value]->aggregate_count ?? 0),
                'total' => (int) ($aggregates[$value]->aggregate_total ?? 0),
                'leads' => $this->baseQuery()
                    ->with(['service', 'assignee'])
                    ->where('status', $value)
                    ->orderBy('sort')
                    ->orderByDesc('created_at')
                    ->limit(self::PER_COLUMN)
                    ->get(),
            ];
        }

        return $columns;
    }

    /** @return array<int, string> */
    public function getServiceOptions(): array
    {
        return Service::query()->orderBy('sort')->get()
            ->mapWithKeys(fn (Service $s) => [$s->id => $s->getTranslation('title', Edition::locale(), false)])
            ->all();
    }

    /**
     * Dipanggil dari SortableJS: pindahkan prospek ke status baru dan simpan urutan kolom tujuan.
     *
     * @param  array<int, int|string>  $orderedIds
     */
    public function moveLead(int $leadId, string $status, array $orderedIds = []): void
    {
        $target = LeadStatus::tryFrom($status);

        if (! $target) {
            throw ValidationException::withMessages(['status' => __('Status tidak dikenal.')]);
        }

        $lead = Lead::query()->findOrFail($leadId);

        abort_unless(LeadResource::canEdit($lead), 403);

        $changed = $lead->status !== $target;

        DB::transaction(function () use ($lead, $target, $changed, $orderedIds): void {
            if ($changed) {
                $lead->status = $target;
                $lead->save();
            }

            $ids = collect($orderedIds)->map(fn ($id) => (int) $id)->filter()->unique()->values();

            if (! $ids->contains($lead->getKey())) {
                $ids->push($lead->getKey());
            }

            foreach ($ids as $position => $id) {
                Lead::query()
                    ->whereKey($id)
                    ->where('status', $target->value)
                    ->update(['sort' => $position]);
            }
        });

        if ($changed) {
            Notification::make()
                ->title($lead->name.' → '.$target->getLabel())
                ->icon($target->getIcon())
                ->iconColor($target->getColor())
                ->success()
                ->duration(2500)
                ->send();
        }
    }

    public function toggleOnlyMine(): void
    {
        $this->onlyMine = ! $this->onlyMine;
    }

    public function updatedServiceId(mixed $value): void
    {
        $this->serviceId = filled($value) ? (int) $value : null;
    }

    public function formatMoney(int|float|null $value): string
    {
        return LeadFormat::compact($value);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('list')
                ->label(__('Tampilan daftar'))
                ->icon(Heroicon::OutlinedListBullet)
                ->color('gray')
                ->url(fn (): string => LeadResource::getUrl('index')),
            Action::make('create')
                ->label(__('Tambah prospek'))
                ->icon(Heroicon::OutlinedPlus)
                ->url(fn (): string => LeadResource::getUrl('create'))
                ->visible(fn (): bool => LeadResource::canCreate()),
        ];
    }
}

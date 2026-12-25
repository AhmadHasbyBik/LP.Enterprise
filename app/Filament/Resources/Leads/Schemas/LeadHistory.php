<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Filament\Resources\Leads\LeadFormat;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Riwayat perubahan prospek dari activity log, dalam bentuk yang mudah dibaca.
 */
final class LeadHistory
{
    public const LABELS = [
        'status' => 'Status',
        'assigned_to' => 'Penanggung jawab',
        'value_estimate' => 'Estimasi nilai',
        'name' => 'Nama',
        'email' => 'Email',
        'phone' => 'Telepon',
        'company' => 'Perusahaan',
    ];

    /**
     * @return array<int, array{event: string, when: Carbon|null, causer: string, changes: array<int, array{label: string, old: ?string, new: ?string}>}>
     */
    public static function for(Lead $lead, int $limit = 30): array
    {
        $activities = Activity::query()
            ->where('subject_type', $lead->getMorphClass())
            ->where('subject_id', $lead->getKey())
            ->with('causer')
            ->latest('id')
            ->limit($limit)
            ->get();

        $userIds = $activities
            ->flatMap(fn (Activity $a) => [
                data_get($a->attribute_changes, 'attributes.assigned_to'),
                data_get($a->attribute_changes, 'old.assigned_to'),
            ])
            ->filter()
            ->unique();

        $users = $userIds->isEmpty() ? collect() : User::query()->whereIn('id', $userIds)->pluck('name', 'id');

        return $activities->map(function (Activity $activity) use ($users): array {
            $new = (array) data_get($activity->attribute_changes, 'attributes', []);
            $old = (array) data_get($activity->attribute_changes, 'old', []);
            $isCreated = $activity->event === 'created';

            $changes = [];

            foreach ($new as $key => $value) {
                if (! isset(self::LABELS[$key])) {
                    continue;
                }

                if ($isCreated && ! in_array($key, ['status', 'assigned_to', 'value_estimate'], true)) {
                    continue;
                }

                if ($isCreated && blank($value)) {
                    continue;
                }

                $changes[] = [
                    'key' => $key,
                    'label' => __(self::LABELS[$key]),
                    'old' => $isCreated ? null : self::format($key, $old[$key] ?? null, $users),
                    'new' => self::format($key, $value, $users),
                ];
            }

            return [
                'event' => (string) $activity->event,
                'title' => $isCreated ? __('Prospek masuk') : ($activity->event === 'deleted' ? __('Prospek dihapus') : __('Diperbarui')),
                'when' => $activity->created_at,
                'causer' => $activity->causer?->name ?? __('Sistem'),
                'changes' => $changes,
            ];
        })->filter(fn (array $item) => $item['changes'] !== [] || $item['event'] !== 'updated')->values()->all();
    }

    protected static function format(string $key, mixed $value, $users): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return match ($key) {
            'status' => LeadFormat::statusLabel($value),
            'assigned_to' => $users[$value] ?? __('Pengguna #:id', ['id' => $value]),
            'value_estimate' => LeadFormat::rupiah((float) $value),
            default => is_scalar($value) ? (string) $value : json_encode($value),
        };
    }
}

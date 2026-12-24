<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Resources\Leads\LeadResource;
use App\Models\JobApplication;
use App\Models\Lead;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

/**
 * Angka utama dengan sparkline 8 minggu.
 */
class LeadStats extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    protected function getColumns(): int|array|null
    {
        return ['default' => 1, 'md' => 3, 'xl' => 5];
    }

    /** @return array<int, int> jumlah per minggu (lama → baru) */
    public static function weekly(callable $scope, int $weeks = 8, string $column = 'created_at', string $model = Lead::class): array
    {
        $start = now()->startOfWeek()->subWeeks($weeks - 1);
        $dates = $scope($model::query()->where($column, '>=', $start))->pluck($column);
        $buckets = array_fill(0, $weeks, 0);

        foreach ($dates as $date) {
            $index = (int) floor(Carbon::parse($date)->startOfWeek()->diffInWeeks($start, true));
            if ($index >= 0 && $index < $weeks) {
                $buckets[$index]++;
            }
        }

        return $buckets;
    }

    private static function delta(int $now, int $before): string
    {
        if ($before === 0) {
            return $now > 0 ? 'Naik dari minggu lalu (0)' : 'Sama dengan minggu lalu';
        }

        $pct = (int) round(($now - $before) / $before * 100);

        return ($pct >= 0 ? '+' : '').$pct.'% dari minggu lalu';
    }

    protected function getStats(): array
    {
        $weekly = self::weekly(fn ($q) => $q);
        [$prev, $current] = array_slice($weekly, -2);

        $won = self::weekly(fn ($q) => $q->where('status', LeadStatus::Won->value), 8, 'closed_at');

        $closed = Lead::query()->whereIn('status', [LeadStatus::Won->value, LeadStatus::Lost->value])->where('closed_at', '>=', now()->subDays(90));
        $closedCount = (clone $closed)->count();
        $wonCount = (clone $closed)->where('status', LeadStatus::Won->value)->count();
        $rate = $closedCount ? (int) round($wonCount / $closedCount * 100) : 0;

        $pipeline = (int) Lead::query()->whereIn('status', [LeadStatus::Contacted->value, LeadStatus::Negotiation->value])->sum('value_estimate');
        $open = Lead::query()->where('status', LeadStatus::New->value)->count();

        $apps = self::weekly(fn ($q) => $q, 8, 'created_at', JobApplication::class);

        return [
            Stat::make('Prospek minggu ini', $current)
                ->description(self::delta($current, $prev))
                ->descriptionIcon($current >= $prev ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->color($current >= $prev ? 'success' : 'danger')
                ->chart($weekly)
                ->url(LeadResource::getUrl('index')),
            Stat::make('Menunggu dihubungi', $open)
                ->description($open ? 'Status “Baru”, segera tindak lanjuti' : 'Semua prospek sudah ditangani')
                ->descriptionIcon(Heroicon::OutlinedBellAlert)
                ->color($open > 5 ? 'warning' : 'primary')
                ->url(LeadResource::getUrl('index', ['tableFilters' => ['status' => ['values' => [LeadStatus::New->value]]]])),
            Stat::make('Nilai pipeline', LeadFormat::compact($pipeline))
                ->description('Dihubungi + Negosiasi')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('primary')
                ->chart($won),
            Stat::make('Rasio deal (90 hari)', $rate.'%')
                ->description("{$wonCount} deal dari {$closedCount} prospek ditutup")
                ->descriptionIcon(Heroicon::OutlinedTrophy)
                ->color($rate >= 40 ? 'success' : 'warning'),
            Stat::make('Lamaran kerja', array_sum(array_slice($apps, -4)))
                ->description('4 minggu terakhir')
                ->descriptionIcon(Heroicon::OutlinedIdentification)
                ->chart($apps)
                ->color('info'),
        ];
    }
}

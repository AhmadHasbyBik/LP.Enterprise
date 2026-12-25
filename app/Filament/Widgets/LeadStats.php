<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Filament\Resources\JobOpenings\JobOpeningResource;
use App\Filament\Resources\Leads\LeadFormat;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\Lead;
use App\Models\Post;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

/**
 * Angka utama dengan sparkline 8 minggu: prospek, pipeline, artikel, lowongan, pelamar.
 */
class LeadStats extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = ['default' => 'full'];

    protected ?string $pollingInterval = '60s';

    protected function getColumns(): int|array|null
    {
        return ['default' => 1, 'md' => 2, 'xl' => 3];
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
            return $now > 0 ? __('Naik dari minggu lalu (0)') : __('Sama dengan minggu lalu');
        }

        $pct = (int) round(($now - $before) / $before * 100);

        return __(':persen% dari minggu lalu', ['persen' => ($pct >= 0 ? '+' : '').$pct]);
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
        [$appsPrev, $appsCurrent] = array_slice($apps, -2);

        $posts = self::weekly(fn ($q) => $q->published(), 8, 'published_at', Post::class);
        $postCount = Post::query()->published()->count();
        $postsMonth = array_sum(array_slice($posts, -4));

        $jobs = self::weekly(fn ($q) => $q->published(), 8, 'published_at', JobOpening::class);
        $openJobs = JobOpening::query()->open()->count();

        return [
            Stat::make(__('Prospek minggu ini'), $current)
                ->description(self::delta($current, $prev))
                ->descriptionIcon($current >= $prev ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->color($current >= $prev ? 'success' : 'danger')
                ->chart($weekly)
                ->url(LeadResource::getUrl('index')),
            Stat::make(__('Menunggu dihubungi'), $open)
                ->description($open ? __('Status “Baru”, segera tindak lanjuti') : __('Semua prospek sudah ditangani'))
                ->descriptionIcon(Heroicon::OutlinedBellAlert)
                ->color($open > 5 ? 'warning' : 'primary')
                ->url(LeadResource::getUrl('index', ['tableFilters' => ['status' => ['values' => [LeadStatus::New->value]]]])),
            Stat::make(__('Nilai pipeline'), LeadFormat::compact($pipeline))
                ->description(__('Dihubungi + Negosiasi · rasio deal 90 hari :rasio% (:menang/:selesai)', ['rasio' => $rate, 'menang' => $wonCount, 'selesai' => $closedCount]))
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color($rate >= 40 ? 'success' : 'primary')
                ->chart($won),
            Stat::make(__('Artikel terbit'), $postCount)
                ->description($postsMonth ? __(':jumlah terbit dalam 4 minggu terakhir', ['jumlah' => $postsMonth]) : __('Belum ada artikel baru 4 minggu ini'))
                ->descriptionIcon(Heroicon::OutlinedNewspaper)
                ->color('primary')
                ->chart($posts)
                ->url(PostResource::getUrl('index')),
            Stat::make(__('Lowongan aktif'), $openJobs)
                ->description($openJobs ? __('Sedang dibuka di halaman Karier') : __('Tidak ada lowongan yang dibuka'))
                ->descriptionIcon(Heroicon::OutlinedBriefcase)
                ->color($openJobs ? 'info' : 'gray')
                ->chart($jobs)
                ->url(JobOpeningResource::getUrl('index')),
            Stat::make(__('Pelamar baru minggu ini'), $appsCurrent)
                ->description(self::delta($appsCurrent, $appsPrev))
                ->descriptionIcon(Heroicon::OutlinedIdentification)
                ->chart($apps)
                ->color('info')
                ->url(JobApplicationResource::getUrl('index')),
        ];
    }
}

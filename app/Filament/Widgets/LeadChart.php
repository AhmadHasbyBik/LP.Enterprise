<?php

namespace App\Filament\Widgets;

use App\Enums\LeadStatus;
use App\Support\Edition;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

/**
 * Prospek masuk vs deal per minggu (12 minggu).
 */
class LeadChart extends ChartWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 3];

    protected ?string $maxHeight = '280px';

    public function getHeading(): string
    {
        return __('Prospek per minggu');
    }

    public function getDescription(): string
    {
        return __('Masuk vs deal, 12 minggu terakhir');
    }

    protected function getData(): array
    {
        $weeks = 12;
        $labels = collect(range($weeks - 1, 0))->map(fn ($i) => now()->startOfWeek()->subWeeks($i)->locale(Edition::locale())->translatedFormat(__('d M')))->all();

        return [
            'datasets' => [
                [
                    'label' => __('Masuk'),
                    'data' => LeadStats::weekly(fn ($q) => $q, $weeks),
                    'borderColor' => '#56700f',
                    'backgroundColor' => 'rgba(86, 112, 15, 0.10)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 5,
                    'borderWidth' => 2,
                ],
                [
                    'label' => __('Deal'),
                    'data' => LeadStats::weekly(fn ($q) => $q->where('status', LeadStatus::Won->value), $weeks, 'closed_at'),
                    'borderColor' => '#8fc514',
                    'backgroundColor' => 'transparent',
                    'borderDash' => [4, 4],
                    'tension' => 0.35,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 5,
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => true, 'position' => 'bottom', 'labels' => ['usePointStyle' => true, 'boxWidth' => 6]]],
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'grid' => ['color' => 'rgba(125, 125, 117,0.15)']],
                'x' => ['grid' => ['display' => false]],
            ],
            'interaction' => ['intersect' => false, 'mode' => 'index'],
        ];
    }
}

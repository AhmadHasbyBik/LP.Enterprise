<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Service;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

/**
 * Prospek per layanan (90 hari).
 */
class LeadsByService extends ChartWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 4;

    protected ?string $heading = 'Prospek per layanan';

    protected ?string $description = '90 hari terakhir';

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 2];

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $counts = Lead::query()
            ->where('created_at', '>=', now()->subDays(90))
            ->selectRaw('service_id, COUNT(*) as aggregate')
            ->groupBy('service_id')
            ->pluck('aggregate', 'service_id');

        $services = Service::query()->orderBy('sort')->get();
        $labels = $services->map(fn (Service $s) => str($s->getTranslation('title', 'id', false))->limit(28)->toString())->all();
        $data = $services->map(fn (Service $s) => (int) ($counts[$s->id] ?? 0))->all();

        if ($counts->has('')) {
            $labels[] = 'Belum memilih';
            $data[] = (int) $counts[''];
        }

        return [
            'datasets' => [[
                'label' => 'Prospek',
                'data' => $data,
                'backgroundColor' => '#56700f',
                'hoverBackgroundColor' => '#8fc514',
                'borderRadius' => 4,
                'barThickness' => 14,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => [
                'x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'grid' => ['color' => 'rgba(125, 125, 117,0.15)']],
                'y' => ['grid' => ['display' => false]],
            ],
        ];
    }
}

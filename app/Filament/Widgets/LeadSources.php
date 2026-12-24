<?php

namespace App\Filament\Widgets;

use App\Enums\LeadSource;
use App\Models\Lead;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

/**
 * Sumber prospek (90 hari) — termasuk utm_source bila ada.
 */
class LeadSources extends ChartWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 3;

    protected ?string $heading = 'Sumber prospek';

    protected ?string $description = '90 hari terakhir';

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 1];

    protected ?string $maxHeight = '280px';

    private const COLORS = ['#2753d8', '#ff6114', '#d9a21b', '#2f7d95', '#9ca3af', '#8eb0fb', '#ffa66d'];

    protected function getData(): array
    {
        $rows = Lead::query()->where('created_at', '>=', now()->subDays(90))->get(['source', 'utm']);

        $counts = $rows->countBy(function (Lead $lead): string {
            $utm = $lead->utm['utm_source'] ?? null;

            return $utm ? ucfirst(strtolower((string) $utm)) : ($lead->source instanceof LeadSource ? $lead->source->getLabel() : 'Lainnya');
        })->sortDesc()->take(6);

        return [
            'datasets' => [[
                'data' => $counts->values()->all(),
                'backgroundColor' => array_slice(self::COLORS, 0, $counts->count()),
                'borderWidth' => 0,
                'hoverOffset' => 6,
            ]],
            'labels' => $counts->keys()->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '68%',
            'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['usePointStyle' => true, 'boxWidth' => 6]]],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}

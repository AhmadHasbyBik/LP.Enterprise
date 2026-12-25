<?php

namespace App\Filament\Widgets;

use App\Enums\PublishStatus;
use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\JobOpenings\JobOpeningResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Models\CaseStudy;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\Service;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\Widget;

/**
 * Ringkasan konten: terbit, draf, terjadwal, dan pos terpopuler.
 */
class ContentOverview extends Widget
{
    use HasWidgetShield;

    protected static ?int $sort = 6;

    protected string $view = 'filament.widgets.content-overview';

    protected int|string|array $columnSpan = ['default' => 'full', 'xl' => 2];

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $count = fn (string $model) => [
            'live' => $model::query()->published()->count(),
            'draft' => $model::query()->where('status', PublishStatus::Draft->value)->count(),
            'scheduled' => $model::query()->where('status', PublishStatus::Published->value)->where('published_at', '>', now())->count(),
        ];

        return [
            'rows' => [
                ['label' => ucfirst(PostResource::getPluralModelLabel()), 'url' => PostResource::getUrl('index')] + $count(Post::class),
                ['label' => ucfirst(ServiceResource::getPluralModelLabel()), 'url' => ServiceResource::getUrl('index')] + $count(Service::class),
                ['label' => ucfirst(CaseStudyResource::getPluralModelLabel()), 'url' => CaseStudyResource::getUrl('index')] + $count(CaseStudy::class),
                ['label' => ucfirst(JobOpeningResource::getPluralModelLabel()), 'url' => JobOpeningResource::getUrl('index')] + $count(JobOpening::class),
            ],
            'popular' => Post::query()->published()->orderByDesc('views')->limit(4)->get(),
        ];
    }
}

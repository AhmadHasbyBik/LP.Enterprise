<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Localized;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

abstract class SiteController extends Controller
{
    protected function render(string $component, array $props, Seo $seo): Response
    {
        return Inertia::render($component, [...$props, 'seo' => $seo->toArray()]);
    }

    protected function page(string $key): ?Page
    {
        // Model tidak di-cache (Laravel 13 menolak unserialize objek; cache hanya untuk array hasil Present).
        return Page::query()->where('key', $key)->with('media')->first();
    }

    /** Props standar dari model Page (judul, subjudul, blok). */
    protected function pageProps(?Page $page): array
    {
        if (! $page) {
            return ['page' => ['title' => '', 'subtitle' => '', 'body' => null, 'content' => [], 'image' => null]];
        }

        return ['page' => [
            'title' => $page->title,
            'subtitle' => $page->subtitle,
            'body' => $page->body,
            'content' => $page->blocks(),
            'image' => $page->image('cover'),
        ]];
    }

    protected function pageSeo(?Page $page, string $route, ?array $crumbs = null): Seo
    {
        $seo = Seo::make()
            ->title($page?->seoTitle() ?: $page?->title)
            ->description($page?->seoDescription() ?: $page?->subtitle)
            ->image($page?->ogImageUrl())
            ->alternates(Localized::alternates($route))
            ->noindex((bool) $page?->seoNoindex());

        if ($crumbs !== null) {
            $seo->breadcrumbs([$this->homeCrumb(), ...$crumbs]);
        }

        return $seo;
    }

    protected function homeCrumb(): array
    {
        return ['name' => __('site.nav.home'), 'url' => Localized::route('home')];
    }

    protected function crumb(string $name, string $route, array $params = []): array
    {
        return ['name' => $name, 'url' => Localized::route($route, $params)];
    }
}

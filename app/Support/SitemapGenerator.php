<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * Membuat public/sitemap.xml multibahasa (hreflang) dengan spatie/laravel-sitemap.
 */
class SitemapGenerator
{
    public static function generate(): int
    {
        $sitemap = Sitemap::create();
        $count = 0;

        $static = ['home' => 1.0, 'about' => 0.8, 'services.index' => 0.9, 'cases.index' => 0.8, 'insights.index' => 0.8, 'careers.index' => 0.6, 'contact' => 0.8, 'privacy' => 0.2];

        foreach ($static as $route => $priority) {
            $count += self::addLocalized($sitemap, $route, fn () => [], $priority, now());
        }

        $models = [
            'services.show' => [Service::class, 0.9],
            'cases.show' => [CaseStudy::class, 0.7],
            'insights.show' => [Post::class, 0.7],
            'careers.show' => [JobOpening::class, 0.5],
        ];

        foreach ($models as $route => [$class, $priority]) {
            $query = $class === JobOpening::class ? $class::query()->open() : $class::query()->published();

            $query->get()->each(function (Model $model) use ($sitemap, $route, $priority, &$count) {
                $count += self::addLocalized(
                    $sitemap,
                    $route,
                    fn (string $locale) => ($slug = $model->getTranslation('slug', $locale, false)) ? ['slug' => $slug] : null,
                    $priority,
                    $model->updated_at,
                );
            });
        }

        $sitemap->writeToFile(public_path('sitemap.xml'));

        return $count;
    }

    protected static function addLocalized(Sitemap $sitemap, string $route, callable $params, float $priority, $modified): int
    {
        $urls = Localized::alternates($route, $params);
        $added = 0;

        foreach ($urls as $locale => $url) {
            $tag = Url::create($url)->setPriority($priority)->setLastModificationDate($modified ?? now());

            foreach ($urls as $altLocale => $altUrl) {
                $tag->addAlternate($altUrl, $altLocale);
            }

            if (isset($urls[config('site.default_locale')])) {
                $tag->addAlternate($urls[config('site.default_locale')], 'x-default');
            }

            $sitemap->add($tag);
            $added++;
        }

        return $added;
    }
}

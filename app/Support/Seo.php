<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Pembangun metadata SEO per halaman. Hasilnya dikirim sebagai prop `seo` dan dirender
 * di Blade (app.blade.php) sehingga crawler mendapat meta tanpa SSR Node.
 */
class Seo
{
    protected ?string $title = null;

    protected ?string $description = null;

    protected ?string $image = null;

    protected string $type = 'website';

    protected ?string $canonical = null;

    /** @var array<string, string> */
    protected array $alternates = [];

    /** @var array<int, array> */
    protected array $schema = [];

    /** @var array<int, array{name: string, url: string}> */
    protected array $breadcrumbs = [];

    protected bool $noindex = false;

    protected array $article = [];

    protected bool $rawTitle = false;

    public static function make(): self
    {
        return new self;
    }

    public function title(?string $title, bool $raw = false): self
    {
        $this->title = $title;
        $this->rawTitle = $raw;

        return $this;
    }

    public function description(?string $description): self
    {
        $this->description = $description ? Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($description))), 165) : null;

        return $this;
    }

    public function image(?string $url): self
    {
        $this->image = $url ?: $this->image;

        return $this;
    }

    public function type(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function canonical(string $url): self
    {
        $this->canonical = $url;

        return $this;
    }

    /** @param  array<string, string>  $alternates */
    public function alternates(array $alternates): self
    {
        $this->alternates = $alternates;

        return $this;
    }

    public function schema(array ...$items): self
    {
        foreach ($items as $item) {
            if ($item) {
                $this->schema[] = $item;
            }
        }

        return $this;
    }

    /** @param  array<int, array{name: string, url: string}>  $items */
    public function breadcrumbs(array $items): self
    {
        $this->breadcrumbs = $items;

        return $this;
    }

    public function noindex(bool $noindex = true): self
    {
        $this->noindex = $this->noindex || $noindex;

        return $this;
    }

    public function article(array $data): self
    {
        $this->article = $data;

        return $this;
    }

    public function toArray(): array
    {
        $locale = app()->getLocale();
        $brand = Settings::get('brand_name', config('app.name'));
        $suffix = Settings::get('seo_title_suffix') ?: $brand;
        $title = $this->title
            ? ($this->rawTitle ? $this->title : "{$this->title} — {$suffix}")
            : $brand.' — '.Settings::t('tagline');

        $canonical = $this->canonical ?: ($this->alternates[$locale] ?? url()->current());
        $image = $this->image ?: (Settings::get('default_og_image') ? asset('storage/'.Settings::get('default_og_image')) : asset(Edition::pick('images/og-default.jpg', 'images/og-default-en.jpg')));

        $alternates = collect($this->alternates)->map(fn ($href, $lang) => ['hreflang' => $lang, 'href' => $href])->values();

        if (isset($this->alternates[config('site.default_locale')])) {
            $alternates->push(['hreflang' => 'x-default', 'href' => $this->alternates[config('site.default_locale')]]);
        }

        $schema = [Schema::organization(), ...$this->schema];

        if ($this->breadcrumbs) {
            $schema[] = Schema::breadcrumbs($this->breadcrumbs);
        }

        return [
            'title' => $title,
            'description' => $this->description ?: Settings::t('description'),
            'canonical' => $canonical,
            'image' => $image,
            'type' => $this->type,
            'locale' => config("site.og_locales.{$locale}"),
            'siteName' => $brand,
            'alternates' => $alternates->all(),
            'urls' => $this->alternates,
            'noindex' => $this->noindex,
            'article' => $this->article,
            'breadcrumbs' => $this->breadcrumbs,
            'jsonLd' => $schema,
        ];
    }
}

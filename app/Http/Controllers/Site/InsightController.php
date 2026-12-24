<?php

namespace App\Http\Controllers\Site;

use App\Models\Post;
use App\Models\PostCategory;
use App\Support\Localized;
use App\Support\Present;
use App\Support\Schema;
use App\Support\Seo;
use App\Support\Settings;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Response;

class InsightController extends SiteController
{
    public function index(Request $request): Response
    {
        $page = $this->page('insights');
        $locale = app()->getLocale();
        $categoryParam = $locale === 'id' ? 'kategori' : 'category';
        $categorySlug = (string) $request->query($categoryParam, $request->query('kategori', ''));
        $q = trim((string) $request->query('q', ''));

        $categories = PostCategory::query()->orderBy('sort')->withCount(['posts' => fn (Builder $b) => $b->published()])->get();
        $active = $categorySlug ? $categories->first(fn ($c) => $c->slugFor() === $categorySlug) : null;

        $posts = Post::query()->published()
            ->with(['media', 'category', 'author'])
            ->when($active, fn (Builder $b) => $b->where('post_category_id', $active->id))
            ->when($q !== '', function (Builder $b) use ($q, $locale) {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], mb_strtolower($q)).'%';
                $grammar = $b->getQuery()->getGrammar();
                $b->where(function (Builder $w) use ($grammar, $locale, $like) {
                    foreach (['title', 'excerpt', 'body'] as $column) {
                        $w->orWhereRaw('LOWER('.$grammar->wrap("{$column}->{$locale}").') LIKE ?', [$like]);
                    }
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $seo = $this->pageSeo($page, 'insights.index', [$this->crumb($page?->title ?? __('site.nav.insights'), 'insights.index')]);

        if ($q !== '' || $request->has('page')) {
            $seo->noindex();
        }

        return $this->render('insights/index', [
            ...$this->pageProps($page),
            'posts' => [
                'data' => $posts->getCollection()->map(fn ($p) => Present::postCard($p))->all(),
                'currentPage' => $posts->currentPage(),
                'lastPage' => $posts->lastPage(),
                'total' => $posts->total(),
                'prev' => $posts->previousPageUrl(),
                'next' => $posts->nextPageUrl(),
            ],
            'categories' => $categories->map(fn ($c) => [...Present::category($c), 'count' => $c->posts_count])->all(),
            'filters' => ['category' => $active?->slugFor(), 'q' => $q, 'param' => $categoryParam],
            'rssUrl' => Localized::route('insights.rss'),
        ], $seo);
    }

    public function show(string $slug): Response
    {
        $post = Post::query()->published()->whereSlug($slug)->with(['media', 'category', 'author.media'])->firstOrFail();
        Post::withoutTimestamps(fn () => $post->newQuery()->whereKey($post->id)->increment('views'));

        return $this->present($post);
    }

    public function present(Post $post, bool $preview = false): Response
    {
        $url = Localized::route('insights.show', ['slug' => $post->slugFor()]);
        $image = $post->ogImageUrl();

        $related = Post::query()->published()->whereKeyNot($post->id)
            ->orderByRaw('post_category_id = ? desc', [$post->post_category_id ?? 0])
            ->latest('published_at')->with(['media', 'category', 'author'])->limit(3)->get()
            ->map(fn ($p) => Present::postCard($p))->all();

        $seo = Seo::make()
            ->title($post->seoTitle() ?: $post->title)
            ->description($post->seoDescription() ?: $post->excerpt)
            ->image($image)
            ->type('article')
            ->article([
                'publishedTime' => $post->published_at?->toIso8601String(),
                'modifiedTime' => $post->updated_at?->toIso8601String(),
                'section' => $post->category?->name,
                'author' => $post->author?->name,
            ])
            ->alternates(Localized::alternates('insights.show', fn ($l) => ($s = $post->getTranslation('slug', $l, false)) ? ['slug' => $s] : null))
            ->breadcrumbs([
                $this->homeCrumb(),
                $this->crumb(__('site.nav.insights'), 'insights.index'),
                ['name' => $post->title, 'url' => $url],
            ])
            ->schema(Schema::article($post, $url, $image))
            ->noindex($preview || $post->seoNoindex());

        return $this->render('insights/show', ['post' => Present::post($post), 'related' => $related, 'preview' => $preview], $seo);
    }

    public function rss(): HttpResponse
    {
        $posts = Post::query()->published()->latest('published_at')->with(['category', 'author'])->limit(30)->get();

        return response()
            ->view('feeds.rss', [
                'posts' => $posts,
                'title' => Settings::get('brand_name').' — '.__('site.nav.insights'),
                'description' => Settings::t('description'),
                'link' => Localized::route('insights.index'),
                'self' => Localized::route('insights.rss'),
            ])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}

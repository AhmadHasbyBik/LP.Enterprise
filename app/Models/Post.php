<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedSlug;
use App\Models\Concerns\HasPublishing;
use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Post extends Model implements HasMedia
{
    use HasLocalizedSlug, HasPublishing, HasResponsiveMedia, HasSeo, HasTranslations, LogsContentActivity, SanitizesRichText;

    protected $fillable = [
        'post_category_id', 'author_id', 'title', 'slug', 'excerpt', 'body', 'reading_time',
        'is_featured', 'status', 'published_at', 'seo',
    ];

    public array $translatable = ['title', 'slug', 'excerpt', 'body'];

    protected array $richText = ['body'];

    protected array $mediaSlots = ['cover' => true, 'og' => true];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            $words = str_word_count(strip_tags((string) $post->getTranslation('body', config('site.default_locale'), false)));
            $post->reading_time = max(1, (int) ceil($words / 200));
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'author_id');
    }
}

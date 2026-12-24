<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedSlug;
use App\Models\Concerns\HasPublishing;
use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Service extends Model implements HasMedia
{
    use HasLocalizedSlug, HasPublishing, HasResponsiveMedia, HasSeo, HasTranslations, LogsContentActivity, SanitizesRichText;

    protected $fillable = [
        'key', 'title', 'slug', 'icon', 'excerpt', 'problem', 'approach', 'outcome', 'industries',
        'deliverables', 'process', 'highlights', 'is_featured', 'status', 'published_at', 'sort', 'seo',
    ];

    public array $translatable = ['title', 'slug', 'excerpt', 'problem', 'approach', 'outcome', 'industries', 'deliverables', 'process'];

    protected array $richText = ['problem', 'approach', 'outcome'];

    protected array $mediaSlots = ['cover' => true, 'og' => true];

    protected function casts(): array
    {
        return ['highlights' => 'array', 'is_featured' => 'boolean'];
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort');
    }

    public function caseStudies(): HasMany
    {
        return $this->hasMany(CaseStudy::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}

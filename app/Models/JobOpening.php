<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedSlug;
use App\Models\Concerns\HasPublishing;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class JobOpening extends Model
{
    use HasLocalizedSlug, HasPublishing, HasSeo, HasTranslations, LogsContentActivity, SanitizesRichText;

    public const EMPLOYMENT_TYPES = [
        'full_time' => ['id' => 'Penuh waktu', 'en' => 'Full-time'],
        'contract' => ['id' => 'Kontrak', 'en' => 'Contract'],
        'internship' => ['id' => 'Magang', 'en' => 'Internship'],
        'part_time' => ['id' => 'Paruh waktu', 'en' => 'Part-time'],
    ];

    public const WORK_MODES = [
        'onsite' => ['id' => 'Di kantor', 'en' => 'On-site'],
        'hybrid' => ['id' => 'Hibrida', 'en' => 'Hybrid'],
        'remote' => ['id' => 'Jarak jauh', 'en' => 'Remote'],
    ];

    protected $fillable = [
        'title', 'slug', 'department', 'location', 'employment_type', 'work_mode', 'salary_range',
        'summary', 'body', 'closes_at', 'status', 'published_at', 'sort', 'seo',
    ];

    public array $translatable = ['title', 'slug', 'department', 'summary', 'body'];

    protected array $richText = ['body'];

    protected function casts(): array
    {
        return ['closes_at' => 'date'];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->published()->where(fn (Builder $q) => $q->whereNull('closes_at')->orWhereDate('closes_at', '>=', today()));
    }

    public function isOpen(): bool
    {
        return $this->isLive() && ($this->closes_at === null || $this->closes_at->endOfDay()->isFuture());
    }

    public function employmentLabel(?string $locale = null): string
    {
        return self::EMPLOYMENT_TYPES[$this->employment_type][$locale ?? app()->getLocale()] ?? $this->employment_type;
    }

    public function workModeLabel(?string $locale = null): string
    {
        return self::WORK_MODES[$this->work_mode][$locale ?? app()->getLocale()] ?? $this->work_mode;
    }
}

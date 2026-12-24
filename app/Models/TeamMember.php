<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class TeamMember extends Model implements HasMedia
{
    use HasResponsiveMedia, HasTranslations, LogsContentActivity;

    protected $fillable = ['name', 'position', 'bio', 'credentials', 'email', 'linkedin_url', 'is_leadership', 'is_visible', 'sort'];

    public array $translatable = ['position', 'bio'];

    protected array $mediaSlots = ['photo' => true];

    protected function casts(): array
    {
        return ['is_leadership' => 'boolean', 'is_visible' => 'boolean'];
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('');
    }
}

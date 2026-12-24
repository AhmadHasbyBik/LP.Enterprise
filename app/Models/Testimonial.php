<?php

namespace App\Models;

use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model implements HasMedia
{
    use HasResponsiveMedia, HasTranslations, LogsContentActivity;

    protected $fillable = ['quote', 'author_name', 'author_role', 'company', 'rating', 'is_featured', 'is_visible', 'sort'];

    public array $translatable = ['quote', 'author_role'];

    protected array $mediaSlots = ['photo' => true];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_visible' => 'boolean', 'rating' => 'integer'];
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }
}

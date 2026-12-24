<?php

namespace App\Models;

use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use HasTranslations, LogsContentActivity;

    protected $fillable = ['service_id', 'question', 'answer', 'is_visible', 'sort'];

    public array $translatable = ['question', 'answer'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }
}

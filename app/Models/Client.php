<?php

namespace App\Models;

use App\Enums\ClientType;
use App\Models\Concerns\HasResponsiveMedia;
use App\Models\Concerns\LogsContentActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

/** Klien, mitra, sertifikasi, dan penghargaan. */
class Client extends Model implements HasMedia
{
    use HasResponsiveMedia, HasTranslations, LogsContentActivity;

    protected $fillable = ['name', 'type', 'description', 'industry', 'url', 'year', 'is_visible', 'sort'];

    public array $translatable = ['description', 'industry'];

    protected array $mediaSlots = ['logo' => true];

    protected function casts(): array
    {
        return ['type' => ClientType::class, 'is_visible' => 'boolean'];
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }

    public function scopeOfType(Builder $q, ClientType $type): Builder
    {
        return $q->where('type', $type->value);
    }
}

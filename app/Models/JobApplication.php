<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class JobApplication extends Model implements HasMedia
{
    use InteractsWithMedia, LogsActivity;

    protected $fillable = [
        'job_opening_id', 'name', 'email', 'phone', 'linkedin_url', 'portfolio_url', 'cover_letter',
        'status', 'notes', 'rating', 'locale', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return ['status' => ApplicationStatus::class];
    }

    public function registerMediaCollections(): void
    {
        // CV disimpan di disk privat (tidak bisa diakses publik).
        $this->addMediaCollection('cv')->singleFile()->useDisk('local');
    }

    public function jobOpening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('karier')->logOnly(['status', 'notes', 'rating'])->logOnlyDirty()->dontLogEmptyChanges();
    }
}

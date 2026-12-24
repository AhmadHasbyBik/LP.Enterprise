<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

trait LogsContentActivity
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('konten')
            ->logFillable()
            ->logOnlyDirty()
            ->logExcept(['updated_at', 'created_at', 'views', 'sort'])
            ->dontLogEmptyChanges();
    }
}

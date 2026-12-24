<?php

namespace App\Observers;

use App\Support\ContentCache;

/** Membersihkan cache konten setiap ada perubahan dari admin. */
class ContentObserver
{
    public function saved(): void
    {
        ContentCache::flush();
    }

    public function deleted(): void
    {
        ContentCache::flush();
    }
}

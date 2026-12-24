<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Cache konten berversi. Semua kunci memakai nomor versi; observer menaikkan versi
 * setiap ada perubahan konten sehingga seluruh cache konten otomatis kedaluwarsa
 * (bekerja di driver cache apa pun, termasuk `database` di cPanel).
 */
class ContentCache
{
    public const VERSION_KEY = 'content:version';

    public const TTL = 60 * 60 * 24;

    public static function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }

    public static function key(string $key): string
    {
        return 'content:v'.self::version().':'.app()->getLocale().':'.$key;
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function remember(string $key, Closure $callback): mixed
    {
        if (app()->runningUnitTests()) {
            return $callback();
        }

        return Cache::remember(self::key($key), self::TTL, $callback);
    }

    public static function flush(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }
}

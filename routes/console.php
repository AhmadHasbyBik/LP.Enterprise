<?php

use App\Support\DatabaseDump;
use App\Support\Edition;
use App\Support\SitemapGenerator;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('site:sitemap', function () {
    $count = SitemapGenerator::generate();
    $this->info(__('sitemap.xml dibuat (:jumlah URL).', ['jumlah' => $count]));
})->purpose(__('Buat ulang public/sitemap.xml'));

Artisan::command('site:backup-db {--keep=14}', function () {
    $file = DatabaseDump::create();
    $pruned = DatabaseDump::prune((int) $this->option('keep'));
    $this->info(__('Cadangan dibuat: :berkas', ['berkas' => basename($file)]).($pruned ? ' '.__('(:jumlah cadangan lama dihapus)', ['jumlah' => $pruned]) : ''));
})->purpose(__('Cadangkan basis data ke storage/app/private/backups (tanpa mysqldump)'));

/*
 * Jadwal — di cPanel cukup satu cron per menit:
 *   * * * * * cd /home/USER/app && php artisan schedule:run >> /dev/null 2>&1
 */
Schedule::command('site:sitemap')->dailyAt('02:00')->timezone(Edition::timezone()); // jam zona waktu bisnis (WIB di edisi Indonesia)
Schedule::command('site:backup-db')->dailyAt('02:30')->timezone(Edition::timezone());
Schedule::command('activitylog:clean')->weekly();
Schedule::call(fn () => DatabaseNotification::query()->whereNotNull('read_at')->where('created_at', '<', now()->subDays(90))->delete())->name('prune-notifications')->weekly();
Schedule::command('queue:work --stop-when-empty --tries=3 --max-time=50')->everyMinute()->withoutOverlapping();
Schedule::command('queue:prune-failed --hours=720')->daily();

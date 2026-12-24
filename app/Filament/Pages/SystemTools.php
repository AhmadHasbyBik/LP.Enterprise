<?php

namespace App\Filament\Pages;

use App\Support\ContentCache;
use App\Support\DatabaseDump;
use App\Support\Settings;
use App\Support\SitemapGenerator;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;
use UnitEnum;

/**
 * Alat sistem: buat ulang sitemap, bersihkan cache, cadangkan & unduh basis data, status sistem.
 */
class SystemTools extends Page
{
    use HasPageShield;

    protected string $view = 'filament.pages.system-tools';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::WrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Alat sistem';

    protected static ?string $title = 'Alat sistem';

    protected static ?string $slug = 'alat-sistem';

    public function getSubheading(): ?string
    {
        return 'Pemeliharaan situs tanpa perlu membuka terminal.';
    }

    /** @return array<int, array{label: string, value: string, ok: bool|null}> */
    public function getStatus(): array
    {
        $sitemap = public_path('sitemap.xml');
        $pending = $failed = null;

        try {
            $pending = DB::table('jobs')->count();
            $failed = DB::table('failed_jobs')->count();
        } catch (Throwable) {
        }

        $backups = DatabaseDump::list();

        return [
            ['label' => 'Versi PHP', 'value' => PHP_VERSION, 'ok' => version_compare(PHP_VERSION, '8.3.0', '>=')],
            ['label' => 'Versi Laravel', 'value' => app()->version(), 'ok' => null],
            ['label' => 'Mode', 'value' => app()->environment().(config('app.debug') ? ' · debug AKTIF' : ''), 'ok' => app()->isProduction() ? ! config('app.debug') : null],
            ['label' => 'Tautan storage', 'value' => is_link(public_path('storage')) || is_dir(public_path('storage')) ? 'Tersedia' : 'Belum dibuat (php artisan storage:link)', 'ok' => is_link(public_path('storage')) || is_dir(public_path('storage'))],
            ['label' => 'Sitemap', 'value' => is_file($sitemap) ? 'Diperbarui '.now()->setTimestamp(filemtime($sitemap))->diffForHumans() : 'Belum dibuat', 'ok' => is_file($sitemap)],
            ['label' => 'Antrean tertunda', 'value' => $pending === null ? '—' : (string) $pending, 'ok' => $pending === null ? null : $pending < 50],
            ['label' => 'Job gagal', 'value' => $failed === null ? '—' : (string) $failed, 'ok' => $failed === null ? null : $failed === 0],
            ['label' => 'Cadangan terakhir', 'value' => $backups ? now()->setTimestamp($backups[0]['time'])->diffForHumans() : 'Belum ada', 'ok' => $backups && $backups[0]['time'] > now()->subDays(2)->timestamp],
        ];
    }

    /** @return array<int, array{name: string, size: string, time: string}> */
    public function getBackups(): array
    {
        return collect(DatabaseDump::list())->take(10)->map(fn (array $b) => [
            'name' => $b['name'],
            'size' => Number::fileSize($b['size'], 1),
            'time' => now()->setTimestamp($b['time'])->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB',
        ])->all();
    }

    public function sitemapAction(): Action
    {
        return Action::make('sitemap')
            ->label('Buat ulang sitemap')
            ->icon(Heroicon::OutlinedMap)
            ->action(function (): void {
                $count = SitemapGenerator::generate();
                Notification::make()->title('Sitemap diperbarui')->body("{$count} URL (ID & EN) tercatat di sitemap.xml.")->success()->send();
            });
    }

    public function clearCacheAction(): Action
    {
        return Action::make('clearCache')
            ->label('Bersihkan cache')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('gray')
            ->requiresConfirmation()
            ->modalHeading('Bersihkan cache situs?')
            ->modalDescription('Konten, pengaturan, dan tampilan akan dimuat ulang dari basis data. Aman dilakukan kapan saja.')
            ->modalSubmitActionLabel('Bersihkan')
            ->action(function (): void {
                ContentCache::flush();
                Settings::flush();
                Cache::flush();
                Artisan::call('view:clear');

                Notification::make()->title('Cache dibersihkan')->success()->send();
            });
    }

    public function backupAction(): Action
    {
        return Action::make('backup')
            ->label('Cadangkan & unduh basis data')
            ->icon(Heroicon::OutlinedCircleStack)
            ->color('gray')
            ->action(function (): ?BinaryFileResponse {
                try {
                    $file = DatabaseDump::create();
                    DatabaseDump::prune();
                } catch (Throwable $e) {
                    report($e);
                    Notification::make()->title('Cadangan gagal')->body($e->getMessage())->danger()->send();

                    return null;
                }

                activity('sistem')->causedBy(auth()->user())->log('Mengunduh cadangan basis data');

                return response()->download($file);
            });
    }

    public function download(string $name): ?BinaryFileResponse
    {
        abort_unless(static::canAccess(), 403);
        $path = DatabaseDump::path($name);

        if (! $path) {
            Notification::make()->title('Berkas tidak ditemukan')->danger()->send();

            return null;
        }

        activity('sistem')->causedBy(auth()->user())->log('Mengunduh cadangan '.$name);

        return response()->download($path);
    }
}

<?php

namespace App\Filament\Pages;

use BackedEnum;
use Carbon\CarbonInterface;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use UnitEnum;

/**
 * Dasbor eksekutif dengan sapaan sesuai waktu (WIB).
 */
class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Home;

    protected static string|UnitEnum|null $navigationGroup = 'Dasbor';

    protected static ?string $navigationLabel = 'Ringkasan';

    protected static ?string $title = 'Dasbor';

    public static function now(): Carbon
    {
        return Carbon::now('Asia/Jakarta')->locale('id');
    }

    public static function greeting(?CarbonInterface $at = null): string
    {
        $hour = ($at ?? static::now())->hour;

        return match (true) {
            $hour >= 4 && $hour < 11 => 'Selamat pagi',
            $hour >= 11 && $hour < 15 => 'Selamat siang',
            $hour >= 15 && $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    }

    public function getHeading(): string|Htmlable
    {
        $name = str(auth()->user()?->name ?? '')->before(' ')->toString();

        return static::greeting().($name !== '' ? ', '.$name : '');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return static::now()->translatedFormat('l, d F Y').' · Ringkasan aktivitas situs dan prospek Anda.';
    }

    public function getColumns(): int|array
    {
        return ['default' => 1, 'md' => 2, 'xl' => 4];
    }
}

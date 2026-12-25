<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\TranslatesPageLabels;
use App\Support\Edition;
use BackedEnum;
use Carbon\CarbonInterface;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use UnitEnum;

/**
 * Dasbor eksekutif dengan sapaan sesuai waktu setempat (zona waktu bisnis).
 */
class Dashboard extends BaseDashboard
{
    use TranslatesPageLabels;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Home;

    protected static string|UnitEnum|null $navigationGroup = 'Dasbor';

    protected static ?string $navigationLabel = 'Ringkasan';

    protected static ?string $title = 'Dasbor';

    public static function now(): Carbon
    {
        return Carbon::now(Edition::timezone())->locale(Edition::locale());
    }

    public static function greeting(?CarbonInterface $at = null): string
    {
        $hour = ($at ?? static::now())->hour;
        $noon = Edition::isIntl() ? 12 : 11; // "Selamat siang" mulai pukul 11, "Good afternoon" pukul 12.

        return match (true) {
            $hour >= 4 && $hour < $noon => __('Selamat pagi'),
            $hour >= $noon && $hour < 15 => __('Selamat siang'),
            $hour >= 15 && $hour < 18 => __('Selamat sore'),
            default => __('Selamat malam'),
        };
    }

    public function getHeading(): string|Htmlable
    {
        $name = str(auth()->user()?->name ?? '')->before(' ')->toString();

        return static::greeting().($name !== '' ? ', '.$name : '');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return static::now()->translatedFormat(__('l, d F Y')).' · '.__('Ringkasan aktivitas situs dan prospek Anda.');
    }

    public function getColumns(): int|array
    {
        return ['default' => 1, 'md' => 2, 'xl' => 4];
    }
}

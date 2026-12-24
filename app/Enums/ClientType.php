<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ClientType: string implements HasColor, HasIcon, HasLabel
{
    case Client = 'client';
    case Partner = 'partner';
    case Certification = 'certification';
    case Award = 'award';

    public function getLabel(): string
    {
        return match ($this) {
            self::Client => 'Klien',
            self::Partner => 'Mitra',
            self::Certification => 'Sertifikasi',
            self::Award => 'Penghargaan',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Client => 'primary',
            self::Partner => 'info',
            self::Certification => 'success',
            self::Award => 'warning',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Client => 'heroicon-o-building-office-2',
            self::Partner => 'heroicon-o-link',
            self::Certification => 'heroicon-o-shield-check',
            self::Award => 'heroicon-o-trophy',
        };
    }
}

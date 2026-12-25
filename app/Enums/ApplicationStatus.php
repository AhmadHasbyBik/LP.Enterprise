<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ApplicationStatus: string implements HasColor, HasIcon, HasLabel
{
    case New = 'new';
    case Reviewing = 'reviewing';
    case Interview = 'interview';
    case Offered = 'offered';
    case Hired = 'hired';
    case Rejected = 'rejected';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => __('Baru'),
            self::Reviewing => __('Ditinjau'),
            self::Interview => __('Wawancara'),
            self::Offered => __('Penawaran'),
            self::Hired => __('Diterima'),
            self::Rejected => __('Tidak lanjut'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Reviewing => 'warning',
            self::Interview => 'primary',
            self::Offered => 'success',
            self::Hired => 'success',
            self::Rejected => 'danger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::New => 'heroicon-o-inbox-arrow-down',
            self::Reviewing => 'heroicon-o-eye',
            self::Interview => 'heroicon-o-chat-bubble-left-right',
            self::Offered => 'heroicon-o-document-check',
            self::Hired => 'heroicon-o-user-plus',
            self::Rejected => 'heroicon-o-x-circle',
        };
    }
}

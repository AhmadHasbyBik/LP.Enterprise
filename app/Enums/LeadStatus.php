<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum LeadStatus: string implements HasColor, HasIcon, HasLabel
{
    case New = 'new';
    case Contacted = 'contacted';
    case Negotiation = 'negotiation';
    case Won = 'won';
    case Lost = 'lost';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => __('Baru'),
            self::Contacted => __('Dihubungi'),
            self::Negotiation => __('Negosiasi'),
            self::Won => __('Deal'),
            self::Lost => __('Batal'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Contacted => 'warning',
            self::Negotiation => 'primary',
            self::Won => 'success',
            self::Lost => 'danger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::New => 'heroicon-o-sparkles',
            self::Contacted => 'heroicon-o-phone-arrow-up-right',
            self::Negotiation => 'heroicon-o-scale',
            self::Won => 'heroicon-o-trophy',
            self::Lost => 'heroicon-o-x-circle',
        };
    }
}

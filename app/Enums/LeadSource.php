<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum LeadSource: string implements HasColor, HasIcon, HasLabel
{
    case Website = 'website';
    case Whatsapp = 'whatsapp';
    case Referral = 'referral';
    case Event = 'event';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Website => __('Formulir situs'),
            self::Whatsapp => 'WhatsApp',
            self::Referral => __('Referensi'),
            self::Event => __('Acara'),
            self::Other => __('Lainnya'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Website => 'primary',
            self::Whatsapp => 'success',
            self::Referral => 'info',
            self::Event => 'warning',
            self::Other => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Website => 'heroicon-o-globe-alt',
            self::Whatsapp => 'heroicon-o-chat-bubble-oval-left',
            self::Referral => 'heroicon-o-user-group',
            self::Event => 'heroicon-o-calendar-days',
            self::Other => 'heroicon-o-ellipsis-horizontal-circle',
        };
    }
}

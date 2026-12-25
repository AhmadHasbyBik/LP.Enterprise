<?php

namespace App\Enums;

use App\Support\Edition;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum NoteType: string implements HasColor, HasIcon, HasLabel
{
    case Note = 'note';
    case Call = 'call';
    case Email = 'email';
    case Whatsapp = 'whatsapp';
    case Meeting = 'meeting';

    public function getLabel(): string
    {
        return match ($this) {
            self::Note => __('Catatan'),
            self::Call => Edition::pick('Telepon', 'Call'),
            self::Email => 'Email',
            self::Whatsapp => 'WhatsApp',
            self::Meeting => __('Rapat'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Note => 'gray',
            self::Call => 'info',
            self::Email => 'primary',
            self::Whatsapp => 'success',
            self::Meeting => 'warning',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Note => 'heroicon-o-pencil',
            self::Call => 'heroicon-o-phone',
            self::Email => 'heroicon-o-envelope',
            self::Whatsapp => 'heroicon-o-chat-bubble-oval-left',
            self::Meeting => 'heroicon-o-users',
        };
    }
}

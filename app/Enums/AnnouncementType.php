<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum AnnouncementType:string implements HasIcon,HasLabel,HasColor
{
    case Info = 'info';
    case Promo = 'promo';
    case Urgent = 'urgent';
    public function getIcon(): string|Htmlable|null|\BackedEnum
    {
        return match ($this) {
            self::Info => Heroicon::OutlinedInformationCircle,
            self::Promo => Heroicon::OutlinedGift,
            self::Urgent => Heroicon::OutlinedExclamationTriangle,
        };
    }
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Info => 'Info',
            self::Promo => 'Promo',
            self::Urgent => 'Urgent',
        };
    }

    public function getColor(): string|array|null
    {
       return match ($this) {
            self::Info => 'info',
            self::Promo => 'warning',
            self::Urgent => 'danger',
        };
    }
}

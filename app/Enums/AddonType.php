<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum AddonType: string implements HasLabel,HasIcon, HasColor
{
    case Meal = 'meal';
    case Tent = 'tent';
    case Transport = 'transport';
    case Gear = 'gear';
    case Other = 'other';

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Meal => Heroicon::OutlinedShoppingBag,
            self::Tent => Heroicon::OutlinedBuildingStorefront,
            self::Transport => Heroicon::OutlinedTruck,
            self::Gear => Heroicon::OutlinedWrench,
            self::Other => Heroicon::OutlinedBeaker,
        };
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Meal => 'Meal',
            self::Tent => 'Tent',
            self::Transport => 'Transport',
            self::Gear => 'Gear',
            self::Other => 'Other',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Meal => 'success',
            self::Tent => 'info',
            self::Transport => 'warning',
            self::Gear => 'danger',
            self::Other => 'gray',
        };
    }
}

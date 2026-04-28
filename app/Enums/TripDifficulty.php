<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TripDifficulty: string implements HasLabel, HasColor
{
    case Easy = 'Easy';
    case Moderate = 'Moderate';
    case Challenging = 'Challenging';
    case Tough = 'Tough';
    case Extreme = 'Extreme';

    public function getLabel(): ?string
    {
        return $this->value;
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Easy => 'success',
            self::Moderate => 'info',
            self::Challenging => 'warning',
            self::Tough => 'danger',
            self::Extreme => 'gray',
        };
    }
}

<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum PaymentStatus:string implements HasIcon, HasLabel,HasColor
{
    case Unpaid = 'unpaid';
    case Paid = 'paid';
    case Refund = 'refund';
    public function getIcon(): string|Htmlable|null|\BackedEnum
    {
        return match ($this) {
            self::Unpaid => Heroicon::OutlinedXCircle,
            self::Paid => Heroicon::OutlinedCheckCircle,
            self::Refund => Heroicon::OutlinedReceiptRefund,
        };
    }
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Unpaid => 'Unpaid',
            self::Paid => 'Paid',
            self::Refund => 'Refund',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Unpaid => 'danger',
            self::Paid => 'success',
            self::Refund => 'gray',
        };
    }
}

<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum PaymentsStatusEnum:string implements HasLabel, HasColor, HasIcon
{
    case PAID = 'paid';
    case PENDING    = 'pending';
    case FAILED    = 'failed';
    case REFUND = 'refunded';


    public function getLabel(): ?string
    {
        return match ($this) {
            self::PAID => __('fields.paid'),
            self::PENDING    => __('fields.pending'),
            self::FAILED    => __('fields.failed'),
            self::REFUND => __('fields.refunded'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PAID => 'success',
            self::PENDING    => 'info',
            self::FAILED    => 'info',
            self::REFUND => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PAID => 'heroicon-m-banknotes',
            self::PENDING    => 'heroicon-m-credit-card',
            self::FAILED    => 'heroicon-m-credit-card',
            self::REFUND => '',
        };
    }
}

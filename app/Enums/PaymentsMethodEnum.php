<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum PaymentsMethodEnum:string implements HasLabel, HasColor, HasIcon
{
    case ONLINE = 'online';
    case WALLET = 'wallet';
    case MANUAL    = 'manual';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ONLINE => __('fields.online'),
            self::WALLET => __('fields.wallet'),
            self::MANUAL    => __('fields.manual'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ONLINE => 'success',
            self::WALLET => 'warning',
            self::MANUAL    => 'info',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::ONLINE => 'heroicon-m-banknotes',
            self::WALLET => '',
            self::MANUAL    => 'heroicon-m-credit-card',
        };
    }
}

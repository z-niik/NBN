<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum InvestmentMethodEnum: string implements HasLabel, HasColor, HasIcon
{
    case PARTNERSHIP = 'partnership';
    case EQUITY = 'equity';
    case HYBRID = 'hybrid';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PARTNERSHIP => __('fields.partnership'),
            self::EQUITY => __('fields.equity'),
            self::HYBRID => __('fields.hybrid'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-banknotes';
    }
}

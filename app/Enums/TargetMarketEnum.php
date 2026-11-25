<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum TargetMarketEnum: string implements HasLabel, HasColor, HasIcon
{
    case B2B = 'b2b';
    case B2C = 'b2c';
    case B2G = 'b2g';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::B2B => __('fields.b2b'),
            self::B2C => __('fields.b2c'),
            self::B2G => __('fields.b2g'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-globe-alt';
    }
}

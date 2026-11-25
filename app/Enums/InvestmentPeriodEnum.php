<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum InvestmentPeriodEnum: string implements HasLabel, HasColor, HasIcon
{
    case SHORT_TERM = 'short_term';
    case MID_TERM = 'mid_term';
    case LONG_TERM = 'long_term';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SHORT_TERM => __('fields.short_term'),
            self::MID_TERM => __('fields.mid_term'),
            self::LONG_TERM => __('fields.long_term'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-clock';
    }
}

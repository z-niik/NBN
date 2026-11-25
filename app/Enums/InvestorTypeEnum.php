<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum InvestorTypeEnum: string implements HasLabel, HasColor, HasIcon
{
    case INDIVIDUAL = 'individual';
    case LEGAL = 'legal';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::INDIVIDUAL => __('fields.individual'),
            self::LEGAL => __('fields.legal'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::INDIVIDUAL => 'info',
            self::LEGAL => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::INDIVIDUAL => 'heroicon-m-user',
            self::LEGAL => 'heroicon-m-building-office',
        };
    }
}

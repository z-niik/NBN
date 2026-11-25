<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum ProfitabilityTimeEnum: string implements HasLabel, HasColor, HasIcon
{
    case LESS_1_YEAR = 'less_1_year';
    case ONE_TO_THREE_YEARS = '1_3_years';
    case MORE_3_YEARS = 'more_3_years';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LESS_1_YEAR => __('fields.less_1_year'),
            self::ONE_TO_THREE_YEARS => __('fields.one_to_three_years'),
            self::MORE_3_YEARS => __('fields.more_3_years'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-calendar-days';
    }
}

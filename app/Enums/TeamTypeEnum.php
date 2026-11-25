<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum TeamTypeEnum: string implements HasLabel, HasColor, HasIcon
{
    case FULL_TIME = 'full_time';
    case PART_TIME = 'part_time';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::FULL_TIME => __('fields.full_time'),
            self::PART_TIME => __('fields.part_time'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-users';
    }
}

<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum GeographicalPreferenceEnum: string implements HasLabel, HasColor, HasIcon
{
    case NO_LIMIT = 'no_limit';
    case SPECIFIC = 'specific';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::NO_LIMIT => __('fields.no_limit'),
            self::SPECIFIC => __('fields.specific'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-map-pin';
    }
}

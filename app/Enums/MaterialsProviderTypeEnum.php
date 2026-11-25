<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum MaterialsProviderTypeEnum: string implements HasLabel, HasColor, HasIcon
{
    case PRODUCER    = 'producer';
    case BROKER        = 'broker';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PRODUCER => __('fields.producer'),
            self::BROKER     => __('fields.broker'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PRODUCER => 'info',
            self::BROKER     => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PRODUCER => '',
            self::BROKER     => 'heroicon-m-star',
        };
    }
}

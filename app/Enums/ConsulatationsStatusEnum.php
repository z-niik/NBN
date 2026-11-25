<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum ConsulatationsStatusEnum:string implements HasLabel, HasColor, HasIcon
{
    case SCHEDULED         = 'scheduled';
    case ONGOING         = 'ongoing';
    case COMPLETED        = 'completed';
    case CANCELED       = 'canceled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SCHEDULED    => __('fields.scheduled'),
            self::ONGOING    => __('fields.ongoingv'),
            self::COMPLETED  => __('fields.completed'),
            self::CANCELED      => __('fields.canceled'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SCHEDULED    => 'success',
            self::ONGOING    => 'success',
            self::COMPLETED  => 'danger',
            self::CANCELED      => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::SCHEDULED    => 'heroicon-m-check',
            self::ONGOING    => 'heroicon-m-check',
            self::COMPLETED  => 'heroicon-m-x-mark',
            self::CANCELED      => 'heroicon-m-exclamation-triangle',
        };
    }
}

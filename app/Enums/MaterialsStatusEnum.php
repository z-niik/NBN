<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum MaterialsStatusEnum:string implements HasLabel, HasColor, HasIcon 
{

    case ACTIVE         = 'active';
    case PENDING        = 'pending';
    case EXPIRED       = 'expired';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ACTIVE    => __('fields.active'),
            self::PENDING  => __('fields.pending'),
            self::EXPIRED      => __('fields.expired'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE    => 'success',
            self::PENDING  => 'danger',
            self::EXPIRED      => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::ACTIVE    => 'heroicon-m-check',
            self::PENDING  => 'heroicon-m-x-mark',
            self::EXPIRED      => 'heroicon-m-exclamation-triangle',
        };
    }
}

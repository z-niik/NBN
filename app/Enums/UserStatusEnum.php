<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum UserStatusEnum:string implements HasLabel, HasColor, HasIcon 
{
    case ACTIVE     = 'active';
    case INACTIVE   = 'inactive';
    case BANNED     = 'banned';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ACTIVE    => __('fields.active'),
            self::INACTIVE  => __('fields.inactive'),
            self::BANNED    => __('fields.banned'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ACTIVE    => 'success',
            self::INACTIVE  => 'warning',
            self::BANNED    => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::ACTIVE    => 'heroicon-m-check',
            self::INACTIVE  => 'heroicon-m-x-mark',
            self::BANNED    => 'heroicon-m-hand-raised',
        };
    }
}

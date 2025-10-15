<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;


enum UserTypeEnum : string implements HasLabel,HasColor,HasIcon
{
    case USER = 'user';

    case CONSULTANT = 'consultant';

    case ADMIN = 'admin';

            public function getLabel(): ?string
    {
        return match ($this) {
            self::USER           =>  __('fields.user'),
            self::CONSULTANT     =>  __('fields.consultant'),
            self::ADMIN          =>  __('fields.admin'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::USER           => 'info',
            self::CONSULTANT     => 'info',
            self::ADMIN          => 'info',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::USER           => 'heroicon-m-star',
            self::CONSULTANT     => 'heroicon-m-star',
            self::ADMIN          => 'heroicon-m-star',
        };
    }
    
}

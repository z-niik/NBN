<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum CategoriesStatusEnum: string implements HasLabel, HasColor, HasIcon
{
   case ACTIVE      = 'active';
   case INACTIVE    = 'inactive';

   public function getLabel(): string
    {
            return match($this) {
                self::ACTIVE => __('fields.active'),
                self::INACTIVE => __('fields.inactive'),
        };
    }

   public function getColor(): string|array|null
    {
        return match($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'danger',
        };
    }

   public function getIcon() : string
    {
        return match($this){
            self::ACTIVE => 'heroicon-m-check',
            self::INACTIVE => 'heroicon-m-x-mark',
        };
    }
}

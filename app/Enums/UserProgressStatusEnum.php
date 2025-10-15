<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum UserProgressStatusEnum:string implements HasLabel, HasColor, HasIcon
{

    case NOT_STARTED        = 'not_started';
    case IN_PROGRESS        = 'in_progress';
    case COMPLETED          = 'completed';

   public function getLabel(): string
    {
        return match($this) {
            self::NOT_STARTED       => __('fields.not_started'),
            self::IN_PROGRESS       => __('fields.in_progress'),
            self::COMPLETED         => __('fields.completed'),
        };
    }

   public function getColor(): string|array|null
    {
        return match($this) {
            self::NOT_STARTED       => 'success',
            self::IN_PROGRESS       => 'warning',
            self::COMPLETED         => 'danger',
        };
    }

   public function getIcon() : string
    {
        return match($this){
            self::NOT_STARTED       => 'heroicon-m-check',
            self::IN_PROGRESS       => 'heroicon-m-x-mark',
            self::COMPLETED         => 'heroicon-m-x-mark',
        };
    }
}

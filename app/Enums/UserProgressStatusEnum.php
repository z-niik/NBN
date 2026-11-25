<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use ToneGabes\Filament\Icons\Enums\Phosphor;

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
            self::NOT_STARTED       => 'error',
            self::IN_PROGRESS       => 'neutral',
            self::COMPLETED         => 'success',
        };
    }

   public function getIcon() : string
    {
        return match($this){
            self::NOT_STARTED       => Phosphor::Circle->bold(),
            self::IN_PROGRESS       => Phosphor::Hourglass->bold(),
            self::COMPLETED         => Phosphor::CheckCircle->bold(),
        };
    }
}

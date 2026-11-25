<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum NotificationsTypeEnum:string implements HasLabel, HasColor, HasIcon
{
    case SYSTEM         = 'system';
    case CONSULTATION        = 'consultation';
    case PAYMENT       = 'payment';
    case PROGRESS        = 'progress';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SYSTEM    => __('fields.system'),
            self::CONSULTATION  => __('fields.consultation'),
            self::PAYMENT      => __('fields.payment'),
            self::PROGRESS      => __('fields.progress'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SYSTEM    => 'success',
            self::CONSULTATION  => 'danger',
            self::PAYMENT      => 'warning',
            self::PROGRESS      => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::SYSTEM    => 'heroicon-m-check',
            self::CONSULTATION  => 'heroicon-m-x-mark',
            self::PAYMENT      => 'heroicon-m-exclamation-triangle',
            self::PROGRESS      => 'heroicon-m-exclamation-triangle',
        };
    }
}

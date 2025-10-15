<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum bussinessCanvasesStatusEnum:string implements HasLabel, HasColor, HasIcon 
{

    case DRAFT         = 'draft';
    case COMPLETED        = 'completed';
    case UNDER_REVIEW       = 'under_review';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DRAFT    => __('fields.draft'),
            self::COMPLETED  => __('fields.completed'),
            self::UNDER_REVIEW      => __('fields.under_review'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DRAFT    => 'success',
            self::COMPLETED  => 'danger',
            self::UNDER_REVIEW      => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::DRAFT    => 'heroicon-m-check',
            self::COMPLETED  => 'heroicon-m-x-mark',
            self::UNDER_REVIEW      => 'heroicon-m-exclamation-triangle',
        };
    }
}

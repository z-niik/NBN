<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum CompanyTypeEnum: string implements HasLabel, HasColor, HasIcon
{
    case LLC = 'llc';
    case PRIVATE_JOINT_STOCK = 'private_joint_stock';
    case COOPERATIVE = 'cooperative';
    case OTHER = 'other';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::LLC => __('fields.llc'),
            self::PRIVATE_JOINT_STOCK => __('fields.private_joint_stock'),
            self::COOPERATIVE => __('fields.cooperative'),
            self::OTHER => __('fields.other'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-building-library';
    }
}

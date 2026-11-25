<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum BusinessStageEnum: string implements HasLabel, HasColor, HasIcon
{
    case IDEA = 'idea';
    case MVP = 'mvp';
    case SELLING = 'selling';
    case SCALING = 'scaling';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::IDEA => __('fields.idea'),
            self::MVP => __('fields.mvp'),
            self::SELLING => __('fields.selling'),
            self::SCALING => __('fields.scaling'),
        };
    }

    public function getColor(): string|array|null
    {
        return 'info';
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-chart-bar';
    }
}

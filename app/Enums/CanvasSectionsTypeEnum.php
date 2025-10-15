<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum CanvasSectionsTypeEnum:string implements HasLabel, HasColor, HasIcon
{
    case PARTNER            = 'partners';
    case ACTIVITIES         = 'activities';
    case RESOURCEES         = 'resources';
    case VALUE              = 'value';
    case RELATIONSHIPS      = 'relationships';
    case CHANNELS           = 'channels';
    case SEGMENTS           = 'segments';
    case COSTS              = 'costs';
    case REVENUES           = 'revenues';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PARTNER           => __('fields.partners'),
            self::ACTIVITIES        => __('fields.activities'),
            self::RESOURCEES        => __('fields.resources'),
            self::VALUE             => __('fields.value'),
            self::RELATIONSHIPS     => __('fields.relationships'),
            self::CHANNELS          => __('fields.channels'),
            self::SEGMENTS          => __('fields.segments'),
            self::COSTS             => __('fields.costs'),
            self::REVENUES          => __('fields.revenues'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::PARTNER           => 'success',
            self::ACTIVITIES        => 'info',
            self::RESOURCEES        => 'gray',
            self::VALUE             => 'primary',
            self::RELATIONSHIPS     => 'purple',
            self::CHANNELS          => 'pink',
            self::SEGMENTS          => 'teal',
            self::COSTS             => 'danger',
            self::REVENUES          => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PARTNER           => 'heroicon-o-handshake',
            self::ACTIVITIES        => 'heroicon-o-cog-8-tooth',
            self::RESOURCEES        => 'heroicon-o-cube',
            self::VALUE             => 'heroicon-o-star',
            self::RELATIONSHIPS     => 'heroicon-o-heart',
            self::CHANNELS          => 'heroicon-o-paper-airplane',
            self::SEGMENTS          => 'heroicon-o-users',
            self::COSTS             => 'heroicon-o-banknotes',
            self::REVENUES          => 'heroicon-o-currency-dollar',
        };
    }
}

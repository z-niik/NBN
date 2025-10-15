<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum ConsulatationsTypeEnum:string implements HasLabel, HasColor, HasIcon
{
    case ONLINE = 'online';
    case IN_PERSON = 'in_person';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ONLINE => __('fields.online'),
            self::IN_PERSON => __('fields.in_person'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::ONLINE => 'success',
            self::IN_PERSON => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::ONLINE => 'heroicon-m-banknotes',
            self::IN_PERSON => '',
        };
    }
}

<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use ToneGabes\Filament\Icons\Enums\Phosphor;

enum MaterialUnitEnum: string implements HasLabel, HasColor, HasIcon
{
    case KG     = 'kg';
    case G      = 'g';
    case L      = 'l';
    case ML     = 'ml';
    case M      = 'm';
    case CM     = 'cm';
    case PCS    = 'pcs';
    case PACK   = 'pack';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::KG        =>  __('fields.kg'),
            self::G         =>  __('fields.g'),
            self::L         =>  __('fields.l'),
            self::ML        =>  __('fields.ml'),
            self::M         =>  __('fields.m'),
            self::CM        =>  __('fields.cm'),
            self::PCS       =>  __('fields.pcs'),
            self::PACK      =>  __('fields.pack'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::KG        => 'primary',
            self::G         => 'secondary',
            self::L         => 'success',
            self::ML        => 'warning',
            self::M         => 'info',
            self::CM        => 'danger',
            self::PCS       => 'dark',
            self::PACK      => 'gray',
        };
    }

    public function getIcon(): null|string
        {
        return match ($this) {
            self::KG        => Phosphor::Cube,
            self::G         => Phosphor::Cube,
            self::L         => Phosphor::Drop,
            self::ML        => Phosphor::Drop,
            self::M         => Phosphor::Ruler,
            self::CM        => Phosphor::Ruler,
            self::PCS       => Phosphor::Package,
            self::PACK      => Phosphor::Package,
        };
    }
}

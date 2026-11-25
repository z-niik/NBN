<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum RegistrationStatusEnum: string implements HasLabel, HasColor, HasIcon
{
    case NOT_REGISTERED = 'not_registered';
    case IN_PROGRESS = 'in_progress';
    case REGISTERED = 'registered';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::NOT_REGISTERED => __('fields.not_registered'),
            self::IN_PROGRESS => __('fields.in_progress'),
            self::REGISTERED => __('fields.registered'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::REGISTERED => 'success',
            default => 'info',
        };
    }

    public function getIcon(): ?string
    {
        return 'heroicon-m-document-text';
    }
}

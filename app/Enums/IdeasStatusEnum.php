<?php

namespace App\Enums;

use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum IdeasStatusEnum:string implements HasLabel, HasColor, HasIcon
{
    case DRAFT        = 'draft';
    case SUBMITTED    = 'submitted';
    case REVIEWES     = 'reviewed';
    case APPROVED     = 'approved';
    case REJECTED     = 'rejected';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DRAFT    => __('fields.draft'),
            self::SUBMITTED  => __('fields.submitted'),
            self::REVIEWES    => __('fields.reviewed'),
            self::APPROVED    => __('fields.approved'),
            self::REJECTED    => __('fields.rejected'),
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DRAFT    => 'success',
            self::SUBMITTED  => 'warning',
            self::REVIEWES    => 'danger',
            self::APPROVED    => 'danger',
            self::REJECTED    => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::DRAFT    => 'heroicon-m-check',
            self::SUBMITTED  => 'heroicon-m-x-mark',
            self::REVIEWES    => 'heroicon-m-hand-raised',
            self::APPROVED    => 'heroicon-m-hand-raised',
            self::REJECTED    => 'heroicon-m-hand-raised',
        };
    }
}

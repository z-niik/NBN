<?php

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use ToneGabes\Filament\Icons\Enums\Phosphor;

enum NavigationGroup:string implements HasLabel, HasColor, HasIcon
{
    case Services = 'میزخدمت';
    case SupplyAndDemand = 'ویترین عرضه و تقاضا';
    case InvestmentOpportunities = 'فرصت های سرمایه گذاری';
    case Users = 'کاربران';
    case Messenger = 'پیام رسان';
    case Setting = 'تنظیمات';

    public function GetLabel(): string
    {
        return match($this) {
            self::Services => 'میزخدمت',
            self::SupplyAndDemand => 'ویترین عرضه و تقاضا',
            self::InvestmentOpportunities => 'فرصت های سرمایه گذاری',
            self::Users => 'کاربران',
            self::Messenger => 'پیام رسان',
            self::Setting => 'تنظیمات',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match($this) {
            self::Services => 'heroicon-o-cube-transparent',
            self::SupplyAndDemand => 'heroicon-o-rectangle-stack',
            self::InvestmentOpportunities => 'heroicon-o-arrow-trending-up',
            self::Users => 'heroicon-o-users',
            self::Messenger => 'heroicon-o-chat-bubble-left-right',
            self::Setting => 'heroicon-o-cog-8-tooth',
        };
     }
    public function getColor(): string|array|null
    {
        return match($this) {
            self::Services => 'primary',
            self::SupplyAndDemand => 'secondary',
            self::InvestmentOpportunities => 'success',
            self::Users => 'warning',
            self::Messenger => 'info',
            self::Setting => 'danger',
        };
    }
    public function toString(): string
    {
        return $this->value;
    }
}

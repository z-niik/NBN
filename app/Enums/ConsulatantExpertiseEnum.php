<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use ToneGabes\Filament\Icons\Enums\Phosphor;

enum ConsulatantExpertiseEnum:string implements HasLabel, HasColor, HasIcon
{
        case  INSURANCE_SOCIAL      = 'insurance_social';
        case  ENERGY                = 'energy';
        case  TAX                   = 'tax';
        case  LEGAL_REGULATIONS     = 'legal_regulations';
        case  FINANNCE_BANKING      = 'finance_banking';
        case  COMMERCE              = 'commerce';
        case  ENVIRONMENT           = 'environment';
        case  BUSINESS              = 'business';
        case  MARKETING             = 'marketing';
        case  WEBSITE_STARTUP       = 'website_startup';

        public function getLabel(): ?string
        {
            return match($this){
                 self::INSURANCE_SOCIAL      =>  __('fields.insurance_social'),
                 self::ENERGY                =>  __('fields.energy'),
                 self::TAX                   =>  __('fields.tax'),
                 self::LEGAL_REGULATIONS     =>  __('fields.legal_regulations'),
                 self::FINANNCE_BANKING      =>  __('fields.finance_banking'),
                 self::COMMERCE              =>  __('fields.commerce'),
                 self::ENVIRONMENT           =>  __('fields.environment'),
                 self::BUSINESS              =>  __('fields.business'),
                 self::MARKETING             =>  __('fields.marketing'),
                 self::WEBSITE_STARTUP       =>  __('fields.website_startup'),

            };
        }
         public function getColor(): string|array|null
            {
                 return match ($this) {
                 self::INSURANCE_SOCIAL      => '#2014ff',
                 self::ENERGY                => '#feff13',
                 self::TAX                   => '#fbff8a',
                 self::LEGAL_REGULATIONS     => '#320e0b',
                 self::FINANNCE_BANKING      => '#ff60d7',
                 self::COMMERCE              => '#35ffa8',
                 self::ENVIRONMENT           => '#29ff44',
                 self::BUSINESS              => '#f8ffb2',
                 self::MARKETING             => '#ff1b78',
                 self::WEBSITE_STARTUP       => '#a54fff',
                 };

            }
             public function getIcon(): ?string
            {

             return match ($this) {
                self::INSURANCE_SOCIAL      => 'heroicon-o-briefcase',          // بیمه و اجتماعی
                self::ENERGY                => 'heroicon-o-bolt',               // انرژی
                self::TAX                   => 'heroicon-o-currency-dollar',    // مالیات
                self::LEGAL_REGULATIONS     => 'heroicon-o-scale',              // قوانین و حقوقی
                self::FINANNCE_BANKING      => 'heroicon-o-banknotes',          // امور مالی و بانکی
                self::COMMERCE              => 'heroicon-o-shopping-cart',      // تجارت
                self::ENVIRONMENT           => 'heroicon-o-globe-alt',          // محیط‌زیست
                self::BUSINESS              => 'heroicon-o-briefcase',          // کسب‌وکار
                self::MARKETING             => 'heroicon-o-megaphone',          // بازاریابی
                self::WEBSITE_STARTUP       => 'heroicon-o-globe-alt',          // استارتاپ و وب‌سایت
                };
                    }
}

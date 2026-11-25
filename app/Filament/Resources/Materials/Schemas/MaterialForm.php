<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Schemas\Schema;
use App\Enums\MaterialUnitEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use App\Enums\MaterialsProviderTypeEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                ->schema([
                    TextInput::make('title')
                        ->label(__('fields.material_title'))
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->label(__('fields.material_description'))
                        ->required()
                        ->maxLength(1000)
                        ->rows(3)
                        ->columnSpanFull(),
                    Select::make('category_id')
                        ->label(__('fields.category'))
                        // ->relationship('category', 'name')
                        ->required()
                        ->preload()
                        ->searchable(),
                    Select::make('provider_type')
                        ->label(__('fields.provider_type'))
                        ->options(MaterialsProviderTypeEnum::class)
                        ->required(),
                    Select::make('unit')
                        ->label(__('fields.unit'))
                        ->options(MaterialUnitEnum::class)
                        ->required(),
                    TextInput::make('quantity')
                        ->label(__('fields.quantity'))
                        ->required()
                        ->numeric(),
                    TextInput::make('price')
                        ->label(__('fields.price'))
                        ->required()
                        ->numeric(),
                    Select::make('currency')
                        ->label(__('fields.currency'))
                        ->options([
                            'IRR' => 'ریال',
                            'USD' => 'دلار',
                            'EUR' => 'یورو',
                            'GBP' => 'پوند',
                            'TRY' => 'لیر',
                            'AED' => 'درهم',
                            'SAR' => 'ریال سعودی',
                        ])
                        ->required(),
                    TextInput::make('city')
                        ->label(__('fields.city'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('province')
                        ->label(__('fields.province'))
                        ->required()
                        ->maxLength(255),
                    DatePicker::make('production_date')
                        ->label(__('fields.production_date'))
                        ->date()
                        ->jalali()
                        ->required(),
                    TextInput::make('delivery_method')
                        ->label(__('fields.delivery_method'))
                        ->required()
                        ->maxLength(255),

                ])
                ->columns(3)
                ->columnSpanFull(),
            ]);
    }
}

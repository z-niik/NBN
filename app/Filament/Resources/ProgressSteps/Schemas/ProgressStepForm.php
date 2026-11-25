<?php

namespace App\Filament\Resources\ProgressSteps\Schemas;

use Filament\Schemas\Schema;
use App\Models\ProgressSteps;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class ProgressStepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('fields.title'))
                            ->required()
                            ->maxLength(255),

                        Select::make('order_index')
                            ->label(__('fields.order'))
                            ->options(function () {
                                $maxOrder = ProgressSteps::max('order_index') ?? 0;
                                return [
                                    $maxOrder + 1 => $maxOrder + 1,
                                ];
                            })
                            ->default(function () {
                                $maxOrder = ProgressSteps::max('order_index') ?? 0;
                                return $maxOrder + 1;
                            })
                            ->required(),

                          Textarea::make('description')
                            ->label(__('fields.description'))
                            ->rows(3)
                            ->maxLength(65535),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed(false)
                    ->label(__('fields.progress_step_information')),
            ]);
    }
}

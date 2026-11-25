<?php

namespace App\Filament\Resources\Consultations\Schemas;

use Filament\Schemas\Schema;
use App\Enums\ConsulatationsTypeEnum;
use Filament\Forms\Components\Select;
use App\Enums\ConsulatationsStatusEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use HusamTariq\FilamentTimePicker\Forms\Components\TimePickerField;

class ConsultationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make()
                    ->schema([
                        DatePicker::make('date')
                            ->label(__('fields.consultation_date'))
                            ->jalali(),
                        TimePickerField::make('start_time')
                            ->label(__('fields.start_time'))
                            ->okLabel(__('fields.ok'))
                            ->cancelLabel(__('fields.cancel')),
                        TimePickerField::make('end_time')
                            ->label(__('fields.end_time'))
                            ->okLabel(__('fields.ok'))
                            ->cancelLabel(__('fields.cancel')),
                        Select::make('type')
                            ->label(__('fields.consultation_type'))
                            ->options(ConsulatationsTypeEnum::class)
                            ->required(),
                        Select::make('consultant_id')
                            ->label(__('fields.select_consultant'))
                            ->relationship('consultant', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->display_name)
                            ->searchable()
                            ->required(),
                        Select::make('user_id')
                            ->label(__('fields.select_user'))
                            ->relationship('user', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->full_name)
                            ->searchable()
                            ->required(),
                        Select::make('consultation_status')
                            ->label(__('fields.consultation_status'))
                            ->options(ConsulatationsStatusEnum::class)
                            ->required(),
                        TextInput::make('price')
                            ->label(__('fields.price'))
                            ->numeric()
                            ->required(),
                        Select::make('currency')
                            ->label(__('fields.currency'))
                            ->options([
                                'USD' => 'USD',
                                'EUR' => 'EUR',
                                'IRR' => 'IRR',
                            ])
                            ->required(),
                        Textarea::make('summary')
                            ->label(__('fields.summary'))
                            ->rows(3)
                            ->columnSpan('full'),
                        FileUpload::make('file')
                            ->label(__('fields.attachments'))
                            ->multiple()
                            ->maxFiles(5)
                            ->directory('consultation-attachments')
                            ->disk('public'),
                    ])->columnSpan('full')
                    ->columns(2)
            ]);
    }
}

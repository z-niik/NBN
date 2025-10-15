<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Blade;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\DateTimePicker;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

             Wizard::make([
                    Step::make('personal_info')
                        ->columns(3)
                        ->description(__('fields.RegisterPersonalInfo'))
                        ->completedIcon(Heroicon::HandThumbUp)
                        ->icon(Heroicon::User)
                        ->label(__('fields.personal_info'))
                        ->schema([

                            TextInput::make('first_name')
                                ->label(__('fields.first_name'))
                                ->maxLength(100)
                                ->required(),
                            TextInput::make('last_name')
                                ->label(__('fields.last_name'))
                                ->maxLength(100)
                                ->required(),
                            TextInput::make('national_code')
                                ->label(__('fields.national_code'))
                                ->maxLength(100)
                                ->unique(ignoreRecord: true)
                                ->required(),
                           DatePicker::make('birth_date')
                                ->jalali(weekdaysShort: true)
                                ->label(__('fields.birth_date'))
                                ->required(),
                            TextInput::make('address')
                                ->label(__('fields.address'))
                                ->maxLength(100)
                                ->required(),
                            Fieldset::make(__('fields.uploadSection'))
                                ->schema([
                                FileUpload::make('avatar')
                                    ->label(__('fields.avatar'))
                                    ->required(),
                                FileUpload::make('id_card_image')
                                    ->label(__('fields.id_card_image'))
                                    ->required(),

                                ])  ->columnSpanFull(),
                                ]),
                    Step::make('contact_info')
                        ->completedIcon(Heroicon::HandThumbUp)
                        ->columns(3)
                        ->icon(Heroicon::Phone)
                        ->label(__('fields.contact_info'))
                        ->schema([
                            TextInput::make('phone')
                                ->label(__('fields.phone'))
                                ->maxLength(100)
                                ->unique(ignoreRecord: true)
                                ->required(),
                            TextInput::make('landline')
                                ->label(__('fields.landline'))
                                ->maxLength(100)
                                ->required(),
                            TextInput::make('email')
                                ->label(__('fields.email'))
                                ->email(),

                        ]),
                    Step::make('security_info')
                        ->completedIcon(Heroicon::HandThumbUp)
                        ->columns(3)
                        ->icon(Heroicon::LockClosed)
                        ->label(__('fields.security_info'))
                        ->schema([
                            TextInput::make('username')
                                ->label(__('fields.username'))
                                ->maxLength(100)
                                ->required(),
                            TextInput::make('password')
                                ->label(__('fields.password'))
                                ->password()
                                ->maxLength(100)
                                ->required(),
                            TextInput::make('password_confirmation')
                                ->label(__('fields.password_confirmation'))
                                ->password()
                                ->maxLength(100)
                                ->required(),
                        ]),

                    Step::make('additional_info')
                        ->completedIcon(Heroicon::HandThumbUp)
                        ->columns(3)
                        ->icon(Heroicon::User)
                        ->label(__('fields.additional_info'))
                        ->schema([
                            TextInput::make('job')
                                ->label(__('fields.job'))
                                ->maxLength(100)
                                ->required(),
                            TextInput::make('education')
                                ->label(__('fields.education'))
                                ->maxLength(100)
                                ->required(),
                        ]),

                ])->columns(3)
                ->skippable()
                ->submitAction(new HtmlString(Blade::render(<<<BLADE
                <x-filament::button
                    type="submit"
                    size="sm">
                    ثبت اطلاعات
                </x-filament::button>
            BLADE)))
            ])->columns(1);

    }


}

<?php

namespace App\Filament\Resources\InvestmentApplications\Schemas;

use Filament\Schemas\Schema;
use App\Enums\InvestorTypeEnum;
use App\Enums\ApplicantTypeEnum;
use Illuminate\Support\HtmlString;
use App\Enums\InvestmentPeriodEnum;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Blade;
use Filament\Forms\Components\Checkbox;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use App\Enums\GeographicalPreferenceEnum;
use Filament\Schemas\Components\Wizard\Step;

class InvestmentApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
          ->components([

             Wizard::make([
                    Step::make('InvestorInfo')
                        ->columns(3)
                        // ->description(__('fields.InvestorInfo'))
                        ->completedIcon(Heroicon::HandThumbUp)
                        ->icon(Heroicon::User)
                        ->label(__('fields.personal_info'))
                        ->schema([
                            TextInput::make('investor_name')
                                ->label(__('fields.investor_name'))
                                ->maxLength(100)
                                ->required(),
                            Select::make('investor_type')
                                ->label(__('fields.investor_type'))
                                ->options(ApplicantTypeEnum::class)
                                ->required(),
                            TextInput::make('national_id')
                                ->label(__('fields.national_id'))
                                ->maxLength(100)
                                ->unique(ignoreRecord: true)
                                ->required(),

                            TextInput::make('phone')
                                ->label(__('fields.phone'))
                                ->maxLength(11)
                                ->required(),
                           TextInput::make('email')
                                ->label(__('fields.email'))
                                ->email()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->required(),
                         TextInput::make('province')
                                    ->label(__('fields.province'))
                                    ->maxLength(100)
                                    ->required(),
                        TextInput::make('city')
                                    ->label(__('fields.city'))
                                    ->maxLength(100)
                                    ->required(),
                    ])  ->columnSpanFull(),

                Step::make('Legal_and_credit_information')
                    ->columns(3)
                    // ->description(__('fields.Legal_and_credit_information'))
                    ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::CurrencyDollar)
                    ->label(__('fields.Legal_and_credit_information'))
                    ->schema([
                        TextInput::make('investment_experience_years')
                            ->label(__('fields.investment_experience_years'))
                            ->numeric(),
                        TextInput::make('previous_investment_fields')
                            ->label(__('fields.previous_investment_fields'))
                            ->maxLength(255)
                            ->required(),
                        Checkbox::make('identity_verification')
                            ->label(__('fields.identity_verification')),

                                ]),
            Step::make('Proposed_investment_specifications')
                    ->columns(3)
                    // ->description(__('fields.Proposed_investment_specifications'))
                    ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::CurrencyDollar)
                    ->label(__('fields.Proposed_investment_specifications'))
                    ->schema([
                         Select::make('investment_type')
                            ->label(__('fields.investment_type'))
                            ->options([
                                'cash' => __('fields.cash'),
                                'partnership' => __('fields.partnership'),
                                'vc' => __('fields.vc'),
                                'acceleration' => __('fields.acceleration'),
                            ])
                            ->searchPrompt(__('fields.investment_type_description'))
                            ->multiple()
                            ->required(),
                        TextInput::make('min_investment_amount')
                            ->label(__('fields.min_investment_amount'))
                            ->numeric()
                            ->required(),
                        TextInput::make('max_investment_amount')
                            ->label(__('fields.max_investment_amount'))
                            ->numeric()
                            ->required(),
                        Select::make('investment_period')
                            ->label(__('fields.investment_period'))
                            ->options(InvestmentPeriodEnum::class)
                            ->required(),

                    ])->columnSpanFull(),

            Step::make('Additional_information_and_confirmation')
                    ->columns(3)
                    // ->description(__('fields.Additional_information_and_confirmation'))
                    ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::DocumentText)
                    ->label(__('fields.Additional_information_and_confirmation'))
                    ->schema([
                        Select::make('interest_fields')
                            ->label(__('fields.interest_fields'))
                            ->options([
                                'industry' => __('fields.industry'),
                                'startup' => __('fields.startup'),
                                'ai' => __('fields.ai'),
                                'agriculture' => __('fields.agriculture'),
                                'services' => __('fields.service'),
                                'tourism' => __('fields.tourism'),
                                'health' => __('fields.health'),
                                'energy' => __('fields.energy'),
                                'other' => __('fields.other')
                            ])
                            ->multiple()
                            ->required(),
                        Select::make('preferred_business_stages')
                            ->label(__('fields.preferred_business_stages'))
                            ->options([
                                'idea' => __('fields.idea'),
                                'mvp' => __('fields.mvp'),
                                'growth' => __('fields.growth'),
                                'mature' => __('fields.mature'),
                            ])
                           ->required(),

                        Select::make('geographical_preference')
                            ->label(__('fields.geographical_preference'))
                            ->options(GeographicalPreferenceEnum::class)
                              ->required(),

                        TextInput::make('preferred_provinces')
                            ->label(__('fields.preferred_provinces'))
                            ->visible(fn() => 'geographical_preference' === GeographicalPreferenceEnum::SPECIFIC)
                            ->maxLength(255),
                        TextInput::make('expected_min_return')
                            ->label(__('fields.expected_min_return'))

                            ->maxLength(500),
                        TextInput::make('additional_notes')
                            ->label(__('fields.additional_notes'))
                            ->maxLength(1000),

                        ])->columns(3),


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

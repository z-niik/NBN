<?php

namespace App\Filament\Resources\InvestmentRequests\Schemas;

use App\Enums\TeamTypeEnum;
use Filament\Schemas\Schema;
use App\Enums\CompanyTypeEnum;
use App\Enums\TargetMarketEnum;
use App\Enums\ApplicantTypeEnum;
use App\Enums\BusinessStageEnum;
use Illuminate\Support\HtmlString;
use App\Enums\InvestmentMethodEnum;
use Filament\Support\Icons\Heroicon;
use App\Enums\RegistrationStatusEnum;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Blade;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard\Step;

class InvestmentRequestsForm
{
    public static function configure(Schema $schema): Schema
    {
         return $schema
         ->components([
             Wizard::make([
                    Step::make('Basic_business_information')
                        ->columns(3)
                        // ->description(__('fields.InvestorInfo'))
                        ->completedIcon(Heroicon::HandThumbUp)
                        ->icon(Heroicon::User)
                        ->label(__('fields.Basic_business_information'))
                        ->schema([
                            TextInput::make('business_name')
                                ->label(__('fields.business_name'))
                                ->maxLength(100)
                                ->required(),
                            Select::make('applicant_type')
                                ->label(__('fields.applicant_type'))
                                ->options(ApplicantTypeEnum::class)
                                ->required(),
                            TextInput::make('national_id')
                                ->label(__('fields.national_id'))
                                ->maxLength(100)
                                ->unique(ignoreRecord: true)
                                ->required(),
                            TextInput::make('manager_name')
                                ->label(__('fields.manager_name'))
                                ->maxLength(100)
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
                         TextInput::make('website')
                                ->label(__('fields.website'))
                                ->maxLength(255),
                    ])  ->columnSpanFull(),

                Step::make('Legal_and_credit_information')
                    ->columns(3)
                    // ->description(__('fields.Legal_and_credit_information'))
                    ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::CurrencyDollar)
                    ->label(__('fields.Legal_and_credit_information'))
                    ->schema([
                        Select::make('registration_status')
                            ->label(__('fields.registration_status'))
                            ->options(RegistrationStatusEnum::class)
                            ->required(),
                        Select::make('company_type')
                            ->label(__('fields.company_type'))
                            ->options(CompanyTypeEnum::class)
                            ->required(),
                        TextInput::make('foundation_year')
                            ->label(__('fields.foundation_year'))
                            ->maxLength(255)
                            ->required(),
                        TextInput::make('activity_field')
                            ->label(__('fields.activity_field'))
                            ->maxLength(255)
                            ->required(),
                        Textarea::make('idea_description')
                            ->label(__('fields.idea_description'))

                            ->required(),
                        Textarea::make('problem_statement')
                            ->label(__('fields.problem_statement'))

                            ->required(),
                        Textarea::make('competitive_advantage')
                            ->label(__('fields.competitive_advantage'))

                            ->required(),
                    ])->columnSpanFull(),
                    Step::make('Business_Introduction')
                    ->columns(3)
                    // ->description(__('fields.Currentـstageـofـbusiness'))
                    ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::ChartBar)
                    ->label(__(key: 'fields.Business_Introduction'))
                    ->schema([
                        Select::make('current_business_stage')
                            ->label(__('fields.current_business_stage'))
                            ->options(BusinessStageEnum::class)
                            ->required(),
                        TextInput::make('monthly_revenue')
                            ->label(__('fields.monthly_revenue'))
                            ->numeric()
                            ->required(),
                        TextInput::make('team_size')
                            ->label(__('fields.team_size'))
                            ->numeric()
                            ->required(),
                        Textarea::make('team_background')
                            ->label(__('fields.team_background'))
                            ->required(),
                        Select::make('team_type')
                            ->label(__('fields.team_type'))
                            ->options(TeamTypeEnum::class)
                            ->required(),
                    ])->columnSpanFull(),
                    Step::make('Investment_request_details')
                    ->columns(3)
                    // ->description(__('fields.Investmentـrequestـdetails'))
                    ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::Briefcase)
                    ->label(__('fields.Investment_request_details'))
                    ->schema([
                        TextInput::make('required_capital')
                            ->label(__('fields.required_capital'))
                            ->numeric()
                            ->required(),
                        TextInput::make('investment_goal')
                            ->label(__('fields.investment_goal'))
                            ->numeric()
                            ->required(),
                        Select::make('investment_usage')
                            ->label(__('fields.investment_usage'))
                            ->options([
                                'product_development' => __('fields.product_development'),
                                'marketing_and_sales' => __('fields.marketing_and_sales'),
                                'operations_and_team_expansion' => __('fields.operations_and_team_expansion'),
                                'other' => __('fields.other'),
                            ])
                            ->required(),
                        TextInput::make('offered_equity')
                            ->label(__('fields.offered_equity'))
                            ->required(),
                        Textarea::make('expected_impact')
                            ->label(__('fields.expected_impact'))
                            ->required(),
                            Select::make('investment_method')
                            ->label(__('fields.investment_method'))
                            ->options(InvestmentMethodEnum::class)
                            ->required(),
                    ])->columnSpanFull(),
            Step::make('Financial_plan_and_profitability')
                        ->label(__('fields.Financial_plan_and_profitability'))
                         ->completedIcon(Heroicon::HandThumbUp)
                    ->icon(Heroicon::Briefcase)
                        ->schema([
                        TextInput::make('profitability_time')
                            ->label(__('fields.profitability_time'))
                            ->required(),
                        Select::make('target_market')
                            ->label(__('fields.target_market'))
                            ->options(TargetMarketEnum::class)
                            ->required(),
                        TextInput::make('market_size')
                            ->label(__('fields.market_size'))
                            ->required(),
                        Textarea::make('scalability_plan')
                            ->label(__('fields.scalability_plan'))
                            ->required(),
                        Textarea::make('risks')
                            ->label(__('fields.risks'))
                            ->required(),
                        Select::make('non_financial_needs')
                            ->label(__('fields.non_financial_needs'))
                            ->options([
                                'mentor' => __('fields.mentor'),
                                'sales_network' => __('fields.sales_network'),
                                'technical' => __('fields.technical'),
                                'accounting' => __('fields.accounting'),
                                'legal' => __('fields.legal'),
                                'other' => __('fields.other'),

                            ])
                            ->multiple()
                            ->required(),
                      ])->columnSpanFull(),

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

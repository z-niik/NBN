<?php

namespace App\Models;

use App\Enums\TargetMarketEnum;
use App\Enums\TeamTypeEnum;
use App\Enums\CompanyTypeEnum;
use App\Enums\ApplicantTypeEnum;
use App\Enums\BusinessStageEnum;
use App\Enums\InvestmentMethodEnum;
use App\Enums\ProfitabilityTimeEnum;
use App\Enums\RegistrationStatusEnum;
use Illuminate\Database\Eloquent\Model;

class InvestmentRequests extends Model
{
    protected $table = 'investment_requests';

    protected $fillable = [
        'id',
        'business_name',
        'applicant_type', // ['individual', 'legal']
        'national_id',
        'manager_name',
        'phone',
        'email',
        'province',
        'city',
        'website',
        'registration_status',//['registered', 'not_registered','in_progress']
        'company_type',// ['llc', 'joint_stock', 'cooperative', 'other']
        'foundation_year',
        'activity_field',
        'idea_description',
        'problem_statement',
        'competitive_advantage',
        'business_stage',// ['idea', 'mvp', 'selling', 'scaling']
        'monthly_revenue',
        'team_size',
        'team_background',
        'team_type',//['full_time', 'part_time']
        'required_capital',
        'investment_goal',
        'investment_usage', // ['product', 'marketing', 'infrastructure', 'working_capital']
        'investment_method',//['equity','partnership','hybrid']
        'offered_equity',
        'profitability_time',//[less_1_year,1_3_years,more_3_years]
        'revenue_model',
        'expected_roi',
        'target_market',//['b2b','b2c','b2g']
        'market_size',
        'scalability_plan',
        'risks',
        'non_financial_needs',// ['mentor', 'sales_network', 'technical', 'licenses']
        'confirm_information',
        'accept_rules',
        'allow_verification',
    ];

    protected $casts = [
        'registration_status' => RegistrationStatusEnum::class,
        'applicant_type' => ApplicantTypeEnum::class,
        'company_type' => CompanyTypeEnum::class,
        'business_stage' => BusinessStageEnum::class,
        'team_type' => TeamTypeEnum::class,
        'investment_method' => InvestmentMethodEnum::class,
        'profitability_time' => ProfitabilityTimeEnum::class,
        'target_market' => TargetMarketEnum::class,
        'investment_usage' => 'array',
        'non_financial_needs' => 'array',
        'confirm_information' => 'boolean',
        'accept_rules' => 'boolean',
        'allow_verification' => 'boolean',
    ];
}

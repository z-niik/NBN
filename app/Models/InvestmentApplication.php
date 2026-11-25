<?php

namespace App\Models;

use App\Enums\GeographicalPreferenceEnum;
use App\Enums\InvestmentPeriodEnum;
use App\Enums\RequestStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Request;

class InvestmentApplication extends Model
{
    protected $table = 'investment_applications';
    protected $fillable = [
            'investor_name',
            'investor_type',
            'national_id',
            'phone',
            'email',
            'province',
            'city',
            'investment_experience_years',
            'previous_investment_fields',
            'identity_verification',
            'accept_rules',
            'investment_types', // ['cash', 'partnership', 'vc', 'acceleration']
            'min_investment_amount',
            'max_investment_amount',
            'investment_period', // ['short_term', 'mid_term', 'long_term']
            'interest_fields', // ['industry', 'startup', 'ai', 'agriculture', ...]
            'preferred_business_stages', // ['idea', 'mvp', 'growth', 'mature']
            'geographical_preference', //['no_limit','specific']
            'preferred_provinces',
            'expected_min_return',
            'additional_notes',
            'confirm_information',
            'allow_matching',
            'status',// ['pending', 'approved', 'rejected']

              ];

protected $casts = [
    'investment_types' => 'array',
    'interest_fields' => 'array',
    'preferred_business_stages' => 'array',
    'identity_verification' => 'boolean',
    'investment_period' => InvestmentPeriodEnum::class,
    'geographical_preference' => GeographicalPreferenceEnum::class,
    'status' => RequestStatusEnum::class,
    'accept_rules' => 'boolean',
    'confirm_information' => 'boolean',
    'allow_matching' => 'boolean',
];
}

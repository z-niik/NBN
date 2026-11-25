<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Support\HtmlString;
use App\Enums\ConsulatantExpertiseEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultantProfiles extends Model
{
    protected $table = 'consultant_profiles';

    protected $fillable = [
        'user_id',
        'expertise',
        'resume',
        'hours_available',
        'total_clients',
        'photo',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'expertise' => 'array',
    ];

        public function getExpertiseBadges(): HtmlString
        {
            $badges = collect($this->expertise)->map(function ($expertise) {
                $enum = ConsulatantExpertiseEnum::tryFrom($expertise);
                if ($enum) {
                    $color = $enum->getColor();
                    $label = $enum->getLabel();
                    return "<span style=\"background-color: {$color}; color: #fff; padding: 0.25em 0.5em; border-radius: 0.25em; margin-right: 0.25em; display: inline-block;\">{$label}</span>";
                }
                return null;
            })->filter()->implode(' ');

            return new HtmlString($badges);
        }
   protected function displayName(): Attribute
{
    return Attribute::make(
        get: function () {
            $name = "{$this->user->first_name} {$this->user->last_name}";

            // تخصص‌ها از JSON گرفته می‌شن
            $expertises = collect($this->expertise ?? [])
                ->map(function ($expertise) {
                    $enum = ConsulatantExpertiseEnum::tryFrom($expertise);
                    return $enum?->getLabel() ?? $expertise;
                })
                ->implode(', ');

            return $expertises
                ? "{$name} - {$expertises}"
                : $name;
        }
    );
}

    public function user(): BelongsTo
        {
            return $this->belongsTo(User::class , 'user_id');
        }

    public function Ideas():HasMany
        {
            return $this->HasMany(Ideas::class , 'consultant_id');
        }
}

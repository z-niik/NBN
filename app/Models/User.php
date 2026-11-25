<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserTypeEnum;
use App\Enums\UserStatusEnum;
use Laravel\Jetstream\HasTeams;
use App\Models\BusinessCanvases;
use Laravel\Sanctum\HasApiTokens;
use App\Models\User_progress;
use App\Models\ConsultantProfiles;
use Laravel\Jetstream\HasProfilePhoto;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'national_code',
        'phone',
        'email',
        'landline',
        'birth_date',
        'address',
        'job',
        'education',
        'avatar',
        'id_card_image',
        'username',
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'user_type',
        'status',
        'remember_token',
        'phone_verified_at',
        'email_verified_at',
        'deleted_at',
        'current_team_id',
        'profile_photo_path',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'user_type'  => UserTypeEnum::class,
            'status'  => UserStatusEnum::class,
        ];
    }

     protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->first_name} {$this->last_name}")
        );
    }
    public function ConsultantProfiles() :HasOne
    {
        return $this->Hasone(ConsultantProfiles::class , 'user_id');
    }

    public function businessCanvases() :HasMany
    {
        return $this->HasMany(BusinessCanvases::class , 'user_id');
    }
    public function Progress() :HasMany
    {
        return $this->HasMany(User_progress::class , 'user_id');
    }

}

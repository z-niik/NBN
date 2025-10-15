<?php

namespace App\Models;

use App\Models\User;
use App\Enums\IdeasStatusEnum;
use App\Models\ConsultantProfiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ideas extends Model
{
    use SoftDeletes;

    protected $table = 'ideas';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'score',
        'consultant_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'status'  =>  IdeasStatusEnum::class,
        'descrition' => 'array',
    ];

    public function User() :BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function Consultant() :BelongsTo
    {
        return $this->BelongsTo(ConsultantProfiles::class ,'consultant_id');
    }
}

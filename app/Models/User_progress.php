<?php

namespace App\Models;

use App\Enums\UserProgressStatusEnum;
use App\Models\ProgressSteps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User_progress extends Model
{
    use SoftDeletes;
    protected $table = 'user_progresses';

    protected $fillable = [
        'user_id',
        'progress_step_id',
        'status',
        'started_at',
        'completed_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'status' => UserProgressStatusEnum::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
     protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->first_name} {$this->last_name}")
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function Step()
    {
        return $this->belongsTo(ProgressSteps::class,'id');
    }
}

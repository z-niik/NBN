<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'step_id',
        'status',
        'started_at',
        'completed_at',
        'created_at',
        'updated_at',
    ];
}

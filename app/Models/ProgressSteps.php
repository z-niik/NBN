<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User_progress;

class ProgressSteps extends Model
{
    use SoftDeletes;
    protected $table = 'progress_steps';

    protected $fillable = [
        'title',
        'description',
        'order_index',
        'is_active',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function userProgress()
    {
        return $this->HasMany(User_progress::class, 'progress_step_id');
    }
}

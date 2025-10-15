<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressSteps extends Model
{
    protected $table = 'progress_steps';

    protected $fillable = [
        'title',
        'description',
        'created_at',
        'updated_at',
    ];
}

<?php

namespace App\Models;

use App\Enums\ConsulatationsTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consultations extends Model
{
    use SoftDeletes;
    protected $table = 'consultations';

    protected $fillable = [
        'consultant_id',
        'user_id',
        'date',
        'start_time',
        'end_time',
        'type',
        'price',
        'currency',
        'payment_status',
        'consultation_status',
        'summary',
        'file',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'type'  =>  ConsulatationsTypeEnum::class,
        'date' => 'date',
        'start_time' => 'time',
        'end_time' => 'time',
        'price' => 'decimal:2',
    ];
}

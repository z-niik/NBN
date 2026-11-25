<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materials extends Model
{
    use SoftDeletes;
    protected $table = 'materials';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category_id',
        'city',
        'province',
        'latitude',
        'longitude',
        'quantity',
        'unit',
        'provider_type',
        'price',
        'currency',
        'production_date',
        'delivery_method',
        'images',
        'video',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}

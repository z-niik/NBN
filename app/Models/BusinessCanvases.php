<?php

namespace App\Models;

use App\Enums\bussinessCanvasesStatusEnum;
use App\Models\User;
use App\Models\CanvasSections;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class BusinessCanvases
 *
 */
class BusinessCanvases extends Model
{
    use SoftDeletes;

    protected $table = 'business_canvases';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'status' => bussinessCanvasesStatusEnum::class,
    ];

      protected function displayName(): Attribute
        {
            return Attribute::make(
                get: fn () => "{$this->user->first_name} {$this->user->last_name} - {$this->expertise}"
            );
        }
    public function sections()
        {
            return $this->hasMany(CanvasSections::class ,'canvas_id');
        }

    public function user(): BelongsTo
        {
            return $this->belongsTo(User::class , 'user_id');
        }

}

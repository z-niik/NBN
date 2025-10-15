<?php

namespace App\Models;

use App\Enums\CanvasSectionsTypeEnum;
use Illuminate\Database\Eloquent\Model;
use App\Models\BusinessCanvases;

class CanvasSections extends Model
{
    protected $table = 'canvas_sections';

    protected $fillable = [
        'canvas_id',
        'section_type',
        'content',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'section_type' => CanvasSectionsTypeEnum::class,
    ];

    public function canvas()
{
    return $this->belongsTo(BusinessCanvases::class);
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyTemplateElement extends Model
{
    protected $fillable = [
        'template_id',
        'element_type',
        'content',
        'image_path',
        'image_caption',
        'order_number',
        'is_required',
    ];

    protected $casts = [
        'order_number' => 'integer',
        'is_required' => 'boolean',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(SurveyTemplate::class, 'template_id');
    }
}

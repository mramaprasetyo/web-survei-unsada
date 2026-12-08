<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyTemplate extends Model
{
    protected $fillable = [
        'admin_id',
        'source_survey_id',
        'name',
        'description',
        'template_type',
        'is_public',
        'start_date',
        'end_date',
        'no_deadline',
        'allow_image_feedback',
        'feedback_prompt',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'no_deadline' => 'boolean',
        'allow_image_feedback' => 'boolean',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(SurveyTemplateQuestion::class, 'template_id')
            ->orderBy('order_number');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(SurveyTemplateTarget::class, 'template_id');
    }

    public function elements(): HasMany
    {
        return $this->hasMany(SurveyTemplateElement::class, 'template_id')
            ->orderBy('order_number');
    }
}

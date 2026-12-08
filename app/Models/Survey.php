<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Response;
use App\Models\User;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'admin_id',
        'unit_id',
        'title',
        'description',
        'status',
        'start_date',
        'end_date',
        'no_deadline',
        'allow_image_feedback',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'no_deadline' => 'boolean',
    ];

    /**
     * Relasi survei dengan admin pembuatnya.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Relasi survei dengan unit pemiliknya.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function targets()
    {
        return $this->hasMany(SurveyTarget::class);
    }

    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class)
            ->orderBy('order_number');
    }

    public function elements(): HasMany
    {
        return $this->hasMany(SurveyElement::class)
            ->orderBy('order_number');
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}

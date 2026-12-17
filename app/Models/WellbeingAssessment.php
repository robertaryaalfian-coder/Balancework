<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WellbeingAssessment extends Model
{
    protected $table = 'wellbeing_assessments';
    protected $primaryKey = 'assessment_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'assessment_date',
        'stress_level',
        'fatigue_level',
        'mood_level',
        'energy_level',
        'sleep_quality',
        'perceived_workload',
        'assessment_notes',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'stress_level' => 'integer',
        'fatigue_level' => 'integer',
        'mood_level' => 'integer',
        'energy_level' => 'integer',
        'sleep_quality' => 'integer',
        'perceived_workload' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
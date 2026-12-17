<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $table = 'activities';
    protected $primaryKey = 'activity_id';

    protected $fillable = [
        'user_id',
        'category_id',
        'goal_id',
        'activity_title',
        'activity_description',
        'activity_date',
        'start_time',
        'end_time',
        'estimated_duration_minutes',
        'actual_duration_minutes',
        'priority',
        'energy_required',
        'activity_status',
        'source_type',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'estimated_duration_minutes' => 'integer',
        'actual_duration_minutes' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ActivityCategory::class, 'category_id', 'category_id');
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class, 'goal_id', 'goal_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'activity_id', 'activity_id');
    }
}
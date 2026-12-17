<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'log_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'activity_id',
        'log_date',
        'started_at',
        'ended_at',
        'duration_minutes',
        'focus_rating',
        'interruption_count',
        'notes',
    ];

    protected $casts = [
        'log_date' => 'date',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_minutes' => 'integer',
        'focus_rating' => 'integer',
        'interruption_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'activity_id', 'activity_id');
    }
}
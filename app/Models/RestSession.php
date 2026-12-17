<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestSession extends Model
{
    protected $table = 'rest_sessions';
    protected $primaryKey = 'rest_session_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'rest_type',
        'session_date',
        'started_at',
        'ended_at',
        'duration_minutes',
        'quality_rating',
        'notes',
    ];

    protected $casts = [
        'session_date' => 'date',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_minutes' => 'integer',
        'quality_rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
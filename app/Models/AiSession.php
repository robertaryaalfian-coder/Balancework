<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiSession extends Model
{
    protected $table = 'ai_sessions';
    protected $primaryKey = 'ai_session_id';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'session_title',
        'context_type',
        'started_at',
        'ended_at',
        'session_status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(AiMessage::class, 'ai_session_id', 'ai_session_id')
            ->orderBy('created_at')
            ->orderBy('message_id');
    }
}
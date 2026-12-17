<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiMessage extends Model
{
    protected $table = 'ai_messages';
    protected $primaryKey = 'message_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'ai_session_id',
        'sender_role',
        'message_content',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(AiSession::class, 'ai_session_id', 'ai_session_id');
    }
}
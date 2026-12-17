<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
    protected $table = 'recommendations';
    protected $primaryKey = 'recommendation_id';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'recommendation_type',
        'recommendation_title',
        'recommendation_text',
        'rationale',
        'priority',
        'generated_by',
        'related_assessment_id',
        'recommendation_status',
        'generated_at',
        'acted_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'acted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
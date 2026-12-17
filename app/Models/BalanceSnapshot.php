<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalanceSnapshot extends Model
{
    protected $table = 'balance_snapshots';
    protected $primaryKey = 'snapshot_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'snapshot_date',
        'period_type',
        'productivity_score',
        'wellbeing_score',
        'life_balance_score',
        'workload_minutes',
        'rest_minutes',
        'personal_minutes',
        'completed_tasks',
        'pending_tasks',
        'risk_level',
        'calculation_notes',
    ];

    protected $casts = [
        'snapshot_date' => 'date',
        'productivity_score' => 'float',
        'wellbeing_score' => 'float',
        'life_balance_score' => 'float',
        'workload_minutes' => 'integer',
        'rest_minutes' => 'integer',
        'personal_minutes' => 'integer',
        'completed_tasks' => 'integer',
        'pending_tasks' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
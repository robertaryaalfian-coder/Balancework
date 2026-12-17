<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Goal extends Model
{
    protected $table = 'goals';
    protected $primaryKey = 'goal_id';

    protected $fillable = [
        'user_id',
        'goal_title',
        'goal_description',
        'goal_domain',
        'target_value',
        'current_value',
        'unit',
        'start_date',
        'target_date',
        'goal_status',
    ];

    protected $casts = [
        'target_value' => 'float',
        'current_value' => 'float',
        'start_date' => 'date',
        'target_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'goal_id', 'goal_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'goal_id', 'goal_id');
    }

    public function getProgressPercentAttribute(): int
    {
        if (!$this->target_value || $this->target_value <= 0) {
            return $this->goal_status === 'COMPLETED' ? 100 : 0;
        }
        return (int) min(100, round(($this->current_value / $this->target_value) * 100));
    }
}
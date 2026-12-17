<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCategoryPreference extends Model
{
    protected $table = 'user_category_preferences';
    protected $primaryKey = 'preference_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'category_id',
        'custom_label',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ActivityCategory::class, 'category_id', 'category_id');
    }
}
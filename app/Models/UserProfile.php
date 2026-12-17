<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $table = 'user_profiles';
    protected $primaryKey = 'profile_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'institution_or_company',
        'occupation_or_program',
        'education_level',
        'faculty_or_department',
        'study_or_work_year',
        'preferred_work_start',
        'preferred_work_end',
        'daily_productive_target_minutes',
        'daily_rest_target_minutes',
        'profile_notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
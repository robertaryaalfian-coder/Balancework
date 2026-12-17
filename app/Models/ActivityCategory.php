<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityCategory extends Model
{
    protected $table = 'activity_categories';
    protected $primaryKey = 'category_id';
    public const UPDATED_AT = null;

    protected $fillable = [
        'category_code',
        'category_name',
        'applicable_to',
        'activity_domain',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
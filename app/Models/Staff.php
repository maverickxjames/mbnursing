<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    // Explicitly define table name since plural of staff is staff
    protected $table = 'staff';

    protected $fillable = [
        'name',
        'designation',
        'qualification',
        'department',
        'experience_years',
        'photo_url',
        'type',
        'extra_info',
        'order',
        'is_active',
    ];

    /**
     * Scope for active items.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

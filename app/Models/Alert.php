<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'text',
        'link',
        'type',
        'is_active',
    ];

    /**
     * Scope for active items only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

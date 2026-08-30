<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title',
        'url',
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

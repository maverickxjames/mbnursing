<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseCareerPath extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get points as array of trimmed lines.
     */
    public function getPointsArrayAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", $this->points))));
    }
}

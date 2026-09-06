<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurriculumYear extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'year_number' => 'integer',
        'order' => 'integer',
    ];

    /**
     * Get subjects as array of trimmed lines.
     */
    public function getSubjectsArrayAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", $this->subjects))));
    }
}

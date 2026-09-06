<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacementAlumni extends Model
{
    use HasFactory;

    protected $table = 'placement_alumni';

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

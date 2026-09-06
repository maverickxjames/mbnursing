<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'header_title' => 'Campus Infrastructure',
            'header_subtitle' => 'Explore our fully equipped, modern medical labs, smart classrooms, and extensive library supporting hands-on nursing training.',
            'labs_tagline' => 'Practical Training Centers',
            'labs_title' => 'Advanced Nursing Laboratories',
            'labs_description' => 'Our practical labs are designed to match actual hospital setups, allowing students to hone clinical skills before posting at affiliated hospitals.',
            'library_tagline' => 'Knowledge Center',
            'library_title' => 'Central College Library',
            'library_description' => 'Our library serves as the intellectual hub of the campus. Spanning 2,500 sq.ft., it houses an extensive collection of medical, pediatric, midwifery, and community nursing textbooks, along with reference volumes.',
            'library_image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=600&q=80',
            'library_stat1_value' => '5,200+',
            'library_stat1_label' => 'Books & Titles',
            'library_stat2_value' => '28',
            'library_stat2_label' => 'National Journals',
            'library_stat3_value' => 'Delnet',
            'library_stat3_label' => 'E-Resource Portal',
            'amenities_title' => 'Other Campus Facilities',
        ]);
    }
}

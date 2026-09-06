<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'title' => 'Bachelor of Science in Nursing (B.Sc. Nursing)',
            'badge_text' => 'Approved 4-Year Degree Programme',
            'subheading' => 'Our premier 4-year undergraduate degree program recognized by the Indian Nursing Council (INC), Rajasthan Nursing Council (RNC), and affiliated to Rajasthan University of Health Sciences (RUHS), Jaipur.',
            'duration' => '4 Years',
            'intake_seats' => '60 Seats',
            'affiliation' => 'RUHS, Jaipur',
            'approvals' => 'INC & RNC',
            
            'overview_title' => 'Preparing Tomorrow\'s Compassionate Nursing Leaders',
            'overview_p1' => 'The Bachelor of Science in Nursing (B.Sc. Nursing) is a comprehensive four-year professional degree program designed to equip students with the advanced medical knowledge, clinical skills, critical thinking, and humanitarian values essential for modern patient-centered healthcare.',
            'overview_p2' => 'At MB College of Paramedical & Nursing Education, Kota, our B.Sc. Nursing scholars undergo intensive classroom instruction, state-of-the-art laboratory simulations, and extensive clinical rotations at Kota\'s premier multi-specialty government and private medical centers.',

            'inc_eligibility_p1' => 'Passed 10+2 / equivalent examination from a recognized board.',
            'inc_eligibility_p2' => 'Must have studied Physics, Chemistry, Biology (PCB) and English.',
            'inc_eligibility_p3' => 'Minimum 45% aggregate marks in the qualifying examination (40% for SC/ST/OBC).',
            'inc_eligibility_p4' => 'Minimum age: 17 years on or before 31 December of the year of admission.',
            'inc_eligibility_p5' => 'Candidate should be medically fit.',
            'inc_regulatory_note' => 'Individual universities or state admission authorities may prescribe additional requirements, so their current admission notification should also be checked. The INC currently lists B.Sc. Nursing as a 4-year programme.',
            
            'brochure_url' => '/downloads/syllabus.pdf',
        ]);
    }
}

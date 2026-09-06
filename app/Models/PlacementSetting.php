<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacementSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'header_title' => 'Placements & Alumni',
            'header_subtitle' => 'Connecting our highly trained graduates with top-tier healthcare employers in India and across the globe.',
            'stat1_value' => '95% +',
            'stat1_label' => 'Average Placement Rate',
            'stat2_value' => '₹ 4.2 LPA',
            'stat2_label' => 'Average Starting Salary',
            'stat3_value' => '₹ 7.8 LPA',
            'stat3_label' => 'Highest Salary Offered',
            'cell_tagline' => 'Training & Placement Cell',
            'cell_title' => 'Preparing You for Global Opportunities',
            'cell_p1' => 'The Placement Cell at MB College of Nursing works throughout the year to establish corporate ties with hospitals. In addition to clinical education, we conduct grooming sessions, resume-building workshops, and mock interview drives to build confidence in our students.',
            'cell_p2' => 'Our active collaboration with international nursing recruiters helps interested graduates prepare for licensing exams (NCLEX-RN, OSCE) and linguistic benchmarks (IELTS, OET).',
            'cell_services_title' => 'Cell Services',
            'cell_services' => "Campus Recruitment Drives\nPersonality Development Classes\nOverseas Placement Orientation\n6-Month Internship Coordination",
            'partners_title' => 'Our Leading Recruitment Partners',
            'partners_subtitle' => 'Graduates from our college are working in highly rated government and corporate hospital structures across metropolitan regions.',
            'alumni_title' => 'Notable Alumni & Success Stories',
        ]);
    }

    public function getServicesArrayAttribute(): array
    {
        if (empty($this->cell_services)) {
            return [];
        }
        return array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->cell_services))));
    }
}

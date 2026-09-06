<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'hero_enabled' => true,
            'hero_badge' => 'Admissions Open for Session 2026-27 | INC & RUHS Approved',
            'hero_title' => 'Shaping Future Healthcare Leaders With Compassion & Clinical Excellence',
            'hero_subtitle' => 'MB College of Paramedical & Nursing Education, Kota offers state-of-the-art simulation labs, expert faculty, and immersive clinical rotations at premier government and multi-specialty hospitals.',
            'hero_image' => null,
            'hero_btn1_text' => 'Apply for Admission',
            'hero_btn1_url' => '/admissions',
            'hero_btn2_text' => 'B.Sc. Nursing Course',
            'hero_btn2_url' => '/courses',

            'stats_enabled' => true,
            'stat1_value' => '18+',
            'stat1_label' => 'Years of Nursing Excellence',
            'stat2_value' => '100%',
            'stat2_label' => 'Clinical Training Posting',
            'stat3_value' => '60 Seats',
            'stat3_label' => 'Approved Annual Intake',
            'stat4_value' => '800+ Beds',
            'stat4_label' => 'Hospital Bed Exposure',

            'principal_section_enabled' => true,
            'principal_section_title' => 'Leadership & Mentorship',
            'principal_section_subtitle' => 'Guiding our students toward global healthcare competencies and ethical practice.',

            'course_section_enabled' => true,
            'course_section_title' => 'Our Premier Academic Program',
            'course_section_subtitle' => 'Exclusively focused on high-standard four-year nursing degree education.',
            'course_image' => null,

            'partners_section_enabled' => true,
            'partners_title' => 'Affiliated Practical Posting Partners',
            'partners_subtitle' => 'Hands-on clinical exposure under real hospital environments across Kota.',

            'notices_section_enabled' => true,
            'notices_title' => 'Latest Announcements & Notice Board',
            'notices_subtitle' => 'Stay updated with examination schedules, circulars, and university notifications.',

            'why_choose_enabled' => true,
            'why_choose_title' => 'Why Choose MB Nursing College?',
            'why_choose_subtitle' => 'Providing a supportive, caring environment with advanced facilities.',

            'testimonials_enabled' => true,
            'testimonials_title' => 'Student & Alumni Experiences',
            'testimonials_subtitle' => 'Hear from those who transformed their passion for nursing into rewarding careers.',

            'inquiry_enabled' => true,
            'inquiry_title' => 'Have Questions About Admissions or Fees?',
            'inquiry_subtitle' => 'Our counseling desk is here to assist you with eligibility, seats, and hostel queries.',
        ]);
    }
}

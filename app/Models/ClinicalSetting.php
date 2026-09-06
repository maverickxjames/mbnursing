<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicalSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'header_title' => 'Clinical Postings & Hospital Affiliations',
            'header_subtitle' => 'Practical training at premier state-run and private multi-specialty hospitals with large patient inflows.',
            'mou_tagline' => 'MOU & Legal Mandate',
            'mou_title' => 'Clinical Training Alliances',
            'mou_p1' => 'As per Indian Nursing Council rules, clinical postings are mandatory to bridge the gap between classroom theory and real-life patient care. MB College of Paramedical & Nursing Education has signed official Memorandums of Understanding (MOUs) with major government and private tertiary care hospitals.',
            'mou_p2' => 'Our students are posted in shifts (morning/evening) and work under the joint supervision of college clinical instructors and senior hospital nursing supervisors.',
            'mou_mandate_text' => 'Over 1,200 hours of clinical practice are completed during the B.Sc. Nursing curriculum across medical, surgical, pediatric, gynecological, and psychiatric wards.',
            'highlights_title' => 'Key Highlights',
            'highlights' => "Rotation across intensive care units (ICU, CCU, NICU).\nDirect exposure to high patient inflows at state-level government hospitals.\nSpecialized community postings in rural health centers (PHC/CHC).",
            'partners_title' => 'Affiliated Clinical Postings Partners',
            'rotations_title' => 'Clinical Rotation Posting Structure',
        ]);
    }

    public function getHighlightsArrayAttribute(): array
    {
        if (empty($this->highlights)) {
            return [];
        }
        return array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->highlights))));
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Menu;
use App\Models\Alert;
use App\Models\GalleryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Roles & Users
        User::create([
            'name' => 'Super Administrator',
            'email' => 'super@mbnursing.org',
            'password' => Hash::make('admin123'),
            'role' => 'superadmin',
        ]);

        User::create([
            'name' => 'Admin Manager',
            'email' => 'admin@mbnursing.org',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staff Associate',
            'email' => 'staff@mbnursing.org',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
        ]);

        // 2. Seed Menus & Submenus
        $mHome = Menu::create(['name' => 'Home', 'url' => '/', 'order' => 1]);
        
        $mAbout = Menu::create(['name' => 'About Us', 'url' => '/about', 'order' => 2]);
        Menu::create(['name' => 'History & Trust', 'url' => '/about#history', 'parent_id' => $mAbout->id, 'order' => 1]);
        Menu::create(['name' => 'Leadership Messages', 'url' => '/about#leadership', 'parent_id' => $mAbout->id, 'order' => 2]);
        Menu::create(['name' => 'Affiliations & Approvals', 'url' => '/about#approvals', 'parent_id' => $mAbout->id, 'order' => 3]);
        Menu::create(['name' => 'Legal Certificates', 'url' => '/about#certificates', 'parent_id' => $mAbout->id, 'order' => 4]);

        $mAcademics = Menu::create(['name' => 'Academics', 'url' => '/courses', 'order' => 3]);
        Menu::create(['name' => 'All Courses Overview', 'url' => '/courses', 'parent_id' => $mAcademics->id, 'order' => 1]);
        Menu::create(['name' => 'B.Sc. Nursing (4 Years)', 'url' => '/courses#bsc', 'parent_id' => $mAcademics->id, 'order' => 2]);
        Menu::create(['name' => 'GNM Diploma (3 Years)', 'url' => '/courses#gnm', 'parent_id' => $mAcademics->id, 'order' => 3]);
        Menu::create(['name' => 'Post Basic B.Sc. (2 Years)', 'url' => '/courses#postbasic', 'parent_id' => $mAcademics->id, 'order' => 4]);
        Menu::create(['name' => 'M.Sc. Nursing (2 Years)', 'url' => '/courses#msc', 'parent_id' => $mAcademics->id, 'order' => 5]);

        $mAdmissions = Menu::create(['name' => 'Admissions', 'url' => '/admissions', 'order' => 4]);
        Menu::create(['name' => 'How to Apply', 'url' => '/admissions#procedure', 'parent_id' => $mAdmissions->id, 'order' => 1]);
        Menu::create(['name' => 'Important Dates', 'url' => '/admissions#dates', 'parent_id' => $mAdmissions->id, 'order' => 2]);
        Menu::create(['name' => 'Required Documents', 'url' => '/admissions#documents', 'parent_id' => $mAdmissions->id, 'order' => 3]);
        Menu::create(['name' => 'Scholarships & Hostel', 'url' => '/admissions#scholarships', 'parent_id' => $mAdmissions->id, 'order' => 4]);

        $mCampus = Menu::create(['name' => 'Campus & Clinical', 'url' => '/infrastructure', 'order' => 5]);
        Menu::create(['name' => 'Faculty & Staff', 'url' => '/faculty', 'parent_id' => $mCampus->id, 'order' => 1]);
        Menu::create(['name' => 'Infrastructure & Labs', 'url' => '/infrastructure', 'parent_id' => $mCampus->id, 'order' => 2]);
        Menu::create(['name' => 'Clinical Postings', 'url' => '/clinical-training', 'parent_id' => $mCampus->id, 'order' => 3]);
        Menu::create(['name' => 'Placements & Success', 'url' => '/placements', 'parent_id' => $mCampus->id, 'order' => 4]);

        $mMedia = Menu::create(['name' => 'Media & Downloads', 'url' => '/gallery', 'order' => 6]);
        Menu::create(['name' => 'Photo Gallery', 'url' => '/gallery', 'parent_id' => $mMedia->id, 'order' => 1]);
        Menu::create(['name' => 'Downloads Center', 'url' => '/downloads', 'parent_id' => $mMedia->id, 'order' => 2]);

        // 3. Seed Marquee Alert Ticker Items
        Alert::create([
            'text' => '🚨 Admissions Open for GNM, B.Sc. Nursing & M.Sc. Nursing (Session 2026-27). Last date to apply: 30th Sept 2026.',
            'link' => '/admissions',
            'type' => 'info',
        ]);
        Alert::create([
            'text' => '📅 RUHS Semester Exams scheduled from 15th October 2026. Academic calendar updated in Downloads.',
            'link' => '/downloads',
            'type' => 'warning',
        ]);
        Alert::create([
            'text' => '🏆 MB College of Paramedical & Nursing Education ranked among top colleges in the state for clinical practices.',
            'link' => '/about#approvals',
            'type' => 'info',
        ]);

        // 4. Seed Photo Gallery Items
        GalleryItem::create([
            'title' => 'Cardiopulmonary Resuscitation (CPR) Training',
            'url' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800&q=80',
            'type' => 'academic',
        ]);
        GalleryItem::create([
            'title' => 'Annual Cultural Festival - Tarang 2025',
            'url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80',
            'type' => 'cultural',
        ]);
        GalleryItem::create([
            'title' => 'Inter-College Volleyball Tournament',
            'url' => 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?auto=format&fit=crop&w=800&q=80',
            'type' => 'sports',
        ]);
        GalleryItem::create([
            'title' => 'National Seminar on Critical Care Nursing',
            'url' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=800&q=80',
            'type' => 'academic',
        ]);
        GalleryItem::create([
            'title' => 'Athletics & Relay Runs - Annual Sports Day',
            'url' => 'https://images.unsplash.com/photo-1576267423445-b2e0074d68a4?auto=format&fit=crop&w=800&q=80',
            'type' => 'sports',
        ]);
        GalleryItem::create([
            'title' => '10th Graduation & Convocation Ceremony',
            'url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80',
            'type' => 'graduation',
        ]);

        // 5. Seed Leadership Messages
        \App\Models\LeadershipMessage::create([
            'name' => 'Dr. Manthan Tiwari',
            'designation' => 'Principal',
            'photo_url' => 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=300&q=80',
            'message' => 'It gives me immense pleasure to welcome you to our College of Nursing, an institution committed to excellence in nursing education, research, and compassionate healthcare. Our mission is to prepare competent, ethical, and skilled nursing professionals who are capable of meeting the evolving healthcare needs of society. At our college, we believe that nursing is not just a profession but a noble service to humanity. We provide a student-centered learning environment supported by experienced faculty, modern laboratories, advanced clinical training, and opportunities for research and community outreach. We encourage our students to develop critical thinking, leadership qualities, professional ethics, and lifelong learning habits that will help them excel in their careers. Our focus is on holistic development, enabling students to become confident healthcare professionals who uphold the highest standards of patient care. I invite you to explore our website to learn more about our academic programs, facilities, achievements, and vibrant campus life. Together, let us strive towards excellence and contribute meaningfully to the healthcare sector. I wish all our students success in their academic journey and future careers.',
            'order' => 1,
        ]);

        \App\Models\LeadershipMessage::create([
            'name' => 'Director',
            'designation' => 'Director & Trustee',
            'photo_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80',
            'message' => 'Welcome to MB College of Paramedical & Nursing Education, Kota. Our nursing institute is benchmarking in the field of Nursing education and its practices. Nursing is not merely a profession - it is a noble service that combines knowledge, skill, compassion, commitment and humanity. Our aim is to provide an educational environment where students develop strong professional competencies, critical thinking, ethical values, leadership qualities and a genuine spirit of caring. At our college, we strive to provide quality education through innovative teaching, meaningful clinical exposure, research opportunities and community-oriented health care activities. I firmly believe that our students are not only future of nursing profession but also important contributors to health and well being of society. With the dedicated support of our faculty and staff, we are committed to nurturing confident, competent, compassionate and responsible nursing professionals. I extend my sincere appreciation to our faculty, staff, students, parents and well wishers for their continued support and contribution to growth of our institution. Let us continue to learn, serve, lead and make a meaningful difference in lives of others. With Best Wishes for a bright and successful future.',
            'order' => 2,
        ]);

        // 6. Seed Staff / Faculty (The 9 official client members)
        \App\Models\Staff::create([
            'name' => 'Dr. Manthan Tiwari',
            'designation' => 'Professor Cum Principal',
            'qualification' => 'M.Sc. Nursing, Ph.D.',
            'department' => 'Community Health Nursing',
            'experience_years' => 20,
            'photo_url' => 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=300&q=80',
            'type' => 'admin_head',
            'extra_info' => 'Head of Institution and Dean of Nursing Academics',
            'order' => 1,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Pavan Kumar',
            'designation' => 'Professor Cum Vice Principal',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Obstetrics & Gynaecological Nursing',
            'experience_years' => 15,
            'photo_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80',
            'type' => 'admin_head',
            'extra_info' => 'Coordinating clinical postings and academic controls',
            'order' => 2,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Umesh Panchal',
            'designation' => 'Professor Cum HOD of Department',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Medical Surgical Nursing (Cardio Thoracic)',
            'experience_years' => 14, // 14.5 rounded to 14
            'type' => 'hod',
            'order' => 3,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mrs. Jisha Zachariah',
            'designation' => 'Associate Professor & HOD of Department',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Obstetrics and Gynaecological Nursing',
            'experience_years' => 13, // 13.5
            'type' => 'hod',
            'order' => 4,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Manish Jain',
            'designation' => 'Associate Professor & HOD of Department',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Mental Health Nursing',
            'experience_years' => 12,
            'type' => 'hod',
            'order' => 5,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Koushal Kishore',
            'designation' => 'Assistant Professor & HOD',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Child Health Nursing',
            'experience_years' => 9,
            'type' => 'hod',
            'order' => 6,
        ]);

        \App\Models\Staff::create([
            'name' => 'Ms. Varsha Sharma',
            'designation' => 'Nursing Tutor & Assistant Professor',
            'qualification' => 'B.Sc. Nursing',
            'department' => 'Community Health Nursing',
            'experience_years' => 10,
            'type' => 'tutor',
            'order' => 7,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Sangam Anand',
            'designation' => 'Nursing Tutor Cum Clinical Instructor',
            'qualification' => 'B.Sc. Nursing',
            'department' => 'Clinical',
            'experience_years' => 2,
            'type' => 'tutor',
            'extra_info' => 'Assistance for HOD',
            'order' => 8,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mrs. Bhamana Namdev',
            'designation' => 'Nursing Tutor Cum Clinical Instructor',
            'qualification' => 'B.Sc. Nursing',
            'department' => 'Clinical',
            'experience_years' => 4,
            'type' => 'tutor',
            'extra_info' => 'Assistance for HOD',
            'order' => 9,
        ]);
    }
}

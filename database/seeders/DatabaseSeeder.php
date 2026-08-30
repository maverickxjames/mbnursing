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
            'name' => 'Dr. Mary D\'Souza',
            'designation' => 'Principal & Dean',
            'photo_url' => 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=300&q=80',
            'message' => 'Welcome to MB College of Paramedical & Nursing Education. Our mission is to produce highly skilled, empathetic, and professional nurses. Nursing is more than a profession; it is a calling. With our advanced labs, MBS teaching hospital postings, and dedicated tutors, we prepare you for global healthcare pathways.',
            'order' => 1,
        ]);

        \App\Models\LeadershipMessage::create([
            'name' => 'Dr. Devendra Kumar',
            'designation' => 'Director & Trustee',
            'photo_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80',
            'message' => 'Sumit Bal Vidhyalaya Shiksha Vikas Samiti was established with the commitment to elevate professional education standards in Kota. MB College of Paramedical & Nursing Education stands as a proud example of our vision, providing top-class clinical exposure and job readiness to students from all walks of life.',
            'order' => 2,
        ]);

        // 6. Seed Staff / Faculty
        \App\Models\Staff::create([
            'name' => 'Dr. Mary D\'Souza',
            'designation' => 'Principal & Dean',
            'qualification' => 'M.Sc. Nursing, Ph.D. in Nursing',
            'department' => 'Administration',
            'experience_years' => 18,
            'photo_url' => 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=300&q=80',
            'type' => 'admin_head',
            'extra_info' => '15+ research papers in international medical journals',
            'order' => 1,
        ]);

        \App\Models\Staff::create([
            'name' => 'Prof. Joseph Fernandes',
            'designation' => 'Vice Principal',
            'qualification' => 'M.Sc. Nursing (Medical-Surgical)',
            'department' => 'Administration',
            'experience_years' => 14,
            'photo_url' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80',
            'type' => 'admin_head',
            'extra_info' => 'Critical Care and emergency response training expert',
            'order' => 2,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mrs. Preeti Sen',
            'designation' => 'HOD',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Child Health Nursing',
            'experience_years' => 10,
            'type' => 'hod',
            'order' => 3,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Rajesh Patel',
            'designation' => 'HOD',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Community Health Nursing',
            'experience_years' => 12,
            'type' => 'hod',
            'order' => 4,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mrs. Anju Vyas',
            'designation' => 'HOD',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Obstetrics & Gynecology Nursing',
            'experience_years' => 11,
            'type' => 'hod',
            'order' => 5,
        ]);

        \App\Models\Staff::create([
            'name' => 'Dr. S. K. Nair',
            'designation' => 'HOD',
            'qualification' => 'Ph.D., M.Sc. Nursing',
            'department' => 'Medical-Surgical Nursing',
            'experience_years' => 13,
            'type' => 'hod',
            'order' => 6,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Sunil Sharma',
            'designation' => 'Assistant Professor',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Mental Health Nursing',
            'experience_years' => 7,
            'type' => 'tutor',
            'order' => 7,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mrs. Reena Chawla',
            'designation' => 'Associate Professor',
            'qualification' => 'M.Sc. Nursing',
            'department' => 'Obstetrics & Gynecology',
            'experience_years' => 9,
            'type' => 'tutor',
            'order' => 8,
        ]);

        \App\Models\Staff::create([
            'name' => 'Ms. Pooja Meena',
            'designation' => 'Nursing Tutor',
            'qualification' => 'B.Sc. Nursing',
            'department' => 'Community Health',
            'experience_years' => 4,
            'type' => 'tutor',
            'order' => 9,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mr. Vikram Rathore',
            'designation' => 'Nursing Tutor',
            'qualification' => 'B.Sc. Nursing',
            'department' => 'Nursing Foundations',
            'experience_years' => 3,
            'type' => 'tutor',
            'order' => 10,
        ]);

        \App\Models\Staff::create([
            'name' => 'Mrs. Shirley Mathew',
            'designation' => 'Clinical Instructor',
            'qualification' => 'B.Sc. Nursing',
            'department' => 'Pediatric Nursing Lab',
            'experience_years' => 5,
            'type' => 'tutor',
            'order' => 11,
        ]);
    }
}

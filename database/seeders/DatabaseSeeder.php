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
        Menu::create(['name' => 'B.Sc. Nursing (4 Years)', 'url' => '/courses', 'parent_id' => $mAcademics->id, 'order' => 1]);
        Menu::create(['name' => 'INC Eligibility Criteria', 'url' => '/courses#eligibility', 'parent_id' => $mAcademics->id, 'order' => 2]);
        Menu::create(['name' => 'Year-Wise Curriculum', 'url' => '/courses#curriculum', 'parent_id' => $mAcademics->id, 'order' => 3]);
        Menu::create(['name' => 'Fee Structure', 'url' => '/courses#fees', 'parent_id' => $mAcademics->id, 'order' => 4]);
        Menu::create(['name' => 'Career & Scope', 'url' => '/courses#career-scope', 'parent_id' => $mAcademics->id, 'order' => 5]);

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
            'text' => '🚨 Admissions Open for B.Sc. Nursing 4-Year Degree (Session 2026-27). Last date to apply: 30th Sept 2026.',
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

        // 7. Seed Homepage Settings
        \App\Models\HomepageSetting::current();

        // 8. Seed Affiliated Practical Posting Partners
        \App\Models\ClinicalPartner::create([
            'name' => 'MBS Govt. General Hospital, Kota',
            'beds_info' => '800+ Beds Tertiary Hospital',
            'specialties' => 'Emergency, Trauma, ICU, General Surgery, Orthopedics',
            'description' => 'Major state government tertiary hospital offering comprehensive acute clinical posting exposure for nursing students.',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\ClinicalPartner::create([
            'name' => 'JK Lon Mother & Child Hospital, Kota',
            'beds_info' => '450+ Beds Maternal & Child Hospital',
            'specialties' => 'NICU, PICU, Labor Room, Antenatal & Postnatal Wards',
            'description' => 'Dedicated maternal and pediatric healthcare facility providing intensive practical rotations in obstetrics, gynecology, and child health.',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\ClinicalPartner::create([
            'name' => 'Community Health Centers (CHCs & PHCs), Kota',
            'beds_info' => 'Rural & Urban Community Network',
            'specialties' => 'Immunization, Public Health, Family Welfare, Epidemiology',
            'description' => 'Extensive rural and urban field postings for community diagnosis, family health nursing, and outreach healthcare delivery.',
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\ClinicalPartner::create([
            'name' => 'New Medical College Hospital, Kota',
            'beds_info' => '600+ Beds Super Specialty Wing',
            'specialties' => 'Cardiology, Neurology, Nephrology & Dialysis, Oncology',
            'description' => 'Super-specialty medical college hospital providing advanced clinical rotation opportunities for specialized nursing care.',
            'order' => 4,
            'is_active' => true,
        ]);

        // 9. Seed Announcements & Notices
        \App\Models\Notice::create([
            'title' => 'Admissions Open for B.Sc. Nursing (Session 2026-27) - Apply Online',
            'category' => 'Admissions',
            'publish_date' => '01 Sep 2026',
            'external_link' => '/admissions',
            'is_pinned' => true,
            'is_active' => true,
            'order' => 1,
        ]);

        \App\Models\Notice::create([
            'title' => 'RUHS University Semester Examination Notification & Form Schedule',
            'category' => 'Examination',
            'publish_date' => '28 Aug 2026',
            'external_link' => '/downloads',
            'is_pinned' => true,
            'is_active' => true,
            'order' => 2,
        ]);

        \App\Models\Notice::create([
            'title' => 'Mandatory Clinical Posting Orientation Schedule for Academic Session',
            'category' => 'Clinical',
            'publish_date' => '20 Aug 2026',
            'external_link' => '/clinical-training',
            'is_pinned' => false,
            'is_active' => true,
            'order' => 3,
        ]);

        // 10. Seed Student & Alumni Testimonials
        \App\Models\Testimonial::create([
            'name' => 'Ms. Priya Sharma',
            'role_title' => 'Nursing Officer, AIIMS New Delhi (Class of 2021)',
            'content' => 'The extensive clinical postings at MBS Govt Hospital and constant mentoring by Dr. Manthan Tiwari gave me the exact skills and confidence needed to crack NORCET on my first attempt!',
            'rating' => 5,
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\Testimonial::create([
            'name' => 'Mr. Rahul Meena',
            'role_title' => 'B.Sc. Nursing 4th Year Student',
            'content' => 'The anatomy and simulation labs at MB College of Nursing are exceptional. The professors ensure every student masters clinical procedures before hospital postings.',
            'rating' => 5,
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\Testimonial::create([
            'name' => 'Dr. Rajesh Gupta',
            'role_title' => 'Parent of B.Sc. Nursing Student',
            'content' => 'We chose MB College of Nursing for our daughter because of its strict anti-ragging discipline, caring faculty, and excellent university results. Highly recommended institution!',
            'rating' => 5,
            'order' => 3,
            'is_active' => true,
        ]);

        // 11. Seed Course Details & Overview
        \App\Models\CourseSetting::current();

        // 12. Seed Curriculum Years
        \App\Models\CurriculumYear::create([
            'year_number' => 1,
            'year_title' => '1st Year',
            'badge' => 'Foundational Sciences',
            'subjects' => "Applied Anatomy & Applied Physiology\nApplied Sociology & Applied Psychology\nNursing Foundation I & II\nApplied Biochemistry & Applied Nutrition\nHealth/Nursing Informatics & Technology\nIntroduction to Community Health Nursing",
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\CurriculumYear::create([
            'year_number' => 2,
            'year_title' => '2nd Year',
            'badge' => 'Core Medical',
            'subjects' => "Applied Microbiology & Infection Control\nPharmacology I & II\nPathology I & II and Genetics\nAdult Health Nursing I (Med-Surg I)\nAdult Health Nursing II (Med-Surg II)\nProfessional Values & Ethics",
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\CurriculumYear::create([
            'year_number' => 3,
            'year_title' => '3rd Year',
            'badge' => 'Specializations',
            'subjects' => "Child Health Nursing I & II (Pediatrics)\nMental Health Nursing I & II (Psychiatry)\nCommunity Health Nursing I\nNursing Educational Technology\nIntroduction to Forensic Nursing\nNursing Research & Statistics",
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\CurriculumYear::create([
            'year_number' => 4,
            'year_title' => '4th Year',
            'badge' => 'Internship & OBG',
            'subjects' => "Midwifery / Obstetrics & Gynecology (OBG)\nCommunity Health Nursing II\nNursing Management & Leadership\nIntegrated Clinical Internship (Hospital Postings)\nResearch Project Submission\nComprehensive Clinical Competency Exam",
            'order' => 4,
            'is_active' => true,
        ]);

        // 13. Seed Dynamic Fee Structures
        \App\Models\FeeStructure::create([
            'component_name' => 'Tuition Fee (Annual State Approved)',
            'year_1' => '₹ 85,000',
            'year_2' => '₹ 85,000',
            'year_3' => '₹ 85,000',
            'year_4' => '₹ 85,000',
            'notes' => 'Core academic instruction fee',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\FeeStructure::create([
            'component_name' => 'Clinical Posting & Hospital Rotation Fee',
            'year_1' => '₹ 15,000',
            'year_2' => '₹ 15,000',
            'year_3' => '₹ 15,000',
            'year_4' => '₹ 15,000',
            'notes' => 'MBS & JK Lon Hospital postings',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\FeeStructure::create([
            'component_name' => 'Library, Simulation Lab & Computer Center',
            'year_1' => '₹ 10,000',
            'year_2' => '₹ 5,000',
            'year_3' => '₹ 5,000',
            'year_4' => '₹ 5,000',
            'notes' => 'Includes digital journals & e-library',
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\FeeStructure::create([
            'component_name' => 'Caution Deposit (One Time - 100% Refundable)',
            'year_1' => '₹ 5,000',
            'year_2' => '₹ 0',
            'year_3' => '₹ 0',
            'year_4' => '₹ 0',
            'notes' => 'Refundable on program completion',
            'order' => 4,
            'is_active' => true,
        ]);

        \App\Models\FeeStructure::create([
            'component_name' => 'Hostel Accommodation & Food (Optional)',
            'year_1' => '₹ 60,000',
            'year_2' => '₹ 60,000',
            'year_3' => '₹ 60,000',
            'year_4' => '₹ 60,000',
            'notes' => 'Includes 3 meals, security & Wi-Fi',
            'order' => 5,
            'is_active' => true,
        ]);

        // 14. Seed 9 Career & Scope Pathways
        \App\Models\CourseCareerPath::create([
            'badge_number' => '1',
            'title' => 'Staff Nurse / Nursing Officer',
            'points' => "Government and private hospitals\nMedical colleges and specialty hospitals\nCommunity health centres",
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '2',
            'title' => 'Community Health Nurse',
            'points' => "Primary Health Centres (PHCs)\nCommunity health programmes\nSchool and public health services",
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '3',
            'title' => 'Nursing Educator',
            'points' => "Nursing colleges and schools\nClinical teaching and student supervision\nWith higher qualifications and experience, opportunities may include Tutor, Lecturer, and Principal roles, subject to applicable regulations.",
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '4',
            'title' => 'Specialized Nursing',
            'points' => "Intensive Care Unit (ICU)\nOperation theatre\nEmergency and trauma care\nPaediatric, psychiatric, oncology, and cardiac nursing",
            'order' => 4,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '5',
            'title' => 'Government Sector',
            'points' => "Opportunities through government hospitals, health departments, AIIMS and other public healthcare institutions, depending on recruitment notifications and eligibility.",
            'order' => 5,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '6',
            'title' => 'Nursing Administration',
            'points' => "Ward in-charge\nNursing supervisor\nNursing administrator/manager with appropriate experience and qualifications.",
            'order' => 6,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '7',
            'title' => 'Higher Education',
            'points' => "M.Sc. Nursing\nPost Basic B.Sc. Nursing (for eligible candidates)\nPostgraduate/specialty programmes and research-oriented study",
            'order' => 7,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '8',
            'title' => 'Research & Public Health',
            'points' => "Clinical research\nPublic health programmes\nResearch organizations and NGOs",
            'order' => 8,
            'is_active' => true,
        ]);

        \App\Models\CourseCareerPath::create([
            'badge_number' => '9',
            'title' => 'International Opportunities',
            'points' => "B.Sc. Nursing graduates may pursue nursing careers abroad, subject to the destination country's registration, licensing, examination, language, and immigration requirements.",
            'order' => 9,
            'is_active' => true,
        ]);

        // 15. Seed Course FAQs
        \App\Models\CourseFaq::create([
            'question' => 'What is the duration of the B.Sc. Nursing program?',
            'answer' => 'The B.Sc. Nursing degree is an approved 4-year full-time professional degree conforming to Indian Nursing Council (INC) syllabus standards.',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\CourseFaq::create([
            'question' => 'What are the minimum 10+2 eligibility marks required?',
            'answer' => 'Candidates must have passed 10+2 / equivalent with Physics, Chemistry, Biology (PCB) and English with a minimum of 45% aggregate marks (40% for SC/ST/OBC).',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\CourseFaq::create([
            'question' => 'Where are the clinical postings conducted?',
            'answer' => 'Mandatory practical postings take place at MBS Govt. General Hospital (800+ beds), JK Lon Mother & Child Hospital, and affiliated Community Health Centers across Kota.',
            'order' => 3,
            'is_active' => true,
        ]);

        // 16. Seed Infrastructure Settings, Labs & Amenities
        \App\Models\InfrastructureSetting::current();

        \App\Models\CampusLab::create([
            'name' => 'Nursing Foundations Lab',
            'capacity_badge' => 'Capacity: 30 Students',
            'description' => 'Equipped with advanced adult & pediatric CPR manikins, dummy patient beds, tracheostomy simulators, catheterization trainers, and clinical thermometers for learning primary nursing procedures.',
            'icon' => 'heart-pulse',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\CampusLab::create([
            'name' => 'Maternal & Child Health Lab',
            'capacity_badge' => 'Midwifery Specialized',
            'description' => 'Dedicated to midwifery and pediatric training. Houses birthing simulator dolls, incubator models, fetal skull structures, and developmental growth calculation modules.',
            'icon' => 'baby',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\CampusLab::create([
            'name' => 'Anatomy & Physiology Lab',
            'capacity_badge' => 'Shared Medical Lab',
            'description' => 'Features complete human skeleton structures, internal organs anatomical models, pathology slides, blood typing kits, and compound light microscopes for micro-study.',
            'icon' => 'microscope',
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\CampusLab::create([
            'name' => 'Nutrition Lab',
            'capacity_badge' => 'Equipped Kitchen',
            'description' => 'Designed for planning special patient diets (diabetic, cardiac, renal diets). Students learn to cook and analyze calorie structures under the supervision of qualified dieticians.',
            'icon' => 'utensils',
            'order' => 4,
            'is_active' => true,
        ]);

        \App\Models\CampusLab::create([
            'name' => 'Community Health Lab',
            'capacity_badge' => 'Rural Outreach',
            'description' => 'Equipped with specialized community bags, vaccine carriers, sterile tools, and home-visit teaching charts to support rural health camp simulation training.',
            'icon' => 'map',
            'order' => 5,
            'is_active' => true,
        ]);

        \App\Models\CampusLab::create([
            'name' => 'Computer & ICT Lab',
            'capacity_badge' => '30 High-Speed PCs',
            'description' => 'Houses 30 high-speed systems with broad band, dedicated medical informatics software, and library portal access for digital research and project prep.',
            'icon' => 'monitor',
            'order' => 6,
            'is_active' => true,
        ]);

        \App\Models\CampusAmenity::create([
            'title' => 'Hostel Accommodations',
            'description' => 'Separate wings for boys & girls, capacity for 200 boarders, with hot water supply, study table, and 24/7 supervisor guards.',
            'icon' => 'home',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\CampusAmenity::create([
            'title' => 'Transport Fleet',
            'description' => 'Own fleet of 4 college buses transporting students to daily clinical postings at Kota Government Hospital and rural field visits.',
            'icon' => 'bus',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\CampusAmenity::create([
            'title' => 'Smart Classrooms',
            'description' => 'Air-conditioned lectures halls equipped with overhead LCD projectors, interactive smart white boards, and campus WiFi.',
            'icon' => 'laptop',
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\CampusAmenity::create([
            'title' => 'Canteen & Mess',
            'description' => 'Clean institutional mess offering balanced, hygienic vegetarian meals cooked using RO mineral filtered water.',
            'icon' => 'coffee',
            'order' => 4,
            'is_active' => true,
        ]);

        // 17. Seed Clinical Settings & Rotations
        \App\Models\ClinicalSetting::current();

        \App\Models\ClinicalRotation::create([
            'year_title' => 'Year 1',
            'ward_specialization' => 'General Medical / Surgical Wards',
            'learning_objectives' => 'Patient hygiene, vital signs check, basic dressing, history recording, medication administration routes.',
            'hours_required' => '450 Hours',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\ClinicalRotation::create([
            'year_title' => 'Year 2',
            'ward_specialization' => 'ICU / CCU / Operation Theater (OT)',
            'learning_objectives' => 'Aseptic techniques, oxygen therapy, assist surgeons, prepare sterile trays, monitor ventilators.',
            'hours_required' => '540 Hours',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\ClinicalRotation::create([
            'year_title' => 'Year 3',
            'ward_specialization' => 'Obstetrics / Gynecological & Pediatrics',
            'learning_objectives' => 'Antenatal care, labor monitoring, neonatal resuscitation, immunizations, pediatric nutrition charts.',
            'hours_required' => '480 Hours',
            'order' => 3,
            'is_active' => true,
        ]);

        \App\Models\ClinicalRotation::create([
            'year_title' => 'Year 4',
            'ward_specialization' => 'Psychiatric Ward & Rural Community Centers (PHC)',
            'learning_objectives' => 'Mental state examinations, psychiatric drug records, rural health campaigns, family surveys.',
            'hours_required' => '500 Hours',
            'order' => 4,
            'is_active' => true,
        ]);

        // 18. Seed Placement Settings, Partners & Alumni
        \App\Models\PlacementSetting::current();

        $partnerNames = [
            'Apollo Hospitals',
            'Fortis Healthcare',
            'Max Healthcare',
            'Medanta - The Medicity',
            'Kokilaben Hospital',
            'Paras Health Hospital',
            'Geetanjali Medical',
            'Global Health Services',
        ];

        foreach ($partnerNames as $idx => $pName) {
            \App\Models\PlacementPartner::create([
                'name' => $pName,
                'order' => $idx + 1,
                'is_active' => true,
            ]);
        }

        \App\Models\PlacementAlumni::create([
            'name' => 'Ms. Anjali Nair',
            'batch_degree' => 'B.Sc. Class of 2020',
            'initials' => 'AN',
            'quote' => "The comprehensive clinical exposure at Kota Government Hospital helped me pass the clinical interview for Apollo Hospitals on my very first attempt. I'm currently working as an ICU Lead Staff Nurse.",
            'current_role' => 'Currently: Staff Nurse @ Apollo Hospitals',
            'order' => 1,
            'is_active' => true,
        ]);

        \App\Models\PlacementAlumni::create([
            'name' => 'Mr. Samuel Masih',
            'batch_degree' => 'B.Sc. Class of 2022',
            'initials' => 'SM',
            'quote' => 'MB College has great clinical simulation labs. It gave me solid confidence in dealing with emergency cardiac setups. Highly recommend the academic culture here.',
            'current_role' => 'Currently: Critical Care Nurse @ Fortis',
            'order' => 2,
            'is_active' => true,
        ]);

        \App\Models\PlacementAlumni::create([
            'name' => 'Ms. Divya Chundawat',
            'batch_degree' => 'M.Sc. Class of 2023',
            'initials' => 'DC',
            'quote' => "As a postgraduate, I was given opportunities to present papers at national healthcare research forums. Today, I'm working as a Clinical Nurse Educator, training the next crop of nurses.",
            'current_role' => 'Currently: Nurse Educator @ Govt. Med College',
            'order' => 3,
            'is_active' => true,
        ]);
    }
}

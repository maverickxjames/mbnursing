<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\AlertController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LeadershipMessageController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\CourseManagerController;
use App\Http\Controllers\Admin\InfrastructureController;
use App\Http\Controllers\Admin\ClinicalController;
use App\Http\Controllers\Admin\PlacementController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $principalMessage = \App\Models\LeadershipMessage::active()->where('designation', 'like', '%Principal%')->first();
    $homepageSettings = \App\Models\HomepageSetting::current();
    $clinicalPartners = \App\Models\ClinicalPartner::where('is_active', true)->orderBy('order')->get();
    $notices = \App\Models\Notice::where('is_active', true)->orderByDesc('is_pinned')->orderBy('order')->orderByDesc('created_at')->get();
    $testimonials = \App\Models\Testimonial::where('is_active', true)->orderBy('order')->get();
    return view('home', compact('principalMessage', 'homepageSettings', 'clinicalPartners', 'notices', 'testimonials'));
})->name('home');

Route::get('/about', function () {
    $messages = \App\Models\LeadershipMessage::active()->orderBy('order')->get();
    return view('about', compact('messages'));
})->name('about');

Route::get('/courses', function () {
    $courseSetting = \App\Models\CourseSetting::current();
    $curriculums = \App\Models\CurriculumYear::where('is_active', true)->orderBy('year_number')->orderBy('order')->get();
    $fees = \App\Models\FeeStructure::where('is_active', true)->orderBy('order')->get();
    $careers = \App\Models\CourseCareerPath::where('is_active', true)->orderBy('order')->get();
    $faqs = \App\Models\CourseFaq::where('is_active', true)->orderBy('order')->get();
    $clinicalPartners = \App\Models\ClinicalPartner::where('is_active', true)->orderBy('order')->get();
    return view('courses', compact('courseSetting', 'curriculums', 'fees', 'careers', 'faqs', 'clinicalPartners'));
})->name('courses');

Route::get('/admissions', function () {
    return view('admissions');
})->name('admissions');

Route::get('/faculty', function () {
    $adminHeads = \App\Models\Staff::active()->where('type', 'admin_head')->orderBy('order')->get();
    $hods = \App\Models\Staff::active()->where('type', 'hod')->orderBy('order')->get();
    $tutors = \App\Models\Staff::active()->where('type', 'tutor')->orderBy('order')->get();
    return view('faculty', compact('adminHeads', 'hods', 'tutors'));
})->name('faculty');

Route::get('/infrastructure', function () {
    $settings = \App\Models\InfrastructureSetting::current();
    $labs = \App\Models\CampusLab::where('is_active', true)->orderBy('order')->get();
    $amenities = \App\Models\CampusAmenity::where('is_active', true)->orderBy('order')->get();
    return view('infrastructure', compact('settings', 'labs', 'amenities'));
})->name('infrastructure');

Route::get('/clinical-training', function () {
    $settings = \App\Models\ClinicalSetting::current();
    $partners = \App\Models\ClinicalPartner::where('is_active', true)->orderBy('order')->get();
    $rotations = \App\Models\ClinicalRotation::where('is_active', true)->orderBy('order')->get();
    return view('clinical', compact('settings', 'partners', 'rotations'));
})->name('clinical');

Route::get('/placements', function () {
    $settings = \App\Models\PlacementSetting::current();
    $partners = \App\Models\PlacementPartner::where('is_active', true)->orderBy('order')->get();
    $alumni = \App\Models\PlacementAlumni::where('is_active', true)->orderBy('order')->get();
    return view('placements', compact('settings', 'partners', 'alumni'));
})->name('placements');

Route::get('/gallery', function () {
    $galleryItems = \App\Models\GalleryItem::active()->get();
    return view('gallery', compact('galleryItems'));
})->name('gallery');

Route::get('/downloads', function () {
    return view('downloads');
})->name('downloads');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/policies/{type}', [ContactController::class, 'policy'])->name('policies');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Routes Group (Role-based Authorization)
|--------------------------------------------------------------------------
*/

// Group 1: Available for Staff, Admin, and Superadmin roles
Route::middleware(['role:staff'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inquiry Review Inbox
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
    Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

    // News Ticker Announcements
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts', [AlertController::class, 'store'])->name('alerts.store');
    Route::put('/alerts/{alert}', [AlertController::class, 'update'])->name('alerts.update');
    Route::post('/alerts/{alert}/toggle', [AlertController::class, 'toggle'])->name('alerts.toggle');
    Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])->name('alerts.destroy');
});

// Group 2: Available only for Admin and Superadmin roles
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Website Navigation Menus Manager
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::post('/menus/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');

    // Photo Gallery Items Manager
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::post('/gallery/{galleryItem}/toggle', [GalleryController::class, 'toggle'])->name('gallery.toggle');
    Route::delete('/gallery/{galleryItem}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    // Leadership Message Manager
    Route::get('/leadership', [LeadershipMessageController::class, 'index'])->name('leadership.index');
    Route::post('/leadership', [LeadershipMessageController::class, 'store'])->name('leadership.store');
    Route::put('/leadership/{leadership}', [LeadershipMessageController::class, 'update'])->name('leadership.update');
    Route::post('/leadership/{leadership}/toggle', [LeadershipMessageController::class, 'toggle'])->name('leadership.toggle');
    Route::delete('/leadership/{leadership}', [LeadershipMessageController::class, 'destroy'])->name('leadership.destroy');

    // Faculty Directory Manager
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::post('/staff/{staff}/toggle', [StaffController::class, 'toggle'])->name('staff.toggle');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    // Homepage Dynamic Manager
    Route::get('/homepage', [\App\Http\Controllers\Admin\HomepageController::class, 'index'])->name('homepage');
    Route::post('/homepage/settings', [\App\Http\Controllers\Admin\HomepageController::class, 'updateSettings'])->name('homepage.settings');
    Route::post('/homepage/sections/{sectionKey}/toggle', [\App\Http\Controllers\Admin\HomepageController::class, 'toggleSection'])->name('homepage.sections.toggle');
    
    // Clinical Partners
    Route::post('/homepage/partners', [\App\Http\Controllers\Admin\HomepageController::class, 'storePartner'])->name('homepage.partners.store');
    Route::put('/homepage/partners/{partner}', [\App\Http\Controllers\Admin\HomepageController::class, 'updatePartner'])->name('homepage.partners.update');
    Route::delete('/homepage/partners/{partner}', [\App\Http\Controllers\Admin\HomepageController::class, 'destroyPartner'])->name('homepage.partners.destroy');
    Route::post('/homepage/partners/{partner}/toggle', [\App\Http\Controllers\Admin\HomepageController::class, 'togglePartner'])->name('homepage.partners.toggle');

    // Notices & News
    Route::post('/homepage/notices', [\App\Http\Controllers\Admin\HomepageController::class, 'storeNotice'])->name('homepage.notices.store');
    Route::put('/homepage/notices/{notice}', [\App\Http\Controllers\Admin\HomepageController::class, 'updateNotice'])->name('homepage.notices.update');
    Route::delete('/homepage/notices/{notice}', [\App\Http\Controllers\Admin\HomepageController::class, 'destroyNotice'])->name('homepage.notices.destroy');
    Route::post('/homepage/notices/{notice}/toggle', [\App\Http\Controllers\Admin\HomepageController::class, 'toggleNotice'])->name('homepage.notices.toggle');

    // Testimonials
    Route::post('/homepage/testimonials', [\App\Http\Controllers\Admin\HomepageController::class, 'storeTestimonial'])->name('homepage.testimonials.store');
    Route::put('/homepage/testimonials/{testimonial}', [\App\Http\Controllers\Admin\HomepageController::class, 'updateTestimonial'])->name('homepage.testimonials.update');
    Route::delete('/homepage/testimonials/{testimonial}', [\App\Http\Controllers\Admin\HomepageController::class, 'destroyTestimonial'])->name('homepage.testimonials.destroy');
    Route::post('/homepage/testimonials/{testimonial}/toggle', [\App\Http\Controllers\Admin\HomepageController::class, 'toggleTestimonial'])->name('homepage.testimonials.toggle');

    // Course & Fee Dynamic Manager
    Route::get('/course', [CourseManagerController::class, 'index'])->name('course');
    Route::post('/course/overview', [CourseManagerController::class, 'updateOverview'])->name('course.overview');

    // Curriculum CRUD
    Route::post('/course/curriculum', [CourseManagerController::class, 'storeCurriculum'])->name('course.curriculum.store');
    Route::put('/course/curriculum/{curriculum}', [CourseManagerController::class, 'updateCurriculum'])->name('course.curriculum.update');
    Route::delete('/course/curriculum/{curriculum}', [CourseManagerController::class, 'destroyCurriculum'])->name('course.curriculum.destroy');
    Route::post('/course/curriculum/{curriculum}/toggle', [CourseManagerController::class, 'toggleCurriculum'])->name('course.curriculum.toggle');

    // Fee Structure CRUD
    Route::post('/course/fees', [CourseManagerController::class, 'storeFee'])->name('course.fees.store');
    Route::put('/course/fees/{fee}', [CourseManagerController::class, 'updateFee'])->name('course.fees.update');
    Route::delete('/course/fees/{fee}', [CourseManagerController::class, 'destroyFee'])->name('course.fees.destroy');
    Route::post('/course/fees/{fee}/toggle', [CourseManagerController::class, 'toggleFee'])->name('course.fees.toggle');

    // Career & Scope CRUD
    Route::post('/course/career', [CourseManagerController::class, 'storeCareer'])->name('course.career.store');
    Route::put('/course/career/{career}', [CourseManagerController::class, 'updateCareer'])->name('course.career.update');
    Route::delete('/course/career/{career}', [CourseManagerController::class, 'destroyCareer'])->name('course.career.destroy');
    Route::post('/course/career/{career}/toggle', [CourseManagerController::class, 'toggleCareer'])->name('course.career.toggle');

    // Course FAQs CRUD
    Route::post('/course/faqs', [CourseManagerController::class, 'storeFaq'])->name('course.faqs.store');
    Route::put('/course/faqs/{faq}', [CourseManagerController::class, 'updateFaq'])->name('course.faqs.update');
    Route::delete('/course/faqs/{faq}', [CourseManagerController::class, 'destroyFaq'])->name('course.faqs.destroy');
    Route::post('/course/faqs/{faq}/toggle', [CourseManagerController::class, 'toggleFaq'])->name('course.faqs.toggle');

    // Campus Infrastructure & Labs Manager
    Route::get('/infrastructure', [InfrastructureController::class, 'index'])->name('infrastructure');
    Route::post('/infrastructure/settings', [InfrastructureController::class, 'updateSettings'])->name('infrastructure.settings');
    
    Route::post('/infrastructure/labs', [InfrastructureController::class, 'storeLab'])->name('infrastructure.labs.store');
    Route::put('/infrastructure/labs/{lab}', [InfrastructureController::class, 'updateLab'])->name('infrastructure.labs.update');
    Route::delete('/infrastructure/labs/{lab}', [InfrastructureController::class, 'destroyLab'])->name('infrastructure.labs.destroy');
    Route::post('/infrastructure/labs/{lab}/toggle', [InfrastructureController::class, 'toggleLab'])->name('infrastructure.labs.toggle');

    Route::post('/infrastructure/amenities', [InfrastructureController::class, 'storeAmenity'])->name('infrastructure.amenities.store');
    Route::put('/infrastructure/amenities/{amenity}', [InfrastructureController::class, 'updateAmenity'])->name('infrastructure.amenities.update');
    Route::delete('/infrastructure/amenities/{amenity}', [InfrastructureController::class, 'destroyAmenity'])->name('infrastructure.amenities.destroy');
    Route::post('/infrastructure/amenities/{amenity}/toggle', [InfrastructureController::class, 'toggleAmenity'])->name('infrastructure.amenities.toggle');

    // Clinical Training & Postings Manager
    Route::get('/clinical', [ClinicalController::class, 'index'])->name('clinical');
    Route::post('/clinical/settings', [ClinicalController::class, 'updateSettings'])->name('clinical.settings');

    Route::post('/clinical/partners', [ClinicalController::class, 'storePartner'])->name('clinical.partners.store');
    Route::put('/clinical/partners/{partner}', [ClinicalController::class, 'updatePartner'])->name('clinical.partners.update');
    Route::delete('/clinical/partners/{partner}', [ClinicalController::class, 'destroyPartner'])->name('clinical.partners.destroy');
    Route::post('/clinical/partners/{partner}/toggle', [ClinicalController::class, 'togglePartner'])->name('clinical.partners.toggle');

    Route::post('/clinical/rotations', [ClinicalController::class, 'storeRotation'])->name('clinical.rotations.store');
    Route::put('/clinical/rotations/{rotation}', [ClinicalController::class, 'updateRotation'])->name('clinical.rotations.update');
    Route::delete('/clinical/rotations/{rotation}', [ClinicalController::class, 'destroyRotation'])->name('clinical.rotations.destroy');
    Route::post('/clinical/rotations/{rotation}/toggle', [ClinicalController::class, 'toggleRotation'])->name('clinical.rotations.toggle');

    // Placements & Alumni Manager
    Route::get('/placements', [PlacementController::class, 'index'])->name('placements');
    Route::post('/placements/settings', [PlacementController::class, 'updateSettings'])->name('placements.settings');

    Route::post('/placements/partners', [PlacementController::class, 'storePartner'])->name('placements.partners.store');
    Route::put('/placements/partners/{partner}', [PlacementController::class, 'updatePartner'])->name('placements.partners.update');
    Route::delete('/placements/partners/{partner}', [PlacementController::class, 'destroyPartner'])->name('placements.partners.destroy');
    Route::post('/placements/partners/{partner}/toggle', [PlacementController::class, 'togglePartner'])->name('placements.partners.toggle');

    Route::post('/placements/alumni', [PlacementController::class, 'storeAlumni'])->name('placements.alumni.store');
    Route::put('/placements/alumni/{alumnus}', [PlacementController::class, 'updateAlumni'])->name('placements.alumni.update');
    Route::delete('/placements/alumni/{alumnus}', [PlacementController::class, 'destroyAlumni'])->name('placements.alumni.destroy');
    Route::post('/placements/alumni/{alumnus}/toggle', [PlacementController::class, 'toggleAlumni'])->name('placements.alumni.toggle');
});

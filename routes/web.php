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

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $principalMessage = \App\Models\LeadershipMessage::active()->where('designation', 'like', '%Principal%')->first();
    return view('home', compact('principalMessage'));
})->name('home');

Route::get('/about', function () {
    $messages = \App\Models\LeadershipMessage::active()->orderBy('order')->get();
    return view('about', compact('messages'));
})->name('about');

Route::get('/courses', function () {
    return view('courses');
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
    return view('infrastructure');
})->name('infrastructure');

Route::get('/clinical-training', function () {
    return view('clinical');
})->name('clinical');

Route::get('/placements', function () {
    return view('placements');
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
    Route::delete('/gallery/{galleryItem}', [GalleryController::class, 'destroy'])->name('admin.gallery.destroy'); // named route override to support deletion logic safely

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
});

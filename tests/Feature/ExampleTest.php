<?php

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

test('the application returns a successful response', function () {
    $this->seed();
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('admin can access course manager page', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->get('/admin/course');
    $response->assertStatus(200);
});

test('admin can update course overview settings', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->post('/admin/course/overview', [
        'title' => 'B.Sc. Nursing (Updated Title)',
        'duration' => '4 Years Full-Time',
        'intake_seats' => '80 Seats',
        'affiliation' => 'RUHS, Jaipur',
        'approvals' => 'INC & RNC',
        'overview_title' => 'Leading Nursing Excellence',
    ]);

    $response->assertRedirect('/admin/course?tab=overview');
    $this->assertDatabaseHas('course_settings', [
        'title' => 'B.Sc. Nursing (Updated Title)',
        'intake_seats' => '80 Seats',
    ]);
});

test('admin can create and toggle curriculum year', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->post('/admin/course/curriculum', [
        'year_number' => 1,
        'year_title' => 'Bridge Year',
        'badge' => 'Introductory',
        'subjects' => "Subject A\nSubject B",
        'is_active' => '1',
    ]);

    $response->assertRedirect('/admin/course?tab=curriculum');
    $curriculum = \App\Models\CurriculumYear::where('year_title', 'Bridge Year')->first();
    expect($curriculum)->not->toBeNull();
    expect($curriculum->subjects_array)->toHaveCount(2);

    $this->actingAs($admin)->post("/admin/course/curriculum/{$curriculum->id}/toggle");
    expect($curriculum->fresh()->is_active)->toBeFalse();
});

test('admin can create and toggle fee structure item', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    $response = $this->actingAs($admin)->post('/admin/course/fees', [
        'component_name' => 'Hostel Security Deposit',
        'year_1' => '₹ 5,000',
        'year_2' => '₹ 0',
        'year_3' => '₹ 0',
        'year_4' => '₹ 0',
        'is_active' => '1',
    ]);

    $response->assertRedirect('/admin/course?tab=fees');
    $fee = \App\Models\FeeStructure::where('component_name', 'Hostel Security Deposit')->first();
    expect($fee)->not->toBeNull();

    $this->actingAs($admin)->post("/admin/course/fees/{$fee->id}/toggle");
    expect($fee->fresh()->is_active)->toBeFalse();
});

test('campus and clinical public routes return 200', function () {
    $this->seed();

    $this->get('/faculty')->assertStatus(200);
    $this->get('/infrastructure')->assertStatus(200);
    $this->get('/clinical-training')->assertStatus(200);
    $this->get('/placements')->assertStatus(200);
});

test('admin can manage infrastructure settings and labs', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    // Access page
    $this->actingAs($admin)->get('/admin/infrastructure')->assertStatus(200);

    // Create a lab
    $response = $this->actingAs($admin)->post('/admin/infrastructure/labs', [
        'name' => 'Advanced Robotics Simulation Lab',
        'capacity_badge' => 'Capacity: 25 Students',
        'description' => 'High-fidelity surgical robotic trainers.',
        'icon' => 'cpu',
        'is_active' => '1',
    ]);
    $response->assertRedirect('/admin/infrastructure?tab=labs');
    $this->assertDatabaseHas('campus_labs', ['name' => 'Advanced Robotics Simulation Lab']);
});

test('admin can manage clinical training and rotations', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    // Access page
    $this->actingAs($admin)->get('/admin/clinical')->assertStatus(200);

    // Create a rotation row
    $response = $this->actingAs($admin)->post('/admin/clinical/rotations', [
        'year_title' => 'Year 1',
        'ward_specialization' => 'Cardiothoracic Step-Down Ward',
        'learning_objectives' => 'Telemetry monitoring and ECG recording.',
        'hours_required' => '300 Hours',
        'is_active' => '1',
    ]);
    $response->assertRedirect('/admin/clinical?tab=rotations');
    $this->assertDatabaseHas('clinical_rotations', ['ward_specialization' => 'Cardiothoracic Step-Down Ward']);
});

test('admin can manage placements and alumni stories', function () {
    $this->seed();
    $admin = \App\Models\User::where('role', 'admin')->first();

    // Access page
    $this->actingAs($admin)->get('/admin/placements')->assertStatus(200);

    // Create an alumni story
    $response = $this->actingAs($admin)->post('/admin/placements/alumni', [
        'name' => 'Dr. Ritu Sharma',
        'batch_degree' => 'B.Sc. Class of 2019',
        'current_role' => 'Currently: Clinical Specialist @ Medanta',
        'quote' => 'MB College provided the best clinical mentorship.',
        'is_active' => '1',
    ]);
    $response->assertRedirect('/admin/placements?tab=alumni');
    $this->assertDatabaseHas('placement_alumni', ['name' => 'Dr. Ritu Sharma']);
});

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('placement_settings', function (Blueprint $table) {
            $table->id();
            $table->string('header_title')->default('Placements & Alumni');
            $table->text('header_subtitle')->nullable();
            
            // Placement Stats
            $table->string('stat1_value')->default('95% +');
            $table->string('stat1_label')->default('Average Placement Rate');
            $table->string('stat2_value')->default('₹ 4.2 LPA');
            $table->string('stat2_label')->default('Average Starting Salary');
            $table->string('stat3_value')->default('₹ 7.8 LPA');
            $table->string('stat3_label')->default('Highest Salary Offered');

            // Career Guidance Cell
            $table->string('cell_tagline')->default('Training & Placement Cell');
            $table->string('cell_title')->default('Preparing You for Global Opportunities');
            $table->text('cell_p1')->nullable();
            $table->text('cell_p2')->nullable();
            $table->string('cell_services_title')->default('Cell Services');
            $table->text('cell_services')->nullable(); // multiline list

            // Section headings
            $table->string('partners_title')->default('Our Leading Recruitment Partners');
            $table->text('partners_subtitle')->nullable();
            $table->string('alumni_title')->default('Notable Alumni & Success Stories');

            $table->timestamps();
        });

        Schema::create('placement_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('placement_alumni', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('batch_degree'); // e.g. B.Sc. Class of 2020
            $table->string('initials')->nullable(); // e.g. AN
            $table->string('photo_url')->nullable();
            $table->text('quote');
            $table->string('current_role'); // e.g. Currently: Staff Nurse @ Apollo Hospitals
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placement_alumni');
        Schema::dropIfExists('placement_partners');
        Schema::dropIfExists('placement_settings');
    }
};


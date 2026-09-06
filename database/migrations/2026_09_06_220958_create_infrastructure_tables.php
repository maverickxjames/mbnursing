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
        Schema::create('infrastructure_settings', function (Blueprint $table) {
            $table->id();
            $table->string('header_title')->default('Campus Infrastructure');
            $table->text('header_subtitle')->nullable();
            
            // Labs intro
            $table->string('labs_tagline')->default('Practical Training Centers');
            $table->string('labs_title')->default('Advanced Nursing Laboratories');
            $table->text('labs_description')->nullable();

            // Library section
            $table->string('library_tagline')->default('Knowledge Center');
            $table->string('library_title')->default('Central College Library');
            $table->text('library_description')->nullable();
            $table->string('library_image')->nullable();
            $table->string('library_stat1_value')->default('5,200+');
            $table->string('library_stat1_label')->default('Books & Titles');
            $table->string('library_stat2_value')->default('28');
            $table->string('library_stat2_label')->default('National Journals');
            $table->string('library_stat3_value')->default('Delnet');
            $table->string('library_stat3_label')->default('E-Resource Portal');

            // Amenities section
            $table->string('amenities_title')->default('Other Campus Facilities');
            $table->timestamps();
        });

        Schema::create('campus_labs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('capacity_badge')->nullable();
            $table->text('description')->nullable();
            $table->string('icon')->default('microscope');
            $table->string('image')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('campus_amenities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->default('home');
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
        Schema::dropIfExists('campus_amenities');
        Schema::dropIfExists('campus_labs');
        Schema::dropIfExists('infrastructure_settings');
    }
};


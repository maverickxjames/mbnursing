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
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();

            // Hero Banner Section
            $table->boolean('hero_enabled')->default(true);
            $table->string('hero_badge')->nullable();
            $table->text('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_btn1_text')->nullable();
            $table->string('hero_btn1_url')->nullable();
            $table->string('hero_btn2_text')->nullable();
            $table->string('hero_btn2_url')->nullable();

            // Stats Metrics Counter
            $table->boolean('stats_enabled')->default(true);
            $table->string('stat1_value')->nullable();
            $table->string('stat1_label')->nullable();
            $table->string('stat2_value')->nullable();
            $table->string('stat2_label')->nullable();
            $table->string('stat3_value')->nullable();
            $table->string('stat3_label')->nullable();
            $table->string('stat4_value')->nullable();
            $table->string('stat4_label')->nullable();

            // Leadership / Principal Section
            $table->boolean('principal_section_enabled')->default(true);
            $table->string('principal_section_title')->nullable();
            $table->text('principal_section_subtitle')->nullable();

            // Single Academic Course Showcase (B.Sc. Nursing)
            $table->boolean('course_section_enabled')->default(true);
            $table->string('course_section_title')->nullable();
            $table->text('course_section_subtitle')->nullable();
            $table->string('course_image')->nullable();

            // Affiliated Practical Posting Partners Section
            $table->boolean('partners_section_enabled')->default(true);
            $table->string('partners_title')->nullable();
            $table->text('partners_subtitle')->nullable();

            // Notice Board & Announcements Section
            $table->boolean('notices_section_enabled')->default(true);
            $table->string('notices_title')->nullable();
            $table->text('notices_subtitle')->nullable();

            // Campus Features / Why Choose Us
            $table->boolean('why_choose_enabled')->default(true);
            $table->string('why_choose_title')->nullable();
            $table->text('why_choose_subtitle')->nullable();

            // Testimonials Section
            $table->boolean('testimonials_enabled')->default(true);
            $table->string('testimonials_title')->nullable();
            $table->text('testimonials_subtitle')->nullable();

            // Quick Inquiry & CTA Section
            $table->boolean('inquiry_enabled')->default(true);
            $table->string('inquiry_title')->nullable();
            $table->text('inquiry_subtitle')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};

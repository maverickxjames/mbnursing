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
        Schema::create('course_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Bachelor of Science in Nursing (B.Sc. Nursing)');
            $table->string('badge_text')->default('Approved 4-Year Degree Programme');
            $table->text('subheading')->nullable();
            $table->string('duration')->default('4 Years');
            $table->string('intake_seats')->default('60 Seats');
            $table->string('affiliation')->default('RUHS, Jaipur');
            $table->string('approvals')->default('INC & RNC');
            
            // Overview section
            $table->string('overview_title')->nullable();
            $table->text('overview_p1')->nullable();
            $table->text('overview_p2')->nullable();
            
            // Official INC Eligibility Criteria
            $table->text('inc_eligibility_p1')->nullable();
            $table->text('inc_eligibility_p2')->nullable();
            $table->text('inc_eligibility_p3')->nullable();
            $table->text('inc_eligibility_p4')->nullable();
            $table->text('inc_eligibility_p5')->nullable();
            $table->text('inc_regulatory_note')->nullable();
            
            $table->string('brochure_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_settings');
    }
};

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
        Schema::create('clinical_settings', function (Blueprint $table) {
            $table->id();
            $table->string('header_title')->default('Clinical Postings & Hospital Affiliations');
            $table->text('header_subtitle')->nullable();
            
            // MOU & mandate section
            $table->string('mou_tagline')->default('MOU & Legal Mandate');
            $table->string('mou_title')->default('Clinical Training Alliances');
            $table->text('mou_p1')->nullable();
            $table->text('mou_p2')->nullable();
            $table->text('mou_mandate_text')->nullable();

            // Highlights
            $table->string('highlights_title')->default('Key Highlights');
            $table->text('highlights')->nullable();

            // Partners title
            $table->string('partners_title')->default('Affiliated Clinical Postings Partners');

            // Rotations title
            $table->string('rotations_title')->default('Clinical Rotation Posting Structure');

            $table->timestamps();
        });

        Schema::create('clinical_rotations', function (Blueprint $table) {
            $table->id();
            $table->string('year_title'); // e.g. Year 1
            $table->string('ward_specialization'); // e.g. General Medical / Surgical Wards
            $table->text('learning_objectives');
            $table->string('hours_required')->default('450 Hours');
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
        Schema::dropIfExists('clinical_rotations');
        Schema::dropIfExists('clinical_settings');
    }
};


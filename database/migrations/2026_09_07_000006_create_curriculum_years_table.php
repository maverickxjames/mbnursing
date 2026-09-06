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
        Schema::create('curriculum_years', function (Blueprint $table) {
            $table->id();
            $table->integer('year_number');
            $table->string('year_title');
            $table->string('badge')->nullable();
            $table->text('subjects'); // newline-separated or JSON list of subjects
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
        Schema::dropIfExists('curriculum_years');
    }
};

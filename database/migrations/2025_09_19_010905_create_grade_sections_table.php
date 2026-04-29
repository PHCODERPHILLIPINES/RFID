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
        Schema::create('grade_sections', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('grade_id')->constrained('grades', 'id')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections', 'id')->cascadeOnDelete();
            $table->string('description')->nullable();

            $table->unique(['grade_id', 'section_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_sections');
    }
};

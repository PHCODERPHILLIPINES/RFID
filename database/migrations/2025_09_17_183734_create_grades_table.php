<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'grades' table to store academic grade levels.
 *
 * This table is used to categorize students and courses by their
 * corresponding grade levels.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `grades` table with a unique name column.
     */
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `grades` table.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
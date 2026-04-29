<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'school_years' table to manage academic years.
 *
 * This migration uses a nullable unique constraint on the `is_current` column
 * to enforce that only one school year can be designated as current at a time,
 * while allowing for an unlimited number of non-current years.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `school_years` table with a unique `name` and a nullable
     * `is_current` flag with a unique constraint.
     */
    public function up(): void
    {
        Schema::create('school_years', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_current')->unique()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `school_years` table.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_years');
    }
};
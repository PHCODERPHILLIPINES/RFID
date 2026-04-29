<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'sections' table to store academic sections.
 *
 * This table defines the different sections or groups within a school
 * year for various grade levels.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `sections` table with a unique name column.
     */
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `sections` table.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
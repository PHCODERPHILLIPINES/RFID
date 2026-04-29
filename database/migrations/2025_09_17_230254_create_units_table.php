<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'units' table to store academic subjects or units.
 *
 * This table defines the different academic units offered by the school.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `units` table with a unique name column.
     */
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `units` table.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
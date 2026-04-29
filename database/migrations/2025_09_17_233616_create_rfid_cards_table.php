<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'rfid_cards' table to store RFID card information.
 *
 * This table holds a unique RFID card code and its active status, which will
 * be linked to a user profile later.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `rfid_cards` table with a unique code column.
     */
    public function up(): void
    {
        Schema::create('rfid_cards', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `rfid_cards` table.
     */
    public function down(): void
    {
        Schema::dropIfExists('rfid_cards');
    }
};
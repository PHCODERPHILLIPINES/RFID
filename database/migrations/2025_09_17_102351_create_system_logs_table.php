<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'system_logs' table for auditing user actions.
 *
 * This table records all user-related actions, including the type of action,
 * and the before/after state of the data in JSON format.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `system_logs` table with a nullable foreign key to the `users` table.
     */
    public function up(): void
    {
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->string('action');
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `system_logs` table.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};
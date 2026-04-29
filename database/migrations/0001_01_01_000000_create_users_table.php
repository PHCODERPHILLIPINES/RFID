<?php

use App\Enums\RoleEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'users' and 'sessions' tables for authentication and user management.
 *
 * This migration establishes the core authentication schema, including a
 * unique-nullable boolean column to enforce a single super admin.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the `users` table with a unique username, an enum role, and a
     * unique nullable boolean flag to enforce a single super admin account.
     * Also creates the `sessions` table for Laravel's session driver.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', array_column(RoleEnum::cases(), 'value'));
            $table->boolean('is_super_admin')->unique()->nullable()->default(null);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the `users` and `sessions` tables.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};
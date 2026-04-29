<?php

use App\Enums\ProfileTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the 'profiles' table to store user profile information.
 *
 * This migration establishes the schema for user profiles, including a
 * foreign key to the 'users' table and an enum for profile types,
 * ensuring data integrity at the database level.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the 'profiles' table with columns for personal details,
     * profile type (enum), and user association.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('profile_type', array_column(ProfileTypeEnum::cases(), 'value'));

            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');

            $table->boolean('is_within_premises')->default(false);

            $table->string('profile_picture_path')->nullable();
            $table->string('profile_picture_thumb_path')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the 'profiles' table if it exists.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
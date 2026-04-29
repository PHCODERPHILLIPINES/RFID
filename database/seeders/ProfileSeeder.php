<?php

namespace Database\Seeders;

use App\Enums\ProfileTypeEnum;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds the 'profiles' table with a super admin profile and sample data.
 *
 * This seeder ensures that a core set of profiles, including the super
 * admin's, and various sample profiles for testing are created.
 */
class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create the SuperAdmin's profile and associate it with the existing User
        Profile::factory()->create([
            'user_id' => 1, // Assuming User with ID 1 is the SuperAdmin
            'profile_type' => ProfileTypeEnum::EMPLOYEE,
            'first_name' => 'Ken Nicolai',
            'middle_name' => 'De Vera',
            'last_name' => 'Flores',
            'is_within_premises' => false,
        ]);

        // Seed sample data for development and testing
        if (app()->environment('local') || app()->environment('staging')) {
            // 10 random profiles without users
            Profile::factory()->count(10)->create();

            // 10 random profiles with associated users
            Profile::factory()->count(10)->withUser()->create();
        }
    }
}
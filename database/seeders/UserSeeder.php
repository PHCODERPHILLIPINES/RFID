<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the 'users' table with a default super admin account.
 *
 * This is the foundational seeder for the application's authentication system,
 * creating the primary super admin user.
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        User::factory()->superAdmin()->create([
            'username' => 'SuperAdmin',
            'password' => 'password',
        ]);

        if (app()->environment('local') || app()->environment('staging')) {
            // Seed 5 regular users
            User::factory()->count(5)->create();
        }
    }
}
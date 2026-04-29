<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * The primary seeder class for the application.
 *
 * This class orchestrates the seeding of all necessary database tables
 * by calling individual seeder classes in the correct order.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProfileSeeder::class,
            GradeSeeder::class,
            SectionSeeder::class,
            UnitSeeder::class,
            SchoolYearSeeder::class,
            RFIDCardSeeder::class,
            // SystemLogSeeder::class, // The SystemLogSeeder depends on users already existing
            GradeSectionSeeder::class,
        ]);
    }
}
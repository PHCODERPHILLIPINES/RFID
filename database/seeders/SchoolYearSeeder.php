<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolYear;

/**
 * Seeds the 'school_years' table with predefined academic years.
 *
 * This seeder ensures that at least one school year exists, with a designated
 * current school year, for the initial setup of the application.
 */
class SchoolYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates or updates the primary school years, with one designated as
     * the current school year for the application.
     *
     * @return void
     */
    public function run(): void
    {
        // The current school year
        SchoolYear::updateOrCreate(
            ['name' => 'SY 2025-2026'],
            [
                'description' => 'School year starting August 2025 and ending May 2026.',
                'is_current' => true,
            ]
        );

        // A future school year, with a null `is_current` flag
        SchoolYear::updateOrCreate(
            ['name' => 'SY 2026-2027'],
            [
                'description' => 'School year starting August 2026 and ending May 2027.',
                'is_current' => null,
            ]
        );
    }
}
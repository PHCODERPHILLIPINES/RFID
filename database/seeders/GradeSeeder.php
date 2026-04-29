<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

/**
 * Seeds the 'grades' table with predefined academic grade levels.
 *
 * This ensures that a foundational set of grade levels (e.g., 7-12)
 * is available in the database for initial setup.
 */
class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $grades = [7, 8, 9, 10, 11, 12];

        foreach ($grades as $name) {
            Grade::firstOrCreate(['name' => $name]);
        }
    }
}
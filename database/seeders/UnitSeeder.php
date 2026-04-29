<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

/**
 * Seeds the 'units' table with a predefined set of academic units.
 *
 * This ensures that a base list of academic units is available for initial setup.
 */
class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $units = [
            ['name' => 'English Unit', 'description' => 'English language & literature'],
            ['name' => 'Computer Science Unit', 'description' => 'Programming, CS, and ICT'],
            ['name' => 'Mathematics Unit', 'description' => 'Algebra, geometry, calculus'],
            ['name' => 'Science Unit', 'description' => 'Integrated/general science'],
            ['name' => 'Biology Unit', 'description' => 'Life sciences'],
            ['name' => 'Chemistry Unit', 'description' => 'Chemical sciences'],
            ['name' => 'Physics Unit', 'description' => 'Physical sciences'],
            ['name' => 'Social Studies Unit', 'description' => 'History, civics, geography'],
            ['name' => 'Arts Unit', 'description' => 'Visual arts & design'],
            ['name' => 'Music Unit', 'description' => 'Music education'],
            ['name' => 'Physical Education Unit', 'description' => 'PE & Health'],
            ['name' => 'Guidance & Counseling Unit', 'description' => 'Student services'],
            ['name' => 'Library & Media Unit', 'description' => 'Library and media center'],
            ['name' => 'ICT Support Unit', 'description' => 'IT operations & support'],
        ];

        foreach ($units as $u) {
            Unit::updateOrCreate(
                ['name' => $u['name']],
                ['description' => $u['description']]
            );
        }
    }
}
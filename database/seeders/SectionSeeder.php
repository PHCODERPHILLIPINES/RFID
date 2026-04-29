<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

/**
 * Seeds the 'sections' table with a predefined set of academic sections.
 *
 * This ensures that a base list of sections is available for initial setup.
 */
class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $sections = [
            'Diamond', 'Jade', 'Ruby',
            'Adelfa', 'Camia', 'Sampaguita',
            'Beryllium', 'Helium', 'Lithium',
            'Gluon', 'Graviton', 'Photon',
            'A', 'B', 'C',
        ];

        foreach ($sections as $name) {
            Section::firstOrCreate(['name' => $name]);
        }
    }
}
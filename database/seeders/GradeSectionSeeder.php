<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Section;
use App\Models\GradeSection;
use Illuminate\Database\Seeder;

class GradeSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mapping = [
            7 => ['Diamond', 'Jade', 'Ruby'],
            8 => ['Adelfa', 'Camia', 'Sampaguita'],
            9 => ['Beryllium', 'Helium', 'Lithium'],
            10 => ['Gluon', 'Graviton', 'Photon'],
            11 => ['A', 'B', 'C'],
            12 => ['A', 'B', 'C'],
        ];

        foreach ($mapping as $gradeLevel => $sections) {
            $grade = Grade::where('name', $gradeLevel)->first();
            if (!$grade) continue;

            foreach ($sections as $sectionName) {
                $section = Section::where('name', $sectionName)->first();
                if (!$section) continue;

                GradeSection::firstOrCreate([
                    'grade_id' => $grade->id,
                    'section_id' => $section->id,
                ]);
            }
        }
    }
}

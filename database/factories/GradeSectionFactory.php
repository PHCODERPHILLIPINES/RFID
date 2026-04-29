<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Section;
use App\Models\GradeSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GradeSection>
 */
class GradeSectionFactory extends Factory
{
    protected $model = GradeSection::class;

    /** @var array<int,array{g:int,s:int}>|null */
    protected static ?array $availablePairs = null;

    public function definition(): array
    {
        // Ensure we have some Grades/Sections to work with
        if (!Grade::exists()) {
            Grade::factory()->count(5)->create();
        }
        if (!Section::exists()) {
            Section::factory()->count(5)->create();
        }

        [$gradeId, $sectionId] = static::nextUniquePair();

        return [
            'grade_id'    => $gradeId,
            'section_id'  => $sectionId,
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Pop the next unused (grade, section) pair.
     * @return array{0:int,1:int}
     */
    protected static function nextUniquePair(): array
    {
        if (static::$availablePairs === null) {
            static::computeAvailablePairs();
        }

        if (empty(static::$availablePairs)) {
            throw new \RuntimeException('No unique Grade–Section pairs left to create.');
        }

        $pair = array_pop(static::$availablePairs); // pop for O(1)
        return [$pair['g'], $pair['s']];
    }

    /**
     * Build the pool of unused pairs once per PHP process.
     */
    protected static function computeAvailablePairs(): void
    {
        $gradeIds   = Grade::pluck('id')->all();
        $sectionIds = Section::pluck('id')->all();

        // All possible pairs
        $pairs = [];
        foreach ($gradeIds as $g) {
            foreach ($sectionIds as $s) {
                $pairs["$g:$s"] = ['g' => $g, 's' => $s];
            }
        }

        // Remove already-existing pairs in DB
        GradeSection::query()
            ->select(['grade_id', 'section_id'])
            ->get()
            ->each(function ($row) use (&$pairs) {
                unset($pairs["{$row->grade_id}:{$row->section_id}"]);
            });

        // Randomize creation order
        $pairs = array_values($pairs);
        shuffle($pairs);

        static::$availablePairs = $pairs;
    }
}

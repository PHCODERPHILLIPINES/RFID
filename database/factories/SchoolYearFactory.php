<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SchoolYear;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SchoolYear>
 */
class SchoolYearFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = $this->faker->numberBetween(2018, 2030);
        $endYear = $startYear + 1;

        return [
            'name' => "SY {$startYear}-{$endYear}",
            'description' => $this->faker->sentence(),
            'is_current' => false,
        ];
    }

    /**
     * Indicate that this is the current school year.
     */
    public function isCurrent(): static
    {
        return $this->state(fn () => ['is_current' => true]);
    }
}
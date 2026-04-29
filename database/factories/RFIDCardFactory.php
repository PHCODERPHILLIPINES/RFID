<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\RFIDCard;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RFIDCard>
 */
class RFIDCardFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = RFIDCard::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => $this->faker->unique()->numerify('##########'),
            'is_active' => false,
        ];
    }

    /**
     * Indicate that the RFID card is active.
     */
    public function active(): static
    {
        return $this->state(fn () => ['is_active' => true]);
    }

    /**
     * Indicate that the RFID card is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    /**
     * Provide a specific, 10-digit code.
     */
    public function withCode(string $code): static
    {
        return $this->state(fn () => ['code' => $code]);
    }
}
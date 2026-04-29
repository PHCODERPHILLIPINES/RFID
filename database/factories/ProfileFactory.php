<?php

namespace Database\Factories;

use App\Enums\ProfileTypeEnum;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'profile_type' => $this->faker->randomElement(ProfileTypeEnum::cases()),
            'first_name' => $this->faker->firstName(),
            'middle_name' => $this->faker->optional()->lastName(),
            'last_name' => $this->faker->lastName(),
            'is_within_premises' => $this->faker->boolean,
            'profile_picture_path' => null,
            'profile_picture_thumb_path' => null,
        ];
    }
    
    /**
     * Indicate that the profile belongs to a user.
     */
    public function withUser(User|int|null $user = null): static
    {
        return $this->state(fn () => [
            'user_id' => $user instanceof User ? $user->id : $user ?? User::factory(),
        ]);
    }

    /**
     * Indicate that the profile is for a student.
     */
    public function student(): static
    {
        return $this->state(fn () => ['profile_type' => ProfileTypeEnum::STUDENT]);
    }

    /**
     * Indicate that the profile is for an employee.
     */
    public function employee(): static
    {
        return $this->state(fn () => ['profile_type' => ProfileTypeEnum::EMPLOYEE]);
    }
}
<?php

namespace Database\Factories;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nonAdminRoles = collect(RoleEnum::cases())
            ->filter(fn ($role) => $role !== RoleEnum::SUPER_ADMIN)
            ->all();

        return [
            'username' => fake()->unique()->userName(),
            'password' => 'password',
            'role' => $this->faker->randomElement($nonAdminRoles),
            'is_super_admin' => null, // Default to null for regular users
        ];
    }

    /**
     * Indicate that the user has a super admin role.
     */
    public function superAdmin(): static
    {
        return $this->state(fn () => [
            'role' => RoleEnum::SUPER_ADMIN,
            'is_super_admin' => true,
        ]);
    }

    /**
     * Indicate that the user has a specific role.
     */
    public function withRole(RoleEnum $role): static
    {
        return $this->state(fn () => [
            'role' => $role,
        ]);
    }
}
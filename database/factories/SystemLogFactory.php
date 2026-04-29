<?php

namespace Database\Factories;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SystemLog>
 */
class SystemLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $action = $this->faker->randomElement(['login', 'logout', 'create_user', 'update_profile']);

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'action' => $action,
            'old_data' => ($action === 'logout') ? ['status' => 'User Logged Out'] : null,
            'new_data' => ($action === 'login') ? ['status' => 'User Logged In'] : null,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
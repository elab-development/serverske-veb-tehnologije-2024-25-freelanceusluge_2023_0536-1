<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => User::factory()->state(['role' => 'client']),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'budget' => fake()->randomFloat(2, 100, 2000),
            'status' => fake()->randomElement(['open', 'in_progress', 'completed']),
            'deadline' => fake()->dateTimeBetween('now', '+2 months'),
        ];
    }
}
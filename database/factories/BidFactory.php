<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BidFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'freelancer_id' => User::factory()->state(['role' => 'freelancer']),
            'proposed_price' => fake()->randomFloat(2, 80, 1800),
            'proposed_deadline' => fake()->dateTimeBetween('now', '+2 months'),
            'message' => fake()->sentence(10),
            'status' => fake()->randomElement(['pending', 'accepted', 'rejected']),
        ];
    }
}
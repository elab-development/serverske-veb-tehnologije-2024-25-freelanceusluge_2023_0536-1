<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bio' => fake()->paragraph(),
            'github_link' => 'https://github.com/' . fake()->userName(),
            'hourly_rate' => fake()->randomFloat(2, 10, 60),
        ];
    }
}
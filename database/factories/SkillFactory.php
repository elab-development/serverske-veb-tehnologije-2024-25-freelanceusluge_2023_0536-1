<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'React', 'Laravel', 'Vue', 'PHP', 'JavaScript', 'Figma',
                'WordPress', 'Node.js', 'Python', 'Django', 'MySQL', 'Docker',
            ]),
        ];
    }
}
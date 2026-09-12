<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $skills = Skill::factory()->count(10)->create();

        $clients = User::factory()->count(5)->state(['role' => 'client'])->create();

        $projects = collect();
        $clients->each(function ($client) use (&$projects) {
            $clientProjects = Project::factory()
                ->count(rand(1, 3))
                ->state(['client_id' => $client->id])
                ->create();
            $projects = $projects->merge($clientProjects);
        });

        $freelancers = User::factory()->count(8)->state(['role' => 'freelancer'])->create();

        $freelancers->each(function ($freelancer) use ($skills, $projects) {
            $profile = Profile::factory()->create(['user_id' => $freelancer->id]);
            $profile->skills()->attach(
                $skills->random(rand(2, 5))->pluck('id')->toArray()
            );

            $projects->random(min(rand(1, 3), $projects->count()))->each(function ($project) use ($freelancer) {
                Bid::factory()->create([
                    'project_id' => $project->id,
                    'freelancer_id' => $freelancer->id,
                ]);
            });
        });
    }
}
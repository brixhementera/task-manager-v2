<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = collect([
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
                'phone' => '0501234567',
            ]),
            User::factory()->create(),
            User::factory()->create(),
        ]);

        $tags = Tag::factory()->count(6)->create();

        $projects = collect();

        for ($i = 0; $i < 5; $i++) {
            $projects->push(
                Project::factory()->create([
                    'user_id' => $users->random()->id,
                ])
            );
        }

        foreach ($projects as $project) {
            for ($i = 0; $i < 6; $i++) {
                $task = Task::factory()->create([
                    'project_id' => $project->id,
                    'assigned_to' => $users->random()->id,
                ]);

                $task->tags()->attach(
                    $tags->random(rand(1, 3))->modelKeys()
                );
            }
        }
    }
}

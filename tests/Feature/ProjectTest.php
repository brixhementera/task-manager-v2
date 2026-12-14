<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_their_projects(): void
    {
        $user = User::factory()->create();

        Project::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->get(route('projects.index'));

        $response->assertOk();
    }

    public function test_user_cannot_view_another_users_project(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($anotherUser)
            ->get(route('projects.show', $project));

        $response->assertForbidden();
    }

    public function test_authenticated_user_can_create_a_project(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('projects.store'), [
                'name' => 'Interview Test Project',
                'description' => 'Testing project creation.',
                'deadline' => '2027-01-30',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'name' => 'Interview Test Project',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_update_another_users_project(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($anotherUser)
            ->put(route('projects.update', $project), [
                'name' => 'Unauthorized Update',
                'description' => 'This should not be saved.',
                'deadline' => '2027-01-30',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
            'name' => 'Unauthorized Update',
        ]);
    }
}

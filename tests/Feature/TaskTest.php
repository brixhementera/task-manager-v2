<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_owner_can_view_all_project_tasks(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        Task::factory()->count(2)->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        $response = $this->actingAs($owner)
            ->get(route('projects.tasks.index', $project));

        $response->assertOk();
        $response->assertViewHas('tasks', function ($tasks) {
            return $tasks->total() === 2;
        });
    }

    public function test_assigned_user_can_only_view_their_own_tasks(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $anotherUser = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $assignedTask = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'title' => 'My Assigned Task',
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $anotherUser->id,
            'title' => 'Another User Task',
        ]);

        $response = $this->actingAs($assignee)
            ->get(route('projects.tasks.index', $project));

        $response->assertOk();
        $response->assertSee('My Assigned Task');
        $response->assertDontSee('Another User Task');
    }

    public function test_unassigned_user_cannot_view_project_tasks(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $unrelatedUser = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        $response = $this->actingAs($unrelatedUser)
            ->get(route('projects.tasks.index', $project));

        $response->assertForbidden();
    }

    public function test_assigned_user_can_update_task_status(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'status' => 'todo',
        ]);

        $response = $this->actingAs($assignee)
            ->patch(route('projects.tasks.update', [$project, $task]), [
                'status' => 'done',
            ]);

        $response->assertRedirect(route('projects.tasks.index', $project));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'done',
        ]);
    }

    public function test_assigned_user_cannot_change_other_task_fields(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'title' => 'Original Task Title',
            'status' => 'todo',
        ]);

        $response = $this->actingAs($assignee)
            ->patch(route('projects.tasks.update', [$project, $task]), [
                'title' => 'Unauthorized Changed Title',
                'status' => 'done',
                'priority' => 'high',
            ]);

        $response->assertRedirect(route('projects.tasks.index', $project));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original Task Title',
            'status' => 'done',
            'priority' => $task->priority,
        ]);
    }

    public function test_project_owner_can_create_a_task(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($owner)
            ->post(route('projects.tasks.store', $project), [
                'title' => 'New Test Task',
                'description' => 'Testing task creation.',
                'assigned_to' => $assignee->id,
                'status' => 'todo',
                'priority' => 'high',
                'due_date' => '2027-01-30',
            ]);

        $response->assertRedirect(route('projects.tasks.index', $project));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'title' => 'New Test Task',
        ]);
    }

    public function test_assigned_user_cannot_delete_a_task(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        $response = $this->actingAs($assignee)
            ->delete(route('projects.tasks.destroy', [$project, $task]));

        $response->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'deleted_at' => null,
        ]);
    }

    public function test_project_owner_can_soft_delete_a_task(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();

        $project = Project::factory()->create([
            'user_id' => $owner->id,
        ]);

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        $response = $this->actingAs($owner)
            ->delete(route('projects.tasks.destroy', [$project, $task]));

        $response->assertRedirect(route('projects.tasks.index', $project));

        $this->assertSoftDeleted('tasks', [
            'id' => $task->id,
        ]);
    }
}

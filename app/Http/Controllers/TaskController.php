<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project): View
    {
        Gate::authorize('viewAny', [Task::class, $project]);

        $query = $project->tasks()
            ->with(['assignee', 'tags']);

        // Assigned users can only see their own tasks.
        // Project owners can see every task.
        if (Auth::id() !== $project->user_id) {
            $query->where('assigned_to', Auth::id());
        }

        $tasks = $query
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('project', 'tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project): View
    {
        Gate::authorize('create', [Task::class, $project]);

        $users = User::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('tasks.create', compact('project', 'users', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('create', [Task::class, $project]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $task = $project->tasks()->create($validated);

        $task->tags()->sync($tagIds);

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project, Task $task): View
    {
        $this->ensureTaskBelongsToProject($project, $task);

        Gate::authorize('view', $task);

        $task->load(['assignee', 'tags']);

        return view('tasks.show', compact('project', 'task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, Task $task): View
    {
        $this->ensureTaskBelongsToProject($project, $task);

        Gate::authorize('update', $task);

        $task->load('tags');

        $users = collect();
        $tags = collect();

        if (Auth::id() === $project->user_id) {
            $users = User::orderBy('name')->get();
            $tags = Tag::orderBy('name')->get();
        }

        return view('tasks.edit', compact('project', 'task', 'users', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToProject($project, $task);

        Gate::authorize('update', $task);

        // Assigned users may only update the task status.
        if (Auth::id() === $task->assigned_to && Auth::id() !== $task->project->user_id) {
            $validated = $request->validate([
                'status' => ['required', 'in:todo,in_progress,done'],
            ]);

            $task->update($validated);

            return redirect()
                ->route('projects.tasks.index', $project)
                ->with('success', 'Task status updated successfully.');
        }

        // Project owners may update all task fields.
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $task->update($validated);
        $task->tags()->sync($tagIds);

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Update only the status of the specified task.
     */
    public function updateStatus(Request $request, Project $project, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToProject($project, $task);

        Gate::authorize('update', $task);

        $validated = $request->validate([
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $task->update($validated);

        return back()->with('success', 'Task status updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, Task $task): RedirectResponse
    {
        $this->ensureTaskBelongsToProject($project, $task);

        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task deleted successfully.');
    }

    private function ensureTaskBelongsToProject(Project $project, Task $task): void
    {
        abort_unless($task->project_id === $project->id, 404);
    }
}

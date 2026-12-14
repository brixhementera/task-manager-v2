<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;

use App\Models\Project;
use App\Models\Task;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    $tasksQuery = Task::query()
        ->where(function ($query) use ($user) {
            $query->where('assigned_to', $user->id)
                ->orWhereHas('project', function ($projectQuery) use ($user) {
                    $projectQuery->where('user_id', $user->id);
                });
        });

    $stats = [
        'projects' => Project::where('user_id', $user->id)->count(),
        'tasks' => (clone $tasksQuery)->count(),
        'completed' => (clone $tasksQuery)->where('status', 'done')->count(),
        'pending' => (clone $tasksQuery)->where('status', '!=', 'done')->count(),
    ];

    $recentProjects = Project::where('user_id', $user->id)
        ->withCount('tasks')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact('stats', 'recentProjects'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class);
    Route::resource('projects.tasks', TaskController::class);
});

require __DIR__.'/auth.php';

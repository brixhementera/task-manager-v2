<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-1.5 rounded-md text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                All projects
            </a>

            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <h1 class="break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        {{ $project->name }}
                    </h1>

                    <p class="mt-2 max-w-3xl text-sm text-slate-500">
                        {{ $project->description ?: 'No description provided.' }}
                    </p>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:shrink-0 sm:flex-row sm:flex-wrap sm:items-center">
                    <a href="{{ route('projects.edit', $project) }}"
                       class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 sm:w-auto">
                        Edit project
                    </a>

                    <a href="{{ route('projects.tasks.index', $project) }}"
                       class="inline-flex w-full items-center justify-center rounded-xl bg-signalIndigo px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 sm:w-auto">
                        View tasks
                    </a>
                </div>
            </div>

            @php
                $remainingTasks = max(0, $project->tasks_count - $project->done_tasks_count);
                $deadlineIsOverdue = $project->deadline && $remainingTasks > 0 && $project->deadline->isPast();
                $deadlineIsToday = $project->deadline && $remainingTasks > 0 && $project->deadline->isToday();
            @endphp

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="rounded-2xl border p-6 shadow-sm {{ $deadlineIsOverdue ? 'border-danger-200 bg-danger-50' : ($deadlineIsToday ? 'border-warning-200 bg-warning-50' : 'border-slate-200 bg-white') }}">
                    <p class="text-sm font-medium {{ $deadlineIsOverdue ? 'text-danger-600' : ($deadlineIsToday ? 'text-warning-600' : 'text-slate-500') }}">Deadline</p>
                    <div class="mt-2">
                        <x-due-date :date="$project->deadline" />
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total tasks</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $project->tasks_count }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Completed</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-700">
                        {{ $project->done_tasks_count }}
                        <span class="text-lg font-semibold text-slate-500">/ {{ $project->tasks_count }}</span>
                    </p>

                    <div class="mt-3">
                        <x-progress-meter
                            :done="$project->done_tasks_count"
                            :total="$project->tasks_count"
                            :label="$project->name.' progress'"
                        />
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-4 py-5 sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Recent tasks</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            The five most recently created tasks in this project.
                        </p>
                    </div>

                    <a href="{{ route('projects.tasks.index', $project) }}"
                       class="rounded-md text-sm font-semibold text-signalIndigo transition hover:text-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                        View all tasks <span aria-hidden="true" class="ml-1">&rarr;</span>
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($recentTasks as $task)
                        <div class="flex flex-col justify-between gap-3 px-4 py-5 transition hover:bg-slate-50 sm:px-6 sm:flex-row sm:items-center">
                            <div class="min-w-0">
                                <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                   class="rounded-md font-semibold text-slate-900 transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                    {{ $task->title }}
                                </a>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $task->assignee?->name ? 'Assigned to '.$task->assignee->name : 'Unassigned' }}
                                </p>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-3">
                                <x-status-badge :status="$task->status" />
                                <x-priority-badge :priority="$task->priority" />
                                <x-due-date :date="$task->due_date" :status="$task->status" />
                            </div>
                        </div>
                    @empty
                        <x-empty-state
                            title="No tasks yet"
                            description="Create the first task for this project."
                        >
                            <x-slot name="icon">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </x-slot>

                            <x-slot name="action">
                                <a href="{{ route('projects.tasks.create', $project) }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-signalIndigo px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                    Create task
                                </a>
                            </x-slot>
                        </x-empty-state>
                    @endforelse
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <form method="POST"
                      action="{{ route('projects.destroy', $project) }}"
                      onsubmit="return confirm('Delete this project and all of its tasks? This cannot be undone.');">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="rounded-md px-2 py-1.5 text-sm font-medium text-red-600 transition hover:text-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                        Delete project
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

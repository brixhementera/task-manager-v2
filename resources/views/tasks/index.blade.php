<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @php
                $isProjectOwner = auth()->id() === $project->user_id;
            @endphp

            <a href="{{ $isProjectOwner ? route('projects.show', $project) : route('tasks.assigned') }}"
               class="inline-flex items-center gap-1.5 rounded-md text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                {{ $isProjectOwner ? 'Back to project' : 'Back to my tasks' }}
            </a>

            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            Tasks
                        </h1>

                        <span class="inline-flex items-center rounded-full bg-white px-2.5 py-1 text-xs font-semibold tabular-nums text-slate-500 ring-1 ring-inset ring-slate-200">
                            {{ $tasks->total() }}<span class="sr-only"> {{ Str::plural('task', $tasks->total()) }}</span>
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Project:
                        @if ($isProjectOwner)
                            <a href="{{ route('projects.show', $project) }}"
                               class="rounded-md font-semibold text-slate-700 transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                {{ $project->name }}
                            </a>
                        @else
                            <span class="font-semibold text-slate-700">{{ $project->name }}</span>
                        @endif
                    </p>
                </div>

                @if ($isProjectOwner)
                    <a href="{{ route('projects.tasks.create', $project) }}"
                       class="inline-flex w-full items-center justify-center rounded-xl bg-signalIndigo px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 sm:w-auto sm:shrink-0">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New task
                    </a>
                @endif
            </div>

            <div class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="divide-y divide-slate-100">
                    @forelse ($tasks as $task)
                        <div class="flex flex-col justify-between gap-4 px-4 py-5 transition hover:bg-slate-50 sm:px-6 lg:flex-row lg:items-start">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                       class="rounded-md font-semibold text-slate-900 transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                        {{ $task->title }}
                                    </a>

                                    <x-priority-badge :priority="$task->priority" />
                                </div>

                                <p class="mt-1 line-clamp-2 text-sm text-slate-500">
                                    {{ $task->description ?: 'No description provided.' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">
                                    <x-due-date :date="$task->due_date" :status="$task->status" />

                                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600">
                                            {{ $task->assignee ? Str::upper(Str::substr($task->assignee->name, 0, 1)) : '—' }}
                                        </span>
                                        {{ $task->assignee?->name ?? 'Unassigned' }}
                                    </span>
                                </div>

                                @if ($task->tags->isNotEmpty())
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach ($task->tags as $tag)
                                            <x-tag-chip :name="$tag->name" />
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="flex w-full shrink-0 flex-wrap items-center gap-3 sm:w-auto">
@php
                                    $statusControl = match ($task->status) {
                                        'done' => 'border-success-200 bg-success-50 text-success',
                                        'in_progress' => 'border-info-200 bg-info-50 text-info',
                                        default => 'border-inkMuted-200 bg-inkMuted-50 text-inkMuted',
                                    };
@endphp

                                <form method="POST"
                                      action="{{ route('projects.tasks.status', [$project, $task]) }}"
                                      class="w-full sm:w-auto">
                                    @csrf
                                    @method('PATCH')

                                    <label for="status-{{ $task->id }}" class="sr-only">
                                        Status for {{ $task->title }}
                                    </label>

                                    <select id="status-{{ $task->id }}"
                                            name="status"
                                            onchange="this.form.submit()"
                                            class="w-full rounded-full border py-1.5 pl-3 pr-8 text-xs font-semibold shadow-sm focus:border-signalIndigo-500 focus:ring-signalIndigo-500 sm:w-auto coarse:min-h-11 {{ $statusControl }}">
                                        <option value="todo" @selected($task->status === 'todo')>To do</option>
                                        <option value="in_progress" @selected($task->status === 'in_progress')>In progress</option>
                                        <option value="done" @selected($task->status === 'done')>Done</option>
                                    </select>
                                </form>

                                <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                   class="rounded-md text-sm font-semibold text-signalIndigo transition hover:text-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 coarse:inline-flex coarse:min-h-11 coarse:items-center">
                                    View <span aria-hidden="true" class="ml-1">&rarr;</span>
                                </a>

                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button type="button"
                                                aria-label="Actions for {{ $task->title }}"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 coarse:h-11 coarse:w-11">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('projects.tasks.edit', [$project, $task])">
                                            Edit task
                                        </x-dropdown-link>

                                        @if ($isProjectOwner)
                                            <form method="POST"
                                                  action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                                  onsubmit="return confirm('Delete this task? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 transition hover:bg-red-50 focus:bg-red-50 focus:outline-none coarse:py-3">
                                                    Delete task
                                                </button>
                                            </form>
                                        @endif
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        </div>
                    @empty
                        <x-empty-state
                            title="No tasks yet"
                            description="Tasks you create for this project will show up here."
                        >
                            <x-slot name="icon">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </x-slot>

                            @if ($isProjectOwner)
                                <x-slot name="action">
                                    <a href="{{ route('projects.tasks.create', $project) }}"
                                       class="inline-flex items-center justify-center rounded-xl bg-signalIndigo px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                        Create task
                                    </a>
                                </x-slot>
                            @endif
                        </x-empty-state>
                    @endforelse
                </div>

                @if ($tasks->hasPages())
                    <div class="border-t border-slate-100 px-4 py-4 sm:px-6">
                        {{ $tasks->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @php
                $isProjectOwner = auth()->id() === $project->user_id;
            @endphp

            <a href="{{ route('projects.tasks.index', $project) }}"
               class="inline-flex items-center gap-1.5 rounded-md text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to tasks
            </a>

            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <h1 class="break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        {{ $task->title }}
                    </h1>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$task->status" />
                        <x-priority-badge :priority="$task->priority" />
                        <x-due-date :date="$task->due_date" :status="$task->status" />
                    </div>
                </div>

                <div class="flex w-full flex-col gap-3 sm:w-auto sm:shrink-0 sm:flex-row sm:flex-wrap sm:items-center">
                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                       class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 sm:w-auto">
                        Edit task
                    </a>

                    @if ($isProjectOwner)
                        <form method="POST"
                              action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                              onsubmit="return confirm('Delete this task? This cannot be undone.');"
                              class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 sm:w-auto">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-3">
                <div class="lg:col-span-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-900">Description</h2>

                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">
                            {{ $task->description ?: 'No description provided.' }}
                        </p>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h2 class="text-lg font-bold text-slate-900">Tags</h2>

                            <div class="mt-3 flex flex-wrap gap-2">
                                @forelse ($task->tags as $tag)
                                    <x-tag-chip :name="$tag->name" />
                                @empty
                                    <p class="text-sm text-slate-500">No tags assigned.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Details</h2>

                    <dl class="mt-4 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-slate-500">Project</dt>
                            <dd class="min-w-0 break-words text-right text-sm font-medium text-slate-900">
                                @if ($isProjectOwner)
                                    <a href="{{ route('projects.show', $project) }}"
                                       class="rounded-md transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                        {{ $project->name }}
                                    </a>
                                @else
                                    {{ $project->name }}
                                @endif
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-slate-500">Assignee</dt>
                            <dd class="min-w-0 break-words text-right text-sm font-medium text-slate-900">
                                {{ $task->assignee?->name ?? 'Unassigned' }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-slate-500">Status</dt>
                            <dd><x-status-badge :status="$task->status" /></dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-slate-500">Priority</dt>
                            <dd><x-priority-badge :priority="$task->priority" /></dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-sm text-slate-500">Due date</dt>
                            <dd class="min-w-0 text-right">
                                <x-due-date :date="$task->due_date" :status="$task->status" />
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4 border-t border-slate-100 pt-4">
                            <dt class="text-sm text-slate-500">Created</dt>
                            <dd class="min-w-0 break-words text-right text-sm font-medium text-slate-900">
                                {{ $task->created_at?->format('M j, Y') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Welcome section --}}
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Welcome back, {{ auth()->user()->name }}!
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Here's what's happening with your projects today.
                    </p>
                </div>

                <a href="{{ route('projects.create') }}"
                   class="inline-flex w-full items-center justify-center rounded-xl bg-signalIndigo px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 sm:w-auto">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Project
                </a>
            </div>

            {{-- Statistics --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Projects --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">My Projects</p>
                        <div class="rounded-xl bg-signalIndigoSoft p-3 text-signalIndigo">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums text-slate-900">
                        {{ $stats['projects'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Projects you own</p>
                </div>

                {{-- Total Tasks --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Total Tasks</p>
                        <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums text-slate-900">
                        {{ $stats['tasks'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Tasks you can access</p>
                </div>

                {{-- Completed --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Completed</p>
                        <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums text-success">
                        {{ $stats['completed'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Marked as done</p>
                </div>

                {{-- Pending --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pending</p>
                        <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums {{ $stats['overdue'] > 0 ? 'text-danger' : 'text-warning' }}">
                        {{ $stats['pending'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        @if ($stats['overdue'] > 0)
                            <span class="font-semibold text-red-600">{{ $stats['overdue'] }} overdue</span>
                            <span aria-hidden="true">&middot;</span> open tasks
                        @else
                            Open tasks
                        @endif
                    </p>
                </div>
            </div>

            {{-- Recent projects --}}
            <div class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-4 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="min-w-0">
                        <h2 class="text-lg font-bold text-slate-900">
                            Recent Projects
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Your latest projects and their progress.
                        </p>
                    </div>

                    <a href="{{ route('projects.index') }}"
                       class="inline-flex items-center self-start rounded-md text-sm font-semibold text-signalIndigo transition hover:text-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                        View all projects <span aria-hidden="true" class="ml-1">&rarr;</span>
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($recentProjects as $project)
                        <div class="flex flex-col justify-between gap-4 px-4 py-5 transition hover:bg-slate-50 sm:px-6 sm:flex-row sm:items-center">
                            <div class="min-w-0">
                                <a href="{{ route('projects.show', $project) }}"
                                   class="rounded-md font-semibold text-slate-900 transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                    {{ $project->name }}
                                </a>

                                <p class="mt-1 truncate text-sm text-slate-500">
                                    {{ $project->description ?: 'No description provided.' }}
                                </p>

                                @if ($project->tasks_count > 0)
                                    <div class="mt-2 flex items-center gap-2">
                                        <div class="w-24 shrink-0">
                                            <x-progress-meter
                                                :done="$project->done_tasks_count"
                                                :total="$project->tasks_count"
                                                :label="$project->name.' progress'"
                                            />
                                        </div>

                                        <span class="text-xs font-medium tabular-nums {{ $project->done_tasks_count >= $project->tasks_count ? 'text-emerald-700' : 'text-slate-500' }}">
                                            {{ $project->done_tasks_count }}/{{ $project->tasks_count }} done
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex w-full shrink-0 items-center justify-between gap-4 sm:w-auto sm:justify-start">
                                <span class="rounded-full bg-signalIndigoSoft px-3 py-1 text-xs font-semibold tabular-nums text-signalIndigoDeep">
                                    {{ $project->tasks_count }}
                                    {{ Str::plural('task', $project->tasks_count) }}
                                </span>

                                <a href="{{ route('projects.show', $project) }}"
                                   class="inline-flex items-center rounded-md text-sm font-medium text-slate-500 transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 coarse:min-h-11">
                                    View <span aria-hidden="true" class="ml-1">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <x-empty-state
                            title="No projects yet"
                            description="Create your first project to get started."
                        >
                            <x-slot name="icon">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                </svg>
                            </x-slot>

                            <x-slot name="action">
                                <a href="{{ route('projects.create') }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-signalIndigo px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                    Create project
                                </a>
                            </x-slot>
                        </x-empty-state>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

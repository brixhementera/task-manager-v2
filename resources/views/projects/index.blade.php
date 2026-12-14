<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            Projects
                        </h1>

                        <span class="inline-flex items-center rounded-full bg-white px-2.5 py-1 text-xs font-semibold tabular-nums text-slate-500 ring-1 ring-inset ring-slate-200">
                            {{ $projects->total() }}<span class="sr-only"> {{ Str::plural('project', $projects->total()) }}</span>
                        </span>
                    </div>

                    <p class="mt-1 text-sm text-slate-500">
                        Everything you own, with task progress at a glance.
                    </p>
                </div>

                <a href="{{ route('projects.create') }}"
                   class="inline-flex w-full items-center justify-center rounded-xl bg-signalIndigo px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 sm:w-auto sm:shrink-0">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    New project
                </a>
            </div>

            <div class="mt-8 overflow-visible rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="divide-y divide-slate-100">
                    @forelse ($projects as $project)
                        <div class="flex flex-col justify-between gap-4 px-4 py-5 transition hover:bg-slate-50 sm:px-6 sm:flex-row sm:items-center">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('projects.show', $project) }}"
                                       class="rounded-md font-semibold text-slate-900 transition hover:text-signalIndigo focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                        {{ $project->name }}
                                    </a>

                                    <span class="rounded-full bg-signalIndigoSoft px-3 py-1 text-xs font-semibold text-signalIndigoDeep">
                                        {{ $project->tasks_count }}
                                        {{ Str::plural('task', $project->tasks_count) }}
                                    </span>
                                </div>

                                <p class="mt-1 truncate text-sm text-slate-500">
                                    {{ $project->description ?: 'No description provided.' }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 shrink-0">
                                            <x-progress-meter
                                                :done="$project->done_tasks_count"
                                                :total="$project->tasks_count"
                                                :label="$project->name.' progress'"
                                            />
                                        </div>

                                        <span class="text-sm font-medium {{ $project->tasks_count > 0 && $project->done_tasks_count >= $project->tasks_count ? 'text-emerald-700' : 'text-slate-500' }}">
                                            {{ $project->done_tasks_count }}/{{ $project->tasks_count }} done
                                        </span>
                                    </div>

                                    <x-due-date :date="$project->deadline" />
                                </div>
                            </div>

                            <div class="flex w-full shrink-0 items-center justify-between gap-3 sm:w-auto sm:justify-start">
                                <a href="{{ route('projects.show', $project) }}"
                                   class="inline-flex items-center rounded-md text-sm font-semibold text-signalIndigo transition hover:text-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 coarse:min-h-11">
                                    Open <span aria-hidden="true" class="ml-1">&rarr;</span>
                                </a>

                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button type="button"
                                                aria-label="Actions for {{ $project->name }}"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 coarse:h-11 coarse:w-11">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('projects.show', $project)">
                                            View project
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('projects.tasks.index', $project)">
                                            View tasks
                                        </x-dropdown-link>

                                        <x-dropdown-link :href="route('projects.edit', $project)">
                                            Edit project
                                        </x-dropdown-link>

                                        <form method="POST"
                                              action="{{ route('projects.destroy', $project) }}"
                                              onsubmit="return confirm('Delete \'{{ addslashes($project->name) }}\' and all of its tasks? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 transition hover:bg-red-50 focus:bg-red-50 focus:outline-none coarse:py-3">
                                                Delete project
                                            </button>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        </div>
                    @empty
                        <x-empty-state
                            title="No projects yet"
                            description="Create your first project to start organizing tasks."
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

                @if ($projects->hasPages())
                    <div class="border-t border-slate-100 px-4 py-4 sm:px-6">
                        {{ $projects->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

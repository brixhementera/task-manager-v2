<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My Projects') }}
            </h2>

            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                Create Project
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @forelse ($projects as $project)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-4 border-b border-gray-200 dark:border-gray-700 last:border-0">
                            <div>
                                <h3 class="text-lg font-semibold">
                                    {{ $project->name }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $project->description ?: 'No description provided.' }}
                                </p>

                                <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span>
                                        Tasks: {{ $project->tasks_count }}
                                    </span>

                                    <span>
                                        Deadline:
                                        {{ $project->deadline?->format('M d, Y') ?? 'Not set' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <a href="{{ route('projects.show', $project) }}"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                    View
                                </a>

                                <a href="{{ route('projects.tasks.index', $project) }}"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                    Tasks
                                </a>

                                <a href="{{ route('projects.edit', $project) }}"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                    Edit
                                </a>

                                <form method="POST"
                                    action="{{ route('projects.destroy', $project) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this project?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 dark:text-red-400 hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 dark:text-gray-400">
                            You don't have any projects yet.
                        </p>
                    @endforelse

                    <div class="mt-6">
                        {{ $projects->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
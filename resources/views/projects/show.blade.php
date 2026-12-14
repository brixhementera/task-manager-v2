<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $project->name }}
            </h2>

            <a href="{{ route('projects.index') }}"
               class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                Back to Projects
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-semibold mb-2">
                        Project Details
                    </h3>

                    <p class="text-gray-600 dark:text-gray-400">
                        {{ $project->description ?: 'No description provided.' }}
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Deadline
                            </p>

                            <p class="mt-1 font-medium">
                                {{ $project->deadline?->format('M d, Y') ?? 'Not set' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Tasks
                            </p>

                            <p class="mt-1 font-medium">
                                {{ $project->tasks_count }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('projects.edit', $project) }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white transition">
                            Edit Project
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $task->title }}
            </h2>

            <a href="{{ route('projects.tasks.index', $project) }}"
               class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                Back to Tasks
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-semibold mb-2">Task Details</h3>

                    <p class="text-gray-600 dark:text-gray-400">
                        {{ $task->description ?: 'No description provided.' }}
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Project</p>
                            <p class="mt-1 font-medium">{{ $project->name }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Assigned To</p>
                            <p class="mt-1 font-medium">{{ $task->assignee?->name ?? 'Unassigned' }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                            <p class="mt-1 font-medium">{{ str_replace('_', ' ', ucfirst($task->status)) }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Priority</p>
                            <p class="mt-1 font-medium">{{ ucfirst($task->priority) }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Due Date</p>
                            <p class="mt-1 font-medium">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tags</p>

                        <div class="mt-2 flex flex-wrap gap-2">
                            @forelse ($task->tags as $tag)
                                <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">
                                    {{ $tag->name }}
                                </span>
                            @empty
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    No tags assigned.
                                </span>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white transition">
                            Edit Task
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

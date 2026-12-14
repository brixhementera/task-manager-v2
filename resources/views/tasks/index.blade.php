<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Tasks — {{ $project->name }}
            </h2>
            @if (auth()->id() === $project->user_id)
                <a href="{{ route('projects.tasks.create', $project) }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white transition">
                    Create Task
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('projects.show', $project) }}"
                   class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                    Back to Project
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @forelse ($tasks as $task)
                        <div class="py-4 border-b border-gray-200 dark:border-gray-700 last:border-0">

                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                                <div>
                                    <h3 class="text-lg font-semibold">
                                        {{ $task->title }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $task->description ?: 'No description provided.' }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-3 text-sm">
                                        <span>
                                            Status: {{ str_replace('_', ' ', ucfirst($task->status)) }}
                                        </span>

                                        <span>
                                            Priority: {{ ucfirst($task->priority) }}
                                        </span>

                                        <span>
                                            Assigned to: {{ $task->assignee?->name ?? 'Unassigned' }}
                                        </span>

                                        <span>
                                            Due:
                                            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                                        </span>
                                    </div>

                                    @if ($task->tags->isNotEmpty())
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @foreach ($task->tags as $tag)
                                                <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">
                                                    {{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-3">
                                    <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                    class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                        View
                                    </a>

                                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                    class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                        Edit
                                    </a>

                                    @if (auth()->id() === $project->user_id)
                                        <form method="POST"
                                            action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 dark:text-red-400 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600 dark:text-gray-400">
                            No tasks have been created for this project yet.
                        </p>
                    @endforelse

                    <div class="mt-6">
                        {{ $tasks->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
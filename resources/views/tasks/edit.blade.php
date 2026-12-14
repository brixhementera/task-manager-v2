
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Task — {{ $project->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @php
                        $isProjectOwner = auth()->id() === $project->user_id;
                    @endphp

                    <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}">
                        @csrf
                        @method('PUT')

                        @if ($isProjectOwner)
                            <div>
                                <x-input-label for="title" :value="__('Task Title')" />
                                <x-text-input
                                    id="title"
                                    name="title"
                                    type="text"
                                    class="mt-1 block w-full"
                                    :value="old('title', $task->title)"
                                    required
                                />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >{{ old('description', $task->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="assigned_to" :value="__('Assign To')" />
                                <select
                                    id="assigned_to"
                                    name="assigned_to"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">Unassigned</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            @selected(old('assigned_to', $task->assigned_to) == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                            </div>
                        @endif

                        <div class="mt-4">
                            <x-input-label for="status" :value="__('Status')" />
                            <select
                                id="status"
                                name="status"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >
                                <option value="todo" @selected(old('status', $task->status) === 'todo')>To Do</option>
                                <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In Progress</option>
                                <option value="done" @selected(old('status', $task->status) === 'done')>Done</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        @if ($isProjectOwner)
                            <div class="mt-4">
                                <x-input-label for="priority" :value="__('Priority')" />
                                <select
                                    id="priority"
                                    name="priority"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >
                                    <option value="low" @selected(old('priority', $task->priority) === 'low')>Low</option>
                                    <option value="medium" @selected(old('priority', $task->priority) === 'medium')>Medium</option>
                                    <option value="high" @selected(old('priority', $task->priority) === 'high')>High</option>
                                </select>
                                <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="due_date" :value="__('Due Date')" />
                                <x-text-input
                                    id="due_date"
                                    name="due_date"
                                    type="date"
                                    class="mt-1 block w-full"
                                    :value="old('due_date', $task->due_date?->format('Y-m-d'))"
                                />
                                <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label :value="__('Tags')" />
                                <div class="mt-2 space-y-2">
                                    @foreach ($tags as $tag)
                                        <label class="flex items-center gap-2">
                                            <input
                                                type="checkbox"
                                                name="tags[]"
                                                value="{{ $tag->id }}"
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                @checked(in_array($tag->id, old('tags', $task->tags->modelKeys())))
                                            >
                                            <span class="text-sm">{{ $tag->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('tags')" class="mt-2" />
                                <x-input-error :messages="$errors->get('tags.*')" class="mt-2" />
                            </div>
                        @endif

                        <div class="mt-6 flex items-center justify-end gap-4">
                            <a href="{{ route('projects.tasks.index', $project) }}"
                               class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                                Cancel
                            </a>

                            <x-primary-button>
                                {{ __('Update Task') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

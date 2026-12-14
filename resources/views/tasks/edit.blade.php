<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @php
                $isProjectOwner = auth()->id() === $project->user_id;
            @endphp

            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
               class="inline-flex items-center gap-1.5 rounded-md text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to task
            </a>

            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                Edit task
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                {{ $task->title }} · {{ $project->name }}
            </p>

            <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}" class="space-y-6 p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    @if ($isProjectOwner)
                        <div>
                            <x-input-label for="title" :value="__('Task title')" />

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

                        <div>
                            <x-input-label for="description" :value="__('Description')" />

                            <x-textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="mt-1 block w-full"
                            >{{ old('description', $task->description) }}</x-textarea>

                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                    @else
                        <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-700">
                            You're assigned to this task. You can update its status below.
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @if ($isProjectOwner)
                            <div>
                                <x-input-label for="assigned_to" :value="__('Assign to')" />

                                <x-select id="assigned_to" name="assigned_to" class="mt-1 block w-full">
                                    <option value="">Unassigned</option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            @selected(old('assigned_to', $task->assigned_to) == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </x-select>

                                <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                            </div>
                        @endif

                        <div>
                            <x-input-label for="status" :value="__('Status')" />

                            <x-select id="status" name="status" class="mt-1 block w-full" required>
                                <option value="todo" @selected(old('status', $task->status) === 'todo')>To do</option>
                                <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In progress</option>
                                <option value="done" @selected(old('status', $task->status) === 'done')>Done</option>
                            </x-select>

                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        @if ($isProjectOwner)
                            <div>
                                <x-input-label for="priority" :value="__('Priority')" />

                                <x-select id="priority" name="priority" class="mt-1 block w-full" required>
                                    <option value="low" @selected(old('priority', $task->priority) === 'low')>Low</option>
                                    <option value="medium" @selected(old('priority', $task->priority) === 'medium')>Medium</option>
                                    <option value="high" @selected(old('priority', $task->priority) === 'high')>High</option>
                                </x-select>

                                <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="due_date" :value="__('Due date')" />

                                <x-text-input
                                    id="due_date"
                                    name="due_date"
                                    type="date"
                                    class="mt-1 block w-full"
                                    :value="old('due_date', $task->due_date?->format('Y-m-d'))"
                                />

                                <x-input-error :messages="$errors->get('due_date')" class="mt-2" />
                            </div>
                        @endif
                    </div>

                    @if ($isProjectOwner)
                        <div>
                            <x-input-label :value="__('Tags')" />

                            <div class="mt-2 flex flex-wrap gap-2">
                                @forelse ($tags as $tag)
                                    <label class="cursor-pointer">
                                        <input
                                            type="checkbox"
                                            name="tags[]"
                                            value="{{ $tag->id }}"
                                            class="peer sr-only"
                                            @checked(in_array($tag->id, old('tags', $task->tags->modelKeys())))
                                        >

                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-600 transition hover:border-slate-200 hover:text-signalIndigoDeep peer-checked:border-indigo-300 peer-checked:bg-signalIndigoSoft peer-checked:text-signalIndigoDeep peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-500 peer-focus-visible:ring-offset-2 coarse:py-2.5">
                                            {{ $tag->name }}
                                        </span>
                                    </label>
                                @empty
                                    <p class="text-sm text-slate-500">No tags available.</p>
                                @endforelse
                            </div>

                            <x-input-error :messages="$errors->get('tags')" class="mt-2" />
                            <x-input-error :messages="$errors->get('tags.*')" class="mt-2" />
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
                        <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                           class="rounded-md px-2 py-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                            Cancel
                        </a>

                        <x-primary-button>
                            {{ __('Save changes') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

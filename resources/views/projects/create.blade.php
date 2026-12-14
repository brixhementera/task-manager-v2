<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-1.5 rounded-md text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to projects
            </a>

            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                New project
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Give your project a name, a short description, and an optional deadline.
            </p>

            <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <form method="POST" action="{{ route('projects.store') }}" class="space-y-6 p-6 sm:p-8">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Project name')" />

                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full"
                            :value="old('name')"
                            placeholder="e.g. Website refresh"
                            required
                            autofocus
                        />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />

                        <x-textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="mt-1 block w-full"
                            placeholder="What is this project about?"
                        >{{ old('description') }}</x-textarea>

                        <p class="mt-1 text-xs text-slate-500">Optional — a sentence or two is enough.</p>

                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="deadline" :value="__('Deadline')" />

                        <x-text-input
                            id="deadline"
                            name="deadline"
                            type="date"
                            class="mt-1 block w-full"
                            :value="old('deadline')"
                        />

                        <p class="mt-1 text-xs text-slate-500">Optional — you can always change this later.</p>

                        <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-6">
                        <a href="{{ route('projects.index') }}"
                           class="rounded-md px-2 py-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                            Cancel
                        </a>

                        <x-primary-button>
                            {{ __('Create project') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

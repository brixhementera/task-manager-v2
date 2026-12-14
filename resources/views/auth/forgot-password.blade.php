<x-guest-layout title="Reset your password" subtitle="Enter your email and we'll send you a reset link.">
    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Email password reset link') }}
        </x-primary-button>
    </form>

    <p class="mt-6 border-t border-slate-100 pt-6 text-center text-sm text-slate-500">
        Remembered it?
        <a href="{{ route('login') }}"
           class="rounded-md font-semibold text-signalIndigo transition hover:text-signalIndigoDeep focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
            Back to log in
        </a>
    </p>
</x-guest-layout>

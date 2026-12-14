<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">

            {{-- Logo and brand --}}
            <div class="flex min-w-0 items-center">
                <a href="{{ route('dashboard') }}"
                   class="flex min-w-0 shrink-0 items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-signalIndigo text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2.2"
                                d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </span>

                    <span class="truncate text-lg font-bold tracking-tight text-slate-900">
                        Task Manager
                    </span>
                </a>

                {{-- Desktop navigation --}}
                <div class="ml-6 hidden h-16 items-center gap-1 md:flex md:ml-8 lg:ml-10 lg:gap-2">
                    <a href="{{ route('dashboard') }}"
                       @if (request()->routeIs('dashboard')) aria-current="page" @endif
                       class="inline-flex h-full items-center whitespace-nowrap border-b-2 px-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-indigo-500 lg:px-4
                       {{ request()->routeIs('dashboard')
                            ? 'border-signalIndigo text-signalIndigo'
                            : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-900' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('projects.index') }}"
                       @if (request()->routeIs('projects.*')) aria-current="page" @endif
class="inline-flex h-full items-center whitespace-nowrap border-b-2 px-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-indigo-500 lg:px-4
                       {{ request()->routeIs('projects.*')
                             ? 'border-signalIndigo text-signalIndigo'
                             : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-900' }}">
                        Projects
                    </a>

                    <a href="{{ route('tasks.assigned') }}"
                       @if (request()->routeIs('tasks.assigned')) aria-current="page" @endif
class="inline-flex h-full items-center whitespace-nowrap border-b-2 px-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-indigo-500 lg:px-4
                       {{ request()->routeIs('tasks.assigned')
                             ? 'border-signalIndigo text-signalIndigo'
                             : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-900' }}">
                        My tasks
                    </a>
                </div>
            </div>

            {{-- Desktop user dropdown --}}
            <div class="hidden items-center md:flex">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex min-w-0 max-w-[10rem] items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 lg:max-w-[12rem] coarse:min-h-11">
                            <span class="truncate">{{ Auth::user()->name }}</span>

                            <svg class="h-4 w-4 shrink-0 text-slate-400"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20"
                                 fill="currentColor"
                                 aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Mobile menu button --}}
            <div class="flex items-center md:hidden">
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-navigation"
                        aria-label="Toggle navigation menu"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 coarse:h-11 coarse:w-11">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{ 'hidden': !open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div id="mobile-navigation"
         x-show="open"
         x-transition
         x-cloak
         @keydown.escape.window="open = false"
         class="border-t border-slate-100 bg-white pb-[env(safe-area-inset-bottom)] md:hidden">

        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('dashboard') }}"
               @if (request()->routeIs('dashboard')) aria-current="page" @endif
               class="block rounded-xl px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500
               {{ request()->routeIs('dashboard')
                    ? 'bg-signalIndigoSoft text-signalIndigoDeep'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                Dashboard
            </a>

            <a href="{{ route('projects.index') }}"
               @if (request()->routeIs('projects.*')) aria-current="page" @endif
               class="block rounded-xl px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500
               {{ request()->routeIs('projects.*')
                    ? 'bg-signalIndigoSoft text-signalIndigoDeep'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                Projects
            </a>

            <a href="{{ route('tasks.assigned') }}"
               @if (request()->routeIs('tasks.assigned')) aria-current="page" @endif
               class="block rounded-xl px-4 py-3 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500
               {{ request()->routeIs('tasks.assigned')
                    ? 'bg-signalIndigoSoft text-signalIndigoDeep'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                My tasks
            </a>
        </div>

        {{-- Mobile user information --}}
        <div class="border-t border-slate-100 px-4 py-4">
            <div class="truncate font-semibold text-slate-900">
                {{ Auth::user()->name }}
            </div>

            <div class="mt-1 break-all text-sm text-slate-500 sm:break-normal">
                {{ Auth::user()->email }}
            </div>

            <div class="mt-4 space-y-1">
                <a href="{{ route('profile.edit') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="block w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

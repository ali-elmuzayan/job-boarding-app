<nav
    x-data="{ open: false }"
    class="sticky top-0 z-50 border-b border-gray-200 bg-white/70 backdrop-blur-xl dark:border-white/10 dark:bg-gray-950/50"
>
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('landing.index') }}" class="flex items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-rose-500 text-sm font-bold text-white shadow-sm">
                JB
            </span>
            <span class="text-lg font-semibold tracking-tight">Job Board</span>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="#jobs" class="text-sm text-gray-600 transition hover:text-gray-900 dark:text-white/60 dark:hover:text-white">Browse Jobs</a>
            <a href="#employers" class="text-sm text-gray-600 transition hover:text-gray-900 dark:text-white/60 dark:hover:text-white">For Employers</a>
            <a href="#features" class="text-sm text-gray-600 transition hover:text-gray-900 dark:text-white/60 dark:hover:text-white">Features</a>
        </div>

        <div class="hidden items-center gap-3 md:flex">
            <x-dark-mode-toggle />
            @auth
            <a href="{{ route('explore.index') }}"                 class="flex items-center gap-2 rounded-lg bg-gradient-to-r from-indigo-500 to-rose-500 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:from-indigo-600 hover:to-rose-600 hover:shadow-md"
            >
            {{-- explore icon  --}}
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
                Explore
            </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="rounded-lg px-4 py-2 text-sm text-gray-700 transition hover:text-gray-900 dark:text-white/80 dark:hover:text-white"
                >
                    Log in
                </a>
                <a
                href="{{ route('register') }}"
                class="rounded-lg bg-gradient-to-r from-indigo-500 to-rose-500 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:from-indigo-600 hover:to-rose-600 hover:shadow-md"
                >
                Get Started
             </a>
            @endauth
        </div>

        <div class="flex items-center gap-2 md:hidden">
            <x-dark-mode-toggle />
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-lg p-2 text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 dark:text-white/80 dark:hover:bg-white/10 dark:hover:text-white"
                @click="open = !open"
                :aria-expanded="open"
                aria-label="Toggle navigation menu"
            >
                <svg x-show="!open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-gray-200 bg-white/90 backdrop-blur-xl md:hidden dark:border-white/10 dark:bg-gray-950/80"
    >
        <div class="flex flex-col gap-1 px-4 py-4 sm:px-6">
            <a href="#jobs" class="rounded-lg px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 dark:text-white/70 dark:hover:bg-white/5 dark:hover:text-white">Browse Jobs</a>
            <a href="#employers" class="rounded-lg px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 dark:text-white/70 dark:hover:bg-white/5 dark:hover:text-white">For Employers</a>
            <a href="#features" class="rounded-lg px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 dark:text-white/70 dark:hover:bg-white/5 dark:hover:text-white">Features</a>

            <div class="mt-3 flex flex-col gap-2 border-t border-gray-200 pt-4 dark:border-white/10">
                <a
                    href="{{ route('login') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-center text-sm text-gray-800 transition hover:bg-gray-100 dark:border-white/20 dark:text-white dark:hover:bg-white/10"
                >
                    Log in
                </a>
                <a
                    href="{{ route('register') }}"
                    class="rounded-lg bg-gradient-to-r from-indigo-500 to-rose-500 px-4 py-2 text-center text-sm font-medium text-white transition hover:from-indigo-600 hover:to-rose-600"
                >
                    Get Started
                </a>
            </div>
        </div>
    </div>
</nav>

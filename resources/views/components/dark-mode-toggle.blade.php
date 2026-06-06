<button
    type="button"
    @click="$store.theme.toggle()"
    role="switch"
    :aria-checked="$store.theme.dark.toString()"
    aria-label="Toggle dark mode"
    title="Toggle dark mode"
    class="group relative inline-flex h-9 w-[68px] flex-shrink-0 cursor-pointer items-center rounded-full border border-gray-300 bg-gradient-to-b from-sky-100 to-sky-200 p-1 shadow-inner transition-colors duration-500 ease-in-out focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/60 dark:border-white/10 dark:from-indigo-950 dark:to-gray-900"
>
    {{-- Track icons --}}
    <span class="pointer-events-none absolute inset-0 flex items-center justify-between px-2 text-[13px]">
        <span
            class="transition-opacity duration-500"
            :class="$store.theme.dark ? 'opacity-30' : 'opacity-0'"
        >🌙</span>
        <span
            class="transition-opacity duration-500"
            :class="$store.theme.dark ? 'opacity-0' : 'opacity-30'"
        >☀️</span>
    </span>

    {{-- Sliding knob --}}
    <span
        class="relative z-10 flex h-7 w-7 items-center justify-center rounded-full bg-white shadow-md ring-1 ring-black/5 transition-transform duration-500 ease-in-out dark:bg-gray-800"
        :class="$store.theme.dark ? 'translate-x-[32px]' : 'translate-x-0'"
    >
        <svg
            x-show="!$store.theme.dark"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -rotate-90 scale-50"
            x-transition:enter-end="opacity-100 rotate-0 scale-100"
            class="h-4 w-4 text-amber-500"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path d="M12 2.25a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0V3a.75.75 0 0 1 .75-.75ZM7.5 12a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM18.894 6.166a.75.75 0 0 0-1.06-1.06l-1.061 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM21.75 12a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5a.75.75 0 0 1 .75.75ZM17.834 18.894a.75.75 0 0 0 1.06-1.06l-1.06-1.061a.75.75 0 1 0-1.06 1.06l1.06 1.06ZM12 18a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 12 18ZM7.227 17.773a.75.75 0 0 0-1.061-1.06l-1.06 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM6 12a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 6 12ZM6.166 5.106a.75.75 0 0 0-1.06 1.06l1.06 1.06a.75.75 0 0 0 1.06-1.06l-1.06-1.06Z" />
        </svg>
        <svg
            x-show="$store.theme.dark"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 rotate-90 scale-50"
            x-transition:enter-end="opacity-100 rotate-0 scale-100"
            class="h-4 w-4 text-indigo-300"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 0 1 .162.819A8.97 8.97 0 0 0 9 6a9 9 0 0 0 9 9 8.97 8.97 0 0 0 3.463-.69.75.75 0 0 1 .981.98 10.503 10.503 0 0 1-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 0 1 .818.162Z" clip-rule="evenodd" />
        </svg>
    </span>
</button>

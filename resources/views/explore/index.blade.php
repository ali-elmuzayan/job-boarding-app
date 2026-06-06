<x-main-layout title="Explore Jobs - Job Board Platform">

    @php
        $typeStyles = [
            'full-time' => 'bg-indigo-500/15 text-indigo-600 dark:text-indigo-300',
            'part-time' => 'bg-amber-500/15 text-amber-600 dark:text-amber-300',
            'contract' => 'bg-violet-500/15 text-violet-600 dark:text-violet-300',
            'hybrid' => 'bg-sky-500/15 text-sky-600 dark:text-sky-300',
            'remote' => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300',
        ];
        $hasFilters = ! empty($filters['search']) || ! empty($filters['category']) || ! empty($filters['type']);
    @endphp

    {{-- Page Header --}}
    <section class="px-4 pt-16 pb-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white/70 px-4 py-1.5 text-sm text-gray-600 shadow-sm backdrop-blur-sm dark:border-white/10 dark:bg-white/5 dark:text-white/60">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    {{ $vacancies->total() }} {{ Str::plural('open role', $vacancies->total()) }} available
                </span>

                <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                    <span class="bg-gradient-to-b from-gray-900 to-gray-600 bg-clip-text text-transparent dark:from-white dark:to-white/80">Explore</span>
                    <span class="bg-gradient-to-r from-indigo-500 via-violet-500 to-rose-500 bg-clip-text font-serif italic text-transparent dark:from-indigo-300 dark:via-white/90 dark:to-rose-300">opportunities</span>
                </h1>
                <p class="mt-3 text-base text-gray-600 sm:text-lg dark:text-white/50">
                    Search thousands of jobs, then filter by category and type to find the perfect fit.
                </p>
            </div>
        </div>
    </section>

    {{-- Search & Filters --}}
    <section class="px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <form method="GET" action="{{ route('explore.index') }}" class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm">
                {{-- Search row --}}
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-gray-400 dark:text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            placeholder="Job title, company, location, or keywords"
                            class="w-full rounded-xl border border-gray-200 bg-white py-3 pr-4 pl-12 text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder-white/40"
                        >
                    </div>
                    <button
                        type="submit"
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-rose-500 px-8 py-3 font-medium text-white shadow-sm transition hover:from-indigo-600 hover:to-rose-600 hover:shadow-md"
                    >
                        Search
                    </button>
                </div>

                {{-- Filter row --}}
                <div class="mt-4 flex flex-col gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:items-center dark:border-white/10">
                    <div class="grid flex-1 grid-cols-1 gap-3 sm:grid-cols-3">
                        {{-- Category --}}
                        <div>
                            <label for="category" class="mb-1.5 block text-xs font-medium text-gray-500 dark:text-white/40">Category</label>
                            <select
                                id="category"
                                name="category"
                                onchange="this.form.submit()"
                                class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($filters['category'] === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Type --}}
                        <div>
                            <label for="type" class="mb-1.5 block text-xs font-medium text-gray-500 dark:text-white/40">Job type</label>
                            <select
                                id="type"
                                name="type"
                                onchange="this.form.submit()"
                                class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                <option value="">All types</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type }}" @selected($filters['type'] === $type)>{{ Str::headline($type) }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Sort --}}
                        <div>
                            <label for="sort" class="mb-1.5 block text-xs font-medium text-gray-500 dark:text-white/40">Sort by</label>
                            <select
                                id="sort"
                                name="sort"
                                onchange="this.form.submit()"
                                class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white"
                            >
                                <option value="latest" @selected($filters['sort'] === 'latest')>Newest first</option>
                                <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest first</option>
                            </select>
                        </div>
                    </div>

                    @if ($hasFilters)
                        <div class="flex items-end sm:pb-0.5">
                            <a
                                href="{{ route('explore.index') }}"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900 dark:border-white/10 dark:text-white/60 dark:hover:bg-white/5 dark:hover:text-white"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                                Clear
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </section>

    {{-- Results --}}
    <section class="px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex items-center justify-between">
                <p class="text-sm text-gray-500 dark:text-white/40">
                    Showing <span class="font-semibold text-gray-900 dark:text-white">{{ $vacancies->count() }}</span>
                    of <span class="font-semibold text-gray-900 dark:text-white">{{ $vacancies->total() }}</span> jobs
                    @if ($filters['search'])
                        for "<span class="font-medium text-gray-900 dark:text-white">{{ $filters['search'] }}</span>"
                    @endif
                </p>
            </div>

            @if ($vacancies->isEmpty())
                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-gray-300 bg-white/50 px-6 py-20 text-center dark:border-white/15 dark:bg-white/5">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-500/15 text-indigo-500 dark:text-indigo-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <h3 class="mt-5 text-lg font-semibold">No jobs found</h3>
                    <p class="mt-2 max-w-sm text-sm text-gray-600 dark:text-white/50">
                        We couldn't find any roles matching your search. Try adjusting your keywords or clearing the filters.
                    </p>
                    @if ($hasFilters)
                        <a
                            href="{{ route('explore.index') }}"
                            class="mt-6 rounded-xl bg-gradient-to-r from-indigo-500 to-rose-500 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition hover:from-indigo-600 hover:to-rose-600"
                        >
                            Clear filters
                        </a>
                    @endif
                </div>
            @else
                {{-- Job Grid --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($vacancies as $vacancy)
                        <article class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm dark:hover:border-white/20 dark:hover:bg-white/[0.07]">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-rose-500 text-sm font-bold text-white shadow-sm">
                                        {{ Str::of($vacancy->company?->name ?? 'JB')->trim()->substr(0, 2)->upper() }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ $vacancy->company?->name ?? 'Confidential' }}</p>
                                        <p class="truncate text-xs text-gray-500 dark:text-white/40">{{ $vacancy->category?->name }}</p>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-medium {{ $typeStyles[$vacancy->type] ?? 'bg-gray-500/15 text-gray-600 dark:text-gray-300' }}">
                                    {{ Str::headline($vacancy->type) }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-lg font-semibold leading-snug transition group-hover:text-indigo-600 dark:group-hover:text-indigo-300">
                                {{ $vacancy->title }}
                            </h2>

                            <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-gray-600 dark:text-white/50">
                                {{ $vacancy->description }}
                            </p>

                            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-500 dark:text-white/40">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    {{ $vacancy->location }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33" />
                                    </svg>
                                    {{ $vacancy->salary }}
                                </span>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-white/10">
                                <span class="text-xs text-gray-400 dark:text-white/30">{{ $vacancy->created_at?->diffForHumans() }}</span>
                                <a
                                    href="#"
                                    class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition hover:gap-2 dark:text-indigo-300"
                                >
                                    View details
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $vacancies->links() }}
                </div>
            @endif
        </div>
    </section>

</x-main-layout>

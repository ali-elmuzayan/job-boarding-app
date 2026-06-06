<x-main-layout title="Job Board Platform - Find Your Dream Career">

    {{-- Hero Section --}}
    <section id="jobs" class="relative px-4 py-20 sm:px-6 sm:py-28 lg:px-8 lg:py-32">
        <div
            x-data="{ show: false }"
            x-init="setTimeout(() => show = true, 150)"
            class="mx-auto max-w-4xl text-center"
        >
            <div
                x-cloak
                x-show="show"
                class="mb-6 inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white/70 px-4 py-1.5 shadow-sm backdrop-blur-sm dark:border-white/10 dark:bg-white/5"
                x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 scale-90"
                x-transition:enter-end="opacity-100 scale-100"
            >
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                </span>
                <span class="text-sm text-gray-600 dark:text-white/60">Thousands of jobs updated daily</span>
            </div>

            <h1
                x-show="show"
                class="mb-6 text-4xl font-bold tracking-tight sm:text-6xl lg:text-7xl"
                x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 translate-y-6"
                x-transition:enter-end="opacity-100 translate-y-0"
            >
                <span class="bg-gradient-to-b from-gray-900 to-gray-600 bg-clip-text text-transparent dark:from-white dark:to-white/80">Find Your</span>
                <br>
                <span class="bg-gradient-to-r from-indigo-500 via-violet-500 to-rose-500 bg-clip-text font-serif italic text-transparent dark:from-indigo-300 dark:via-white/90 dark:to-rose-300">
                    Dream Career
                </span>
            </h1>

            <p
                x-cloak
                x-show="show"
                class="mx-auto mb-10 max-w-2xl text-lg leading-relaxed text-gray-600 sm:text-xl dark:text-white/50"
                x-transition:enter="transition ease-out duration-700 delay-100"
                x-transition:enter-start="opacity-0 translate-y-6"
                x-transition:enter-end="opacity-100 translate-y-0"
            >
                Connect with top employers and discover exciting opportunities that match your skills and aspirations.
            </p>

            {{-- Search Bar --}}
            <div
                x-cloak
                x-show="show"
                class="mx-auto mb-8 max-w-xl"
                x-transition:enter="transition ease-out duration-700 delay-150"
                x-transition:enter-start="opacity-0 translate-y-6"
                x-transition:enter-end="opacity-100 translate-y-0"
            >
                <form class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-gray-400 dark:text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            placeholder="Job title, keywords, or company"
                            class="w-full rounded-xl border border-gray-200 bg-white py-3.5 pr-4 pl-12 text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder-white/40 dark:backdrop-blur-sm"
                        >
                    </div>
                    <button
                        type="submit"
                        class="rounded-xl bg-gradient-to-r from-indigo-500 to-rose-500 px-8 py-3.5 font-medium text-white shadow-sm transition hover:from-indigo-600 hover:to-rose-600 hover:shadow-md"
                    >
                        Search Jobs
                    </button>
                </form>
            </div>

            <div
                x-cloak
                x-show="show"
                class="flex flex-col items-center justify-center gap-4 sm:flex-row"
                x-transition:enter="transition ease-out duration-700 delay-200"
                x-transition:enter-start="opacity-0 translate-y-6"
                x-transition:enter-end="opacity-100 translate-y-0"
            >
                <a
                    href="{{ route('register') }}"
                    class="w-full rounded-xl border border-gray-300 bg-white px-8 py-3.5 text-center font-medium text-gray-900 shadow-sm transition hover:bg-gray-50 sm:w-auto dark:border-white/20 dark:bg-white/10 dark:text-white dark:hover:bg-white/20"
                >
                    Create Account
                </a>
                <a
                    href="{{ route('login') }}"
                    class="w-full rounded-xl px-8 py-3.5 text-center text-sm text-gray-500 transition hover:text-gray-900 sm:w-auto dark:text-white/60 dark:hover:text-white"
                >
                    Already have an account? <span class="font-medium text-gray-900 dark:text-white">Log in</span>
                </a>
            </div>

            {{-- Stats --}}
            <div
                x-cloak
                x-show="show"
                class="mx-auto mt-16 grid max-w-2xl grid-cols-3 gap-6 border-t border-gray-200 pt-10 dark:border-white/10"
                x-transition:enter="transition ease-out duration-700 delay-300"
                x-transition:enter-start="opacity-0 translate-y-6"
                x-transition:enter-end="opacity-100 translate-y-0"
            >
                <div>
                    <p class="text-2xl font-bold sm:text-3xl">10k+</p>
                    <p class="mt-1 text-sm text-gray-500 dark:text-white/40">Active Jobs</p>
                </div>
                <div>
                    <p class="text-2xl font-bold sm:text-3xl">5k+</p>
                    <p class="mt-1 text-sm text-gray-500 dark:text-white/40">Companies</p>
                </div>
                <div>
                    <p class="text-2xl font-bold sm:text-3xl">50k+</p>
                    <p class="mt-1 text-sm text-gray-500 dark:text-white/40">Job Seekers</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Popular Categories --}}
    <section id="categories" class="border-t border-gray-200 px-4 py-20 sm:px-6 lg:px-8 dark:border-white/10">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 text-center">
                <h2 class="text-2xl font-bold sm:text-3xl">Explore by category</h2>
                <p class="mx-auto mt-3 max-w-xl text-gray-600 dark:text-white/50">Browse roles across the industries that are hiring right now.</p>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @php
                    $categories = [
                        ['name' => 'Engineering', 'count' => '2,430', 'icon' => 'bg-indigo-500/15 text-indigo-500 dark:text-indigo-300'],
                        ['name' => 'Design', 'count' => '1,120', 'icon' => 'bg-rose-500/15 text-rose-500 dark:text-rose-300'],
                        ['name' => 'Marketing', 'count' => '980', 'icon' => 'bg-amber-500/15 text-amber-500 dark:text-amber-300'],
                        ['name' => 'Sales', 'count' => '1,540', 'icon' => 'bg-emerald-500/15 text-emerald-500 dark:text-emerald-300'],
                        ['name' => 'Finance', 'count' => '760', 'icon' => 'bg-violet-500/15 text-violet-500 dark:text-violet-300'],
                        ['name' => 'Product', 'count' => '640', 'icon' => 'bg-sky-500/15 text-sky-500 dark:text-sky-300'],
                        ['name' => 'Customer Support', 'count' => '890', 'icon' => 'bg-fuchsia-500/15 text-fuchsia-500 dark:text-fuchsia-300'],
                        ['name' => 'Healthcare', 'count' => '1,310', 'icon' => 'bg-teal-500/15 text-teal-500 dark:text-teal-300'],
                    ];
                @endphp

                @foreach ($categories as $category)
                    <a
                        href="#jobs"
                        class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm dark:hover:border-white/20 dark:hover:bg-white/[0.07]"
                    >
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg {{ $category['icon'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                            </svg>
                        </div>
                        <h3 class="font-semibold transition group-hover:text-indigo-600 dark:group-hover:text-indigo-300">{{ $category['name'] }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-white/40">{{ $category['count'] }} open roles</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="border-t border-gray-200 px-4 py-20 sm:px-6 lg:px-8 dark:border-white/10">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 text-center">
                <h2 class="text-2xl font-bold sm:text-3xl">Why choose Job Board?</h2>
                <p class="mx-auto mt-3 max-w-xl text-gray-600 dark:text-white/50">Everything you need to land your next role, in one place.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm dark:hover:border-white/20 dark:hover:bg-white/[0.07]">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-500/15 text-indigo-500 dark:text-indigo-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold">Smart Search</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-white/50">Filter by role, location, salary, and remote options to find jobs that fit you.</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm dark:hover:border-white/20 dark:hover:bg-white/[0.07]">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-rose-500/15 text-rose-500 dark:text-rose-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold">Top Employers</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-white/50">Connect with leading companies actively hiring across every industry.</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md sm:col-span-2 lg:col-span-1 dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm dark:hover:border-white/20 dark:hover:bg-white/[0.07]">
                    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-violet-500/15 text-violet-500 dark:text-violet-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold">Fast Applications</h3>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-white/50">Apply to multiple positions with one profile and track your progress easily.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="border-t border-gray-200 px-4 py-20 sm:px-6 lg:px-8 dark:border-white/10">
        <div class="mx-auto max-w-5xl">
            <div class="mb-12 text-center">
                <h2 class="text-2xl font-bold sm:text-3xl">How it works</h2>
                <p class="mx-auto mt-3 max-w-xl text-gray-600 dark:text-white/50">Get hired in three simple steps.</p>
            </div>

            <div class="grid grid-cols-1 gap-8 sm:grid-cols-3">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Create your profile', 'desc' => 'Build a standout profile that showcases your skills and experience.'],
                        ['num' => '02', 'title' => 'Discover matches', 'desc' => 'Get personalized job recommendations tailored to your goals.'],
                        ['num' => '03', 'title' => 'Apply & get hired', 'desc' => 'Apply in one click and track every application from one dashboard.'],
                    ];
                @endphp

                @foreach ($steps as $step)
                    <div class="relative text-center">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-rose-500 text-lg font-bold text-white shadow-lg">
                            {{ $step['num'] }}
                        </div>
                        <h3 class="mb-2 font-semibold">{{ $step['title'] }}</h3>
                        <p class="mx-auto max-w-xs text-sm leading-relaxed text-gray-600 dark:text-white/50">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="border-t border-gray-200 px-4 py-20 sm:px-6 lg:px-8 dark:border-white/10">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 text-center">
                <h2 class="text-2xl font-bold sm:text-3xl">Loved by job seekers</h2>
                <p class="mx-auto mt-3 max-w-xl text-gray-600 dark:text-white/50">Join thousands who found their next opportunity with us.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @php
                    $testimonials = [
                        ['quote' => 'I landed my dream role within two weeks. The matching was incredibly accurate.', 'name' => 'Sarah Chen', 'role' => 'Product Designer', 'initials' => 'SC'],
                        ['quote' => 'The cleanest job board I have used. Applying felt effortless and fast.', 'name' => 'Marcus Lee', 'role' => 'Software Engineer', 'initials' => 'ML'],
                        ['quote' => 'Tracking all my applications in one place was a total game changer.', 'name' => 'Aisha Khan', 'role' => 'Marketing Lead', 'initials' => 'AK'],
                    ];
                @endphp

                @foreach ($testimonials as $testimonial)
                    <figure class="flex flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-white/5 dark:backdrop-blur-sm">
                        <div class="mb-4 flex gap-0.5 text-amber-400">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 0 0-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.197-1.539-1.118l1.286-3.957a1 1 0 0 0-.363-1.118L2.075 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.957Z" /></svg>
                            @endfor
                        </div>
                        <blockquote class="flex-1 text-sm leading-relaxed text-gray-700 dark:text-white/70">"{{ $testimonial['quote'] }}"</blockquote>
                        <figcaption class="mt-5 flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-rose-500 text-sm font-semibold text-white">{{ $testimonial['initials'] }}</span>
                            <div>
                                <p class="text-sm font-semibold">{{ $testimonial['name'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-white/40">{{ $testimonial['role'] }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section id="employers" class="px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl rounded-3xl border border-gray-200 bg-gradient-to-br from-indigo-500/10 via-white to-rose-500/10 p-8 text-center shadow-sm backdrop-blur-sm sm:p-12 dark:border-white/10 dark:from-indigo-500/10 dark:via-white/5 dark:to-rose-500/10">
            <h2 class="text-2xl font-bold sm:text-3xl">Ready to take the next step?</h2>
            <p class="mx-auto mt-3 max-w-lg text-gray-600 dark:text-white/50">
                Join thousands of professionals who found their dream job through our platform.
            </p>
            <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a
                    href="{{ route('register') }}"
                    class="w-full rounded-xl bg-gradient-to-r from-indigo-500 to-rose-500 px-8 py-3.5 font-medium text-white shadow-sm transition hover:from-indigo-600 hover:to-rose-600 hover:shadow-md sm:w-auto"
                >
                    Get Started Free
                </a>
                <a
                    href="#jobs"
                    class="w-full rounded-xl border border-gray-300 px-8 py-3.5 font-medium text-gray-900 transition hover:bg-gray-100 sm:w-auto dark:border-white/20 dark:text-white dark:hover:bg-white/10"
                >
                    Browse Jobs
                </a>
            </div>
        </div>
    </section>

</x-main-layout>

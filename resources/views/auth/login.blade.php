<x-auth-layout>
    {{-- Heading --}}
    <div class="mb-8 text-center">
        <a href="{{ route('landing.index') }}" class="block">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-gray-500 text-white shadow-lg shadow-gray-600/30">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
        </a>
        <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
        <p class="mt-1 text-sm text-gray-500">Sign in to continue to {{ config('app.name') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email">Email address</x-input-label>
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password">Password</x-input-label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-gray-600 transition hover:text-gray-500"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @else
                    <a class="text-sm font-medium text-indigo-600 transition hover:text-indigo-500" href="#">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            <div class="relative mt-1.5" x-data="{ showPassword: false }">
                <x-text-input id="password" class="pr-11" x-bind:type="showPassword ? 'text' : 'password'"
                    name="password" required autocomplete="current-password" placeholder="••••••••" />
                <x-show-password-button x-bind:show-password="showPassword" x-on:click="showPassword = !showPassword" />
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember"
                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            <label for="remember_me" class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</label>
        </div>

        <!-- Submit -->
        <button type="submit"
            class="flex w-full items-center justify-center rounded-lg bg-gray-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
            {{ __('Sign in') }}
        </button>
    </form>

    {{-- Sign up link --}}
    <p class="mt-8 text-center text-sm text-gray-500">
        {{ __("Don't have an account?") }}
        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-500">
                {{ __('Create one') }}
            </a>
        @else
            <a href="#" class="font-semibold text-indigo-600 transition hover:text-indigo-500">
                {{ __('Create one') }}
            </a>
        @endif
    </p>
</x-auth-layout>

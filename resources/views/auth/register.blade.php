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
        <h2 class="text-2xl font-bold text-gray-900">Create an account</h2>
        <p class="mt-1 text-sm text-gray-500">Sign up to continue to {{ config('app.name') }}</p>
    </div>

    <x-google-auth-button class="mb-4" />
    <x-horizontal-line text="Or continue with" class="mb-4" />

    {{-- Form --}}
    <form method="POST" class="space-y-5">
        @csrf

        {{-- Naame --}}
        <div>
            <x-input-label for="name">Name</x-input-label>
            <x-text-input id="name" class="mt-1.5" type="text" name="name" :value="old('name')" required
                autofocus autocomplete="name" placeholder="mohamed ali" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div> 
            <x-input-label for="email">Email address</x-input-label>
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <x-input-label for="password">Password</x-input-label>
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required
                autocomplete="new-password" placeholder="********" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <x-input-label for="password_confirmation">Confirm Password</x-input-label>
            <x-text-input id="password_confirmation" class="mt-1.5" type="password" name="password_confirmation" required
                autocomplete="new-password" placeholder="********" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Submit Button --}}
        <button type="submit"
            class="flex w-full items-center justify-center rounded-lg bg-gray-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
            {{ __('Create account') }}
        </button>

    </form>

    {{-- Footer --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500">Already have an account? <a href="{{ route('login') }}" class="text-bold text-indigo-600 transition hover:text-indigo-600">Sign in</a></p>
    </div>
</x-auth-layout>
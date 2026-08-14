@props(['class'])
<form method="GET" action="{{ route('auth.google') }}" class="{{ $class }}">
    <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-gray-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9 2.5 2.5 0 000-5z" />
            <span class="ml-2 text-sm font-semibold text-white">{{ __('Sign in with Google') }}</span>
        </svg>
    </button>


</form>
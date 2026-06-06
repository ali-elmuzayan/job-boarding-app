<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gray-100 px-4 py-10">

            {{-- Subtle animated background accents --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -top-24 -left-24 h-72 w-72 sm:h-96 sm:w-96 rounded-full bg-indigo-200/40 blur-3xl animate-blob"></div>
                <div class="absolute -bottom-24 -right-24 h-72 w-72 sm:h-96 sm:w-96 rounded-full bg-sky-200/40 blur-3xl animate-blob [animation-delay:6s]"></div>
            </div>

            {{-- Centered card --}}
            <div class="relative z-10 w-full max-w-md">
                <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm sm:p-10">
                    {{ $slot }}
                </div>
            </div>

        </div>
        @livewireScripts
    </body>
</html>

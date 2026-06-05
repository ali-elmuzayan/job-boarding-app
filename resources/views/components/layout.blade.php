<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="mx-auto mt-10 max-w-2xl bg-slate-200 text-slate-700">
        <header class="text-2xl font-bold bg-gray-100 p-4">Just for test</header>
        {{ $slot }}
    </body>
</html>

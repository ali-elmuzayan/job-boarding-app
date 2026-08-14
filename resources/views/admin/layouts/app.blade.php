<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex flex-col">
    {{-- Header --}}
    @include('admin.layouts.includes.header')

    {{-- Content --}}
    <main class="flex-1">

        @yield('content')
    </main>
</body>
</html>
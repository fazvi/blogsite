<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">

    <nav class="bg-gray-100 dark:bg-gray-800 shadow-md p-4 flex justify-between items-center">
        <div class="font-bold text-lg">MyBlog</div>

        <div class="flex items-center gap-4">
            <!-- Dark/Light Toggle Button -->
            <button id="theme-toggle" class="bg-gray-300 dark:bg-gray-700 px-3 py-1 rounded">
                🌙 / ☀️
            </button>

            @auth
                <span>Hi, {{ auth()->user()->name }}</span>
            @else
                <a href="{{ route('login') }}" class="underline">Login</a>
            @endauth
        </div>
    </nav>

    <main class="min-h-screen p-6">
        {{ $slot }}
    </main>
</body>
</html>

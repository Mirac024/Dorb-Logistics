<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased text-gray-900">
<div class="min-h-screen flex flex-col">
    <header class="border-b border-gray-200 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="/" class="text-lg font-semibold tracking-tight text-gray-900">
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="/" class="text-gray-600 transition hover:text-indigo-600">Home</a>
                <a href="/login" class="text-gray-600 transition hover:text-indigo-600">Login</a>
                <a href="/register" class="text-indigo-600">Register</a>
            </nav>
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-6 py-12">
        {{ $slot }}
    </main>
</div>
</body>
</html>

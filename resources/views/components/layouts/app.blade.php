<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {!! ToastMagic::styles() !!}
</head>
<body class="h-full antialiased text-gray-900">
    <div class="min-h-screen flex flex-col">
        <header class="border-b border-gray-200 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <a href="/" class="text-lg font-semibold tracking-tight text-gray-900">
                    {{ config('app.name') }}
                </a>

                <x-layouts.navbar />
            </div>
        </header>

        <main class="flex-1 px-6 py-12">
            <div class="mx-auto w-full max-w-7xl">
                {{ $slot }}
            </div>
        </main>
    </div>
    {!! ToastMagic::scripts() !!}
</body>
</html>

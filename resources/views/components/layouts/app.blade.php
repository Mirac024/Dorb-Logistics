<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dorb" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {!! ToastMagic::styles() !!}
</head>
<body class="h-full antialiased text-gray-900">
    <div class="drawer lg:drawer-open min-h-screen bg-gray-100">
        <input id="app-sidebar" type="checkbox" class="drawer-toggle" />

        <div class="drawer-side z-40">
            <label for="app-sidebar" aria-label="close sidebar" class="drawer-overlay"></label>

            <aside class="app-sidebar min-h-full w-72 border-r border-gray-200 p-4">
                <a href="/" class="mb-6 block px-2 py-2 text-lg font-semibold tracking-tight text-gray-900">
                    {{ config('app.name') }}
                </a>

                <x-layouts.navbar />
            </aside>
        </div>

        <div class="drawer-content flex min-h-screen flex-col">
            <header class="app-mobile-header border-b border-gray-200 lg:hidden">
                <div class="flex items-center justify-between px-4 py-4">
                    <label for="app-sidebar" class="app-menu-button btn drawer-button">
                        Menu
                    </label>

                    <a href="/" class="text-lg font-semibold tracking-tight text-gray-900">
                        {{ config('app.name') }}
                    </a>
                </div>
            </header>

            <main class="flex-1 px-6 py-8 lg:px-10 lg:py-10">
                <div class="mx-auto w-full max-w-7xl">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
    {!! ToastMagic::scripts() !!}
</body>
</html>

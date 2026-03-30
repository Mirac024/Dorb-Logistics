<x-layouts.app>
    <div class="mx-auto w-full max-w-3xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Inloggen
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Log in met uw e-mailadres en wachtwoord om toegang te krijgen tot het DORB Logistics portaal.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="px-8 py-6">
                @csrf

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-medium">Er zijn fouten gevonden:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6">

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                            E-mailadres
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-sm font-semibold text-gray-700">
                                Wachtwoord
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">
                                    Wachtwoord vergeten?
                                </a>
                            @endif
                        </div>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        >
                    </div>

                    <label class="flex items-center gap-3 text-sm text-gray-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >
                        Onthoud mij
                    </label>

                </div>

                <div class="mt-8 flex items-center justify-between">
                    <a href="{{ route('register') }}"
                       class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                        Nog geen account? Registreren
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Inloggen
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-layouts.app>

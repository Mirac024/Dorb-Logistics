<x-layouts.app>
    <div class="w-full max-w-2xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Wachtwoord instellen
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    Kies hieronder een nieuw wachtwoord voor uw account.
                </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="px-8 py-6">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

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
                        <label for="email" class="mb-1 block text-sm font-semibold text-gray-700">
                            E-mailadres
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $request->email) }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-semibold text-gray-700">
                            Nieuw wachtwoord
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-gray-700">
                            Herhaal wachtwoord
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <a
                        href="{{ route('login') }}"
                        class="text-sm font-medium text-gray-600 transition hover:text-indigo-600"
                    >
                        Terug naar inloggen
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Wachtwoord opslaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

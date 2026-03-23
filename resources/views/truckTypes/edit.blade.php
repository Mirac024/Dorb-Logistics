<x-layouts.app>
    <div class="mx-auto w-full max-w-5xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Vrachtwagentype bewerken
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Pas de gegevens van dit vrachtwagentype aan.
                </p>
            </div>

            <form method="POST" action="{{ route('trucktypes.update', $trucktype) }}" class="px-8 py-6">
                @csrf
                @method('PUT')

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

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-semibold text-gray-700">
                            Naam
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $trucktype->name) }}"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="capacity" class="mb-1 block text-sm font-semibold text-gray-700">
                            Capaciteit
                        </label>
                        <input
                            id="capacity"
                            name="capacity"
                            type="number"
                            value="{{ old('capacity', $trucktype->capacity) }}"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="license_type" class="mb-1 block text-sm font-semibold text-gray-700">
                            Rijbewijs type
                        </label>
                        <select
                            id="license_type"
                            name="license_type"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="">Selecteer type</option>
                            <option value="C" {{ old('license_type', $trucktype->license_type) == 'C' ? 'selected' : '' }}>
                                C
                            </option>
                            <option value="D" {{ old('license_type', $trucktype->license_type) == 'D' ? 'selected' : '' }}>
                                D
                            </option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3 md:pt-8">
                        <input
                            id="hasTrailer"
                            name="hasTrailer"
                            type="checkbox"
                            value="1"
                            {{ old('hasTrailer', $trucktype->hasTrailer) ? 'checked' : '' }}
                            class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >
                        <label for="hasTrailer" class="text-sm font-semibold text-gray-700">
                            Heeft trailer
                        </label>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <a
                        href="{{ route('trucktypes.index') }}"
                        class="text-sm font-medium text-gray-600 transition hover:text-indigo-600"
                    >
                        Terug naar overzicht
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Wijzigingen opslaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

<x-layouts.app>
    <div class="mx-auto w-full max-w-5xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Vrachtwagen bewerken
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Pas de gegevens van deze vrachtwagen aan.
                </p>
            </div>

            <form method="POST" action="{{ route('trucks.update', $truck) }}" class="px-8 py-6">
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
                        <label for="license_plate" class="mb-1 block text-sm font-semibold text-gray-700">
                            Kenteken
                        </label>
                        <input
                            id="license_plate"
                            name="license_plate"
                            type="text"
                            value="{{ old('license_plate', $truck->license_plate) }}"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="truck_type_id" class="mb-1 block text-sm font-semibold text-gray-700">
                            Vrachtwagentype
                        </label>
                        <select
                            id="truck_type_id"
                            name="truck_type_id"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="">Selecteer type</option>
                            @foreach ($truckTypes as $type)
                                <option value="{{ $type->id }}" {{ old('truck_type_id', $truck->truck_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <a
                        href="{{ route('trucks.index') }}"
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

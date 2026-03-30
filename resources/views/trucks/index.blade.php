<x-layouts.app>
    <div class="w-full max-w-7xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                            Vrachtwagens
                        </h1>
                        <p class="mt-2 text-sm text-gray-600">
                            Overzicht van alle vrachtwagens binnen het systeem.
                        </p>
                    </div>

                    <a href="{{ route('trucks.create') }}"
                       class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Nieuwe vrachtwagen toevoegen
                    </a>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Kenteken
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Capaciteit
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Rijbewijs
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Type
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Acties
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($trucks as $truck)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $truck->license_plate }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $truck->truckType->capacity }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $truck->truckType->license_type }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $truck->truckType->name }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium space-x-4">
                                    <a href="{{ route('trucks.edit', $truck) }}"
                                       class="text-indigo-600 hover:text-indigo-800">
                                        Bewerken
                                    </a>

                                    <form action="{{ route('trucks.destroy', $truck) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Weet je zeker dat je dit type wilt verwijderen?')"
                                                class="text-red-600 hover:text-red-800">
                                            Verwijderen
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">
                                    Geen vrachtwagens gevonden.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $trucks->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

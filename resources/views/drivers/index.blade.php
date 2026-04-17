<x-layouts.app>
    <div class="w-full max-w-7xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Chauffeurs</h1>
                        <p class="mt-2 text-sm text-gray-600">Overzicht van alle chauffeurs binnen het systeem.</p>
                    </div>
                    <a href="{{ route('drivers.create') }}"
                       class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Nieuwe chauffeur toevoegen
                    </a>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Voornaam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Achternaam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">E-mail</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Telefoon</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Rijbewijs</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">In dienst</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($drivers as $driver)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $driver->first_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $driver->last_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $driver->email }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $driver->phone_number }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if($driver->driverInformation && $driver->driverInformation->licenses)
                                            {{ implode(', ', $driver->driverInformation->licenses) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($driver->deleted_at)
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">Uit dienst</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-700">Actief</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $driver->created_at->format('d-m-Y') }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-medium space-x-4">
                                        <a href="{{ route('drivers.edit', $driver->id) }}"
                                           class="text-indigo-600 hover:text-indigo-800">
                                            Bewerken
                                        </a>
                                        <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Weet u zeker dat u {{ $driver->first_name }} {{ $driver->last_name }} wilt verwijderen?')"
                                                    class="text-red-600 hover:text-red-800">
                                                Verwijderen
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-6 text-center text-sm text-gray-500">
                                        Geen chauffeurs gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

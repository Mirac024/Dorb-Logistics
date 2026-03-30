<x-layouts.app>

<div class="p-6">

    <div class="mb-4">
        <a href="{{ route('drivers.create') }}"
           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2 rounded-lg shadow transition">
            <span class="text-lg font-bold">+</span>
            Chauffeur toevoegen
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

            <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3 text-left">Voornaam</th>
                <th class="px-6 py-3 text-left">Achternaam</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Telefoon</th>
                <th class="px-6 py-3 text-left">Rijbewijs</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">In dienst</th>
                <th class="px-6 py-3 text-left">Bewerken</th>
                <th class="px-6 py-3 text-left">Verwijderen</th>
            </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

            @forelse($drivers as $driver)

                <tr>

                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $driver->first_name }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $driver->last_name }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $driver->email }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $driver->phone_number }}
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $driver->driverInformation->license ?? '-' }}
                    </td>

                    <td class="px-6 py-4">
                        @if($driver->deleted_at)
                            <span class="text-red-500 font-semibold">Uit dienst</span>
                        @else
                            <span class="text-green-600 font-semibold">Actief</span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-gray-700">
                        {{ $driver->created_at->format('d-m-Y') }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('drivers.edit',$driver->id) }}"
                           class="text-blue-600 hover:text-blue-800 transform hover:scale-150 cursor-pointer transition duration-200">
                            ✏️
                        </a>
                    </td>

                    <td class="px-6 py-4 text-center">

                        <form action="{{ route('drivers.destroy',$driver->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button
                                class="text-red-600 hover:text-red-800 transform hover:scale-150 cursor-pointer transition duration-200"
                                onclick="return confirm('Weet u zeker dat u {{ $driver->first_name }} {{ $driver->last_name }} wilt verwijderen?')">
                                🗑️
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="9" class="text-center py-6 text-gray-500">
                        Geen chauffeurs gevonden
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>
    </div>

</div>

</x-layouts.app>
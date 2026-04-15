<x-layouts.app>
    <div class="w-full max-w-7xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                            Planners
                        </h1>
                        <p class="mt-2 text-sm text-gray-600">
                            Overzicht van alle planners binnen het systeem.
                        </p>
                    </div>

                    <a href="{{ route('planners.create') }}"
                       class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Nieuwe planner toevoegen
                    </a>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Voornaam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tussenvoegsel</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Achternaam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">E-mail</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Telefoonnummer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">IBAN</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aangemaakt op</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Acties</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($planners as $planner)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $planner->first_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $planner->infix }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $planner->last_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $planner->email }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $planner->phone_number }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $planner->iban }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $planner->created_at }}</td>

                                    <td class="px-6 py-4 text-right text-sm font-medium space-x-4">
                                        <a href="{{ route('planners.edit', $planner->id) }}"
                                           class="text-indigo-600 hover:text-indigo-800">
                                            Bewerken
                                        </a>

                                        <form action="{{ route('planners.destroy', $planner->id) }}"
                                              method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Weet u het zeker dat u {{ $planner->first_name }} {{ $planner->last_name }} wilt verwijderen?')"
                                                    class="text-red-600 hover:text-red-800">
                                                Verwijderen
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-6 text-center text-sm text-gray-500">
                                        Geen planners gevonden.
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

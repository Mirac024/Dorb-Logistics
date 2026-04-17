<x-layouts.app>
    <div class="w-full max-w-7xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Bedrijven</h1>
                        <p class="mt-2 text-sm text-gray-600">Overzicht van alle klanten binnen het systeem.</p>
                    </div>
                </div>
            </div>

            <div class="px-8 py-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Bedrijfsnaam</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">E-mail</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Telefoonnummer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Land</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Plaats</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Acties</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($companies as $company)
                                @php $primary = $company->addresses->firstWhere('pivot.is_primary', true) ?? $company->addresses->first(); @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $company->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $company->email }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $company->phone_number }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $company->country }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $primary->city ?? '-' }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-medium">
                                        <a href="{{ route('companies.show', $company) }}"
                                           class="text-indigo-600 hover:text-indigo-800">
                                            Bekijken
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-6 text-center text-sm text-gray-500">
                                        Geen bedrijven gevonden.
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

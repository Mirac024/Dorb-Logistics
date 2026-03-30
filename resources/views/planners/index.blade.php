<x-layouts.app>
    <div class="p-6">
        <div class="mb-4">
            <a href="planners/create"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2 rounded-lg shadow transition">
                <span class="text-lg font-bold">+</span>
                Nieuwe Planner
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">

                <thead class="bg-gray-100 text-gray-700 text-sm uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3 text-left">Voornaam</th>
                    <th class="px-6 py-3 text-left">TUssenvoegsel</th>
                    <th class="px-6 py-3 text-left">Achternaam</th>
                    <th class="px-6 py-3 text-left">email</th>
                    <th class="px-6 py-3 text-left">telefoonummer</th>
                    <th class="px-6 py-3 text-left">iban</th>
                    <th class="px-6 py-3 text-left">Aaanp.</th>
                    <th class="px-6 py-3 text-left">Verwij.</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                @foreach($planners as $planner)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $planner->first_name }}
                        </td>

                        <td class="px-6 py-4 text-gray-700">
                            {{ $planner->infix }}
                        </td>

                        <td class="px-6 py-4 text-gray-700">
                            {{ $planner->last_name }}
                        </td>

                        <td class="px-6 py-4 text-gray-700">
                            {{ $planner->email }}
                        </td>

                        <td class="px-6 py-4 text-gray-700">
                            {{ $planner->phone_number }}
                        </td>

                        <td class="px-6 py-4 text-gray-700">
                            {{ $planner->iban }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-3 whitespace-nowrap">
                                <a href="/planners/{{ $planner->id }}/edit" class="text-blue-600 hover:text-blue-800 transform hover:scale-150 cursor-pointer transition duration-200">
                                    ✏️
                                </a>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <form method="POST" action="/planners/{{ $planner->id }}">
                                @csrf
                                @method('DELETE')
                                <div class="flex justify-center items-center gap-3 whitespace-nowrap">
                                    <input type="hidden" name="id" value="{{ $planner->id }}">
                                    <button class="text-red-600 hover:text-red-800 transform hover:scale-150 cursor-pointer transition duration-200"
                                            onclick="return confirm('Weet u het zeker dat u {{ $planner->first_name}} {{$planner->last_name}} wilt verwijderen')">
                                        🗑️
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                            Geen planners gevonden.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>

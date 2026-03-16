<x-layouts.app>

    <div class="p-6">

        <div class="mb-4">
            <a href="/planners"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-4 py-2 rounded-lg shadow transition">
                <span class="text-lg font-bold"></span>
                Terug naar overzicht
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-y-auto p-6">
            <div class="mb-6">
                <span class="text-xl font-semibold">Planner aanpassen</span>
            </div>

            <form method="post" action="/planners/{{ $planner->id }}" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                @method('PATCH')

                <div class="flex flex-col">
                    <label class="mb-1 text-sm font-medium text-gray-700">Voornaam</label>
                    <input
                        value="{{ $planner->first_name }}"
                        type="text"
                        name="first_name"
                        class="px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           transition"
                        required
                    >
                </div>

                <div class="flex flex-col">
                    <label class="mb-1 text-sm font-medium text-gray-700">Tussenvogsel</label>
                    <input
                        value="{{ $planner->infix }}"
                        type="text"
                        name="infix"
                        class="px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           transition"
                    >
                </div>

                <div class="flex flex-col">
                    <label class="mb-1 text-sm font-medium text-gray-700">Achternaam</label>
                    <input
                        value="{{ $planner->last_name }}"
                        type="text"
                        name="last_name"
                        class="px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           transition"
                        required
                    >
                </div>

                <div class="flex flex-col">
                    <label class="mb-1 text-sm font-medium text-gray-700">Email</label>
                    <input
                        value="{{ $planner->email }}"
                        type="email"
                        name="email"
                        class="px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           transition"
                        required
                    >
                </div>

                <div class="flex flex-col">
                    <label class="mb-1 text-sm font-medium text-gray-700">Telefoon</label>
                    <input
                        value="{{ $planner->phone_number }}"
                        type="text"
                        name="phone_number"
                        placeholder="Telefoonnummer"
                        class="px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           transition"
                        required
                    >
                </div>

                <div class="flex flex-col">
                    <label class="mb-1 text-sm font-medium text-gray-700">IBAN</label>
                    <input
                        value="{{ $planner->iban }}"
                        type="text"
                        name="iban"
                        placeholder="IBAN"
                        class="px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-blue-500
                           transition"
                        required
                    >
                </div>

                <div class="md:col-span-2">
                    <button
                        class="px-6 py-2 bg-green-600 text-white rounded-lg
                           hover:bg-green-700 transition cursor-pointer">
                        Opslaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

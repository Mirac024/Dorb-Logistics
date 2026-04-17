<x-layouts.app>
    <div class="w-full max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Contactpersoon toevoegen</h1>
                        <p class="mt-2 text-sm text-gray-600">Voeg een nieuwe contactpersoon toe aan dit bedrijf.</p>
                    </div>
                    <a href="{{ route('companies.show', $company) }}"
                       class="inline-flex items-center rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                        Terug
                    </a>
                </div>
            </div>

            <div class="px-8 py-6">

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                        <ul class="list-disc pl-5 text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('companies.contacts.store', $company) }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="flex flex-col">
                            <label class="mb-1 text-sm font-medium text-gray-700">Voornaam *</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                   class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                        <div class="flex flex-col">
                            <label class="mb-1 text-sm font-medium text-gray-700">Tussenvoegsel</label>
                            <input type="text" name="infix" value="{{ old('infix') }}"
                                   class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                        <div class="flex flex-col">
                            <label class="mb-1 text-sm font-medium text-gray-700">Achternaam *</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                   class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                        <div class="flex flex-col">
                            <label class="mb-1 text-sm font-medium text-gray-700">E-mailadres *</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                        <div class="flex flex-col">
                            <label class="mb-1 text-sm font-medium text-gray-700">Telefoonnummer *</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                   class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Opslaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>

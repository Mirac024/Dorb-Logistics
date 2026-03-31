@extends('layout/app')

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
        <span class="text-xl font-semibold">Nieuw contact persoon toevoegen</span>
    </div>

    <form method="post" action="" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf
        @method('POST')

        <div class="flex flex-col">
            <label class="mb-1 text-sm font-medium text-gray-700">Voornaam</label>
            <input
                type="text"
                name="first_name"
                placeholder="Voornaam"
                class="px-4 py-2 border border-gray-300 rounded-lg
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition"
                required
            >
        </div>

        <div class="flex flex-col">
            <label class="mb-1 text-sm font-medium text-gray-700">Tussenvoegsel</label>
            <input
                type="text"
                name="infix"
                placeholder="Tussenvoegsel"
                class="px-4 py-2 border border-gray-300 rounded-lg
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition"
            >
        </div>

        <div class="flex flex-col">
            <label class="mb-1 text-sm font-medium text-gray-700">Achternaam</label>
            <input
                type="text"
                name="last_name"
                placeholder="Achternaam"
                class="px-4 py-2 border border-gray-300 rounded-lg
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition"
                required
            >
        </div>

        <div class="flex flex-col">
            <label class="mb-1 text-sm font-medium text-gray-700">Email</label>
            <input
                type="email"
                name="email"
                placeholder="email@example.com"
                class="px-4 py-2 border border-gray-300 rounded-lg
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition"
                required
            >
        </div>

        <div class="flex flex-col">
            <label class="mb-1 text-sm font-medium text-gray-700">Telefoon</label>
            <input
                type="text"
                name="phone_number"
                placeholder="Telefoonnummer"
                class="px-4 py-2 border border-gray-300 rounded-lg
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition"
                required
            >
        </div>

        <div class="w-full max-w-sm">
            <label for="company_id" class="block text-sm font-medium text-gray-700 mb-1">
                Kies een bedrijf
            </label>

            <select
                name="company_id"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm
               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
               text-gray-700"
            >
                <option disabled value="">-- Selecteer een bedrijf --</option>

                @foreach($companies as $company)
                    <option value="{{ $company->id }}">
                        {{ $company->name }}
                    </option>
                @endforeach

            </select>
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

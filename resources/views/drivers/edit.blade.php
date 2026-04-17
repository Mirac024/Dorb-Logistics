<x-layouts.app>
    <div class="w-full max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Chauffeur bewerken</h1>
                        <p class="mt-2 text-sm text-gray-600">Pas de gegevens aan van {{ $driver->first_name }} {{ $driver->last_name }}.</p>
                    </div>
                    <a href="{{ route('drivers.index') }}"
                       class="inline-flex items-center rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                        Terug naar overzicht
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

                @php
                    $info = $driver->driverInformation;
                    $currentLicenses = old('licenses', $info->licenses ?? []);
                @endphp

                @if ($info)
                    <div class="mb-6 flex flex-wrap gap-3">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold
                            {{ $info->isLicenseValid() ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $info->isLicenseValid() ? 'Rijbewijs geldig' : 'Rijbewijs verlopen of ontbreekt' }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold
                            {{ $info->isEligibleToWork() ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $info->isEligibleToWork() ? 'Geschikt om te werken' : 'Niet geschikt (B ontbreekt of verlopen)' }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold
                            {{ $info->canTowTrailer() ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $info->canTowTrailer() ? 'Mag aanhanger rijden (BE)' : 'Geen aanhangerbevoegdheid (BE ontbreekt)' }}
                        </span>
                    </div>
                @endif

                <form method="POST" action="{{ route('drivers.update', $driver->id) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- Persoonlijke gegevens --}}
                    <div>
                        <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Persoonlijke gegevens</h2>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">Voornaam *</label>
                                <input type="text" name="first_name" value="{{ old('first_name', $driver->first_name) }}"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">Tussenvoegsel</label>
                                <input type="text" name="infix" value="{{ old('infix', $driver->infix) }}"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">Achternaam *</label>
                                <input type="text" name="last_name" value="{{ old('last_name', $driver->last_name) }}"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">E-mailadres *</label>
                                <input type="email" name="email" value="{{ old('email', $driver->email) }}"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">Telefoonnummer *</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $driver->phone_number) }}"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                        </div>
                    </div>

                    {{-- Rijbewijs categorieën --}}
                    <div>
                        <h2 class="mb-1 text-sm font-semibold uppercase tracking-wider text-gray-500">Rijbewijs</h2>
                        <p class="mb-4 text-sm text-gray-500">
                            Rijbewijs <strong>B</strong> is verplicht. Rijbewijs <strong>BE</strong> is vereist voor een aanhanger.
                        </p>

                        @php
                            $licenseCategories = [
                                'Personenauto' => ['B' => 'B — Personenauto', 'BE' => 'BE — Personenauto met aanhanger', 'B96' => 'B96 — Personenauto met zware aanhanger (tot 4250 kg)'],
                                'Motorfiets'   => ['AM' => 'AM — Bromfiets / scooter', 'A1' => 'A1 — Lichte motorfiets (tot 125 cc)', 'A2' => 'A2 — Middelzware motorfiets', 'A' => 'A — Motorfiets (onbeperkt)'],
                                'Vrachtwagen'  => ['C1' => 'C1 — Lichte vrachtwagen (tot 7500 kg)', 'C1E' => 'C1E — Lichte vrachtwagen met aanhanger', 'C' => 'C — Vrachtwagen', 'CE' => 'CE — Vrachtwagen met aanhanger'],
                                'Bus'          => ['D1' => 'D1 — Kleine bus (tot 16 personen)', 'D1E' => 'D1E — Kleine bus met aanhanger', 'D' => 'D — Bus', 'DE' => 'DE — Bus met aanhanger'],
                                'Overig'       => ['T' => 'T — Trekker / landbouwvoertuig', 'G' => 'G — Motorrijtuig met beperkte snelheid'],
                            ];
                        @endphp

                        <div class="space-y-4">
                            @foreach ($licenseCategories as $group => $types)
                                <div>
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $group }}</p>
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach ($types as $value => $label)
                                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border p-2 transition hover:bg-gray-50
                                                {{ in_array($value, $currentLicenses) ? 'border-indigo-400 bg-indigo-50' : 'border-gray-200' }}">
                                                <input type="checkbox" name="licenses[]" value="{{ $value }}"
                                                       {{ in_array($value, $currentLicenses) ? 'checked' : '' }}
                                                       class="h-4 w-4 accent-indigo-600">
                                                <span class="text-sm {{ $value === 'B' ? 'font-semibold' : '' }}">{{ $label }}</span>
                                                @if ($value === 'B')
                                                    <span class="ml-auto rounded bg-indigo-600 px-1.5 py-0.5 text-xs text-white">Verplicht</span>
                                                @endif
                                                @if ($value === 'BE')
                                                    <span class="ml-auto rounded bg-amber-500 px-1.5 py-0.5 text-xs text-white">Aanhanger</span>
                                                @endif
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('licenses')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rijbewijsgegevens --}}
                    <div>
                        <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Rijbewijsgegevens</h2>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">Rijbewijsnummer *</label>
                                <input type="text" name="license_number" value="{{ old('license_number', $info->license_number ?? '') }}" placeholder="bijv. 1234567890"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                            </div>
                            <div class="flex flex-col">
                                <label class="mb-1 text-sm font-medium text-gray-700">Vervaldatum rijbewijs *</label>
                                <input type="date" name="license_expiry_date"
                                       value="{{ old('license_expiry_date', $info && $info->license_expiry_date ? $info->license_expiry_date->toDateString() : '') }}"
                                       class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                @error('license_expiry_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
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

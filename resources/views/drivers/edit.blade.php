<x-layouts.app>

<div class="max-w-5xl mx-auto mt-10 bg-white shadow-lg rounded-xl p-10">

<h2 class="text-3xl font-bold mb-8 text-center" style="color:#328586;">
Chauffeur Bewerken
</h2>

@if ($errors->any())
<div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
<ul class="list-disc pl-5">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

@php
$info = $driver->driverInformation;
$currentLicenses = old('licenses', $info->licenses ?? []);
$isValid = $info && $info->isLicenseValid();
$canTow  = $info && $info->canTowTrailer();
@endphp

@if ($info)
<div class="mb-6 flex gap-3 flex-wrap">
<span class="px-3 py-1 rounded-full text-sm font-semibold
    {{ $isValid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
    {{ $isValid ? 'Rijbewijs geldig' : 'Rijbewijs verlopen of ontbreekt' }}
</span>
<span class="px-3 py-1 rounded-full text-sm font-semibold
    {{ $info->isEligibleToWork() ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
    {{ $info->isEligibleToWork() ? 'Geschikt om te werken' : 'Niet geschikt (B ontbreekt of verlopen)' }}
</span>
<span class="px-3 py-1 rounded-full text-sm font-semibold
    {{ $canTow ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
    {{ $canTow ? 'Mag aanhanger rijden (BE)' : 'Geen aanhangerbevoegdheid (BE ontbreekt)' }}
</span>
</div>
@endif

<form method="POST" action="{{ route('drivers.update', $driver->id) }}">
@csrf
@method('PUT')


<h3 class="text-xl font-semibold mb-4" style="color:#328586;">
Persoonlijke gegevens
</h3>

<div class="grid grid-cols-2 gap-6 mb-10">

<div>
<label class="block font-semibold mb-1">Voornaam *</label>
<input type="text"
name="first_name"
value="{{ old('first_name', $driver->first_name) }}"
class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-[#328586] focus:outline-none">
</div>

<div>
<label class="block font-semibold mb-1">Tussenvoegsel</label>
<input type="text"
name="infix"
value="{{ old('infix', $driver->infix) }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

<div>
<label class="block font-semibold mb-1">Achternaam *</label>
<input type="text"
name="last_name"
value="{{ old('last_name', $driver->last_name) }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

<div>
<label class="block font-semibold mb-1">E-mailadres *</label>
<input type="email"
name="email"
value="{{ old('email', $driver->email) }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

<div>
<label class="block font-semibold mb-1">Telefoonnummer *</label>
<input type="text"
name="phone_number"
value="{{ old('phone_number', $driver->phone_number) }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

</div>


<h3 class="text-xl font-semibold mb-2" style="color:#328586;">
Rijbewijs
</h3>

<p class="text-sm text-gray-500 mb-4">
Rijbewijs <strong>B</strong> is verplicht om bij ons te werken.
Rijbewijs <strong>BE</strong> is vereist om een aanhanger te rijden.
</p>

<div class="mb-6">
<label class="block font-semibold mb-3">Rijbewijs categorieën * <span class="text-sm font-normal text-gray-500">(meerdere mogelijk)</span></label>

@php
$licenseCategories = [
    'Personenauto' => [
        'B'   => 'B — Personenauto',
        'BE'  => 'BE — Personenauto met aanhanger',
        'B96' => 'B96 — Personenauto met zware aanhanger (tot 4250 kg)',
    ],
    'Motorfiets' => [
        'AM' => 'AM — Bromfiets / scooter',
        'A1' => 'A1 — Lichte motorfiets (tot 125 cc)',
        'A2' => 'A2 — Middelzware motorfiets',
        'A'  => 'A — Motorfiets (onbeperkt)',
    ],
    'Vrachtwagen' => [
        'C1'  => 'C1 — Lichte vrachtwagen (tot 7500 kg)',
        'C1E' => 'C1E — Lichte vrachtwagen met aanhanger',
        'C'   => 'C — Vrachtwagen',
        'CE'  => 'CE — Vrachtwagen met aanhanger',
    ],
    'Bus' => [
        'D1'  => 'D1 — Kleine bus (tot 16 personen)',
        'D1E' => 'D1E — Kleine bus met aanhanger',
        'D'   => 'D — Bus',
        'DE'  => 'DE — Bus met aanhanger',
    ],
    'Overig' => [
        'T' => 'T — Trekker / landbouwvoertuig',
        'G' => 'G — Motorrijtuig met beperkte snelheid',
    ],
];
@endphp

@foreach ($licenseCategories as $group => $types)
<div class="mb-4">
<p class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">{{ $group }}</p>
<div class="grid grid-cols-2 gap-2">
@foreach ($types as $value => $label)
<label class="flex items-center gap-2 p-2 border rounded-lg cursor-pointer hover:bg-gray-50
    {{ in_array($value, $currentLicenses) ? 'border-[#328586] bg-[#f0fafa]' : 'border-gray-200' }}
    {{ $value === 'B' ? 'font-semibold' : '' }}">
<input type="checkbox"
    name="licenses[]"
    value="{{ $value }}"
    {{ in_array($value, $currentLicenses) ? 'checked' : '' }}
    class="w-4 h-4 accent-[#328586]">
<span class="text-sm">{{ $label }}</span>
@if ($value === 'B')
<span class="ml-auto text-xs text-white px-1.5 py-0.5 rounded" style="background:#328586;">Verplicht</span>
@endif
@if ($value === 'BE')
<span class="ml-auto text-xs text-white px-1.5 py-0.5 rounded" style="background:#e08a00;">Aanhanger</span>
@endif
</label>
@endforeach
</div>
</div>
@endforeach

@error('licenses')
<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror
</div>


<div class="grid grid-cols-2 gap-6 mb-10">

<div>
<label class="block font-semibold mb-1">Rijbewijsnummer *</label>
<input type="text"
name="license_number"
value="{{ old('license_number', $info->license_number ?? '') }}"
placeholder="bijv. 1234567890"
class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-[#328586] focus:outline-none">
</div>

<div>
<label class="block font-semibold mb-1">Vervaldatum rijbewijs *</label>
<input type="date"
name="license_expiry_date"
value="{{ old('license_expiry_date', $info && $info->license_expiry_date ? $info->license_expiry_date->toDateString() : '') }}"
class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-[#328586] focus:outline-none">
@error('license_expiry_date')
<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror
</div>

</div>


<div class="flex justify-between mt-8">

<a href="{{ route('drivers.index') }}"
class="px-6 py-3 rounded-lg text-white font-semibold"
style="background:#328586;">
Terug
</a>

<button type="submit"
class="px-8 py-3 rounded-lg text-white font-semibold shadow"
style="background:#58dd0f;">
Opslaan
</button>

</div>

</form>

</div>

</x-layouts.app>

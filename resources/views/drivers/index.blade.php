@extends('layout.app')

@section('content')

<div class="max-w-7xl mx-auto mt-10">

<div class="flex justify-between items-center mb-6">

<h1 class="text-3xl font-bold" style="color:#328586;">
Chauffeurs
</h1>

<a href="{{ route('drivers.create') }}"
class="px-5 py-2 text-white rounded-lg shadow"
style="background:#58dd0f;">
+ Chauffeur toevoegen
</a>

</div>


<div class="bg-white shadow rounded-lg overflow-x-auto">

<table class="w-full text-left">

<thead style="background:#328586;" class="text-white">

<tr>
<th class="p-3">Voornaam</th>
<th class="p-3">Achternaam</th>
<th class="p-3">Email</th>
<th class="p-3">Telefoon</th>
<th class="p-3">Rijbewijs</th>
<th class="p-3">Status</th>
<th class="p-3">In dienst</th>
<th class="p-3">Acties</th>
</tr>

</thead>

<tbody>

@forelse($drivers as $driver)

<tr class="border-b hover:bg-gray-50">

<td class="p-3">
{{ $driver->first_name }}
</td>

<td class="p-3">
{{ $driver->last_name }}
</td>

<td class="p-3">
{{ $driver->email }}
</td>

<td class="p-3">
{{ $driver->phone_number }}
</td>

<td class="p-3">
{{ $driver->driverInformation->license ?? '-' }}
</td>

<td class="p-3">

@if($driver->deleted_at)
<span class="text-red-500 font-semibold">Uit dienst</span>
@else
<span class="text-green-600 font-semibold">Actief</span>
@endif

</td>

<td class="p-3">
{{ $driver->created_at->format('d-m-Y') }}
</td>

<td class="p-3 flex gap-2">

<a href="{{ route('drivers.edit',$driver->id) }}"
class="px-3 py-1 text-white rounded"
style="background:#328586;">
Bewerken
</a>

<form action="{{ route('drivers.destroy',$driver->id) }}" method="POST">
@csrf
@method('DELETE')

<button class="px-3 py-1 bg-red-500 text-white rounded">
Verwijderen
</button>

</form>

</td>

</tr>

@empty

<tr>
<td colspan="8" class="text-center p-6 text-gray-500">
Geen chauffeurs gevonden
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection
@extends('layout.app')

@section('content')

<div class="max-w-5xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">

<h2 class="text-2xl font-bold mb-6 text-center" style="color:#328586;">
Chauffeur Bewerken
</h2>

@if ($errors->any())
<div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form method="POST" action="{{ route('drivers.update',$driver->id) }}">
@csrf
@method('PUT')

<div class="grid grid-cols-2 gap-4">

<div>
<label class="block font-medium">Voornaam</label>
<input type="text"
name="first_name"
value="{{ old('first_name',$driver->first_name) }}"
class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Tussenvoegsel</label>
<input type="text"
name="infix"
value="{{ old('infix',$driver->infix) }}"
class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Achternaam</label>
<input type="text"
name="last_name"
value="{{ old('last_name',$driver->last_name) }}"
class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">E-mailadres</label>
<input type="email"
name="email"
value="{{ old('email',$driver->email) }}"
class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Telefoonnummer</label>
<input type="text"
name="phone_number"
value="{{ old('phone_number',$driver->phone_number) }}"
class="w-full border rounded p-2">
</div>

</div>


<h3 class="text-xl font-semibold mt-8 mb-4" style="color:#328586;">
Rijbewijs
</h3>

<div class="max-w-sm">

<select name="license" class="w-full border rounded p-2">

<option value="">Selecteer</option>

<option value="C"
{{ old('license',$driver->driverInformation->license) == 'C' ? 'selected' : '' }}>
C
</option>

<option value="D"
{{ old('license',$driver->driverInformation->license) == 'D' ? 'selected' : '' }}>
D
</option>

</select>

</div>


<div class="mt-8 flex justify-between">

<a href="{{ route('drivers.index') }}"
class="px-4 py-2 rounded text-white"
style="background:#328586;">
Terug
</a>

<button type="submit"
class="px-6 py-2 rounded text-white font-semibold"
style="background:#58dd0f;">
Opslaan
</button>

</div>

</form>

</div>

@endsection
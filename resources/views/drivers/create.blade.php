@extends('layout.app')

@section('content')

<div class="max-w-5xl mx-auto mt-10 bg-white shadow-lg rounded-xl p-10">

<h2 class="text-3xl font-bold mb-8 text-center" style="color:#328586;">
Nieuwe Chauffeur Toevoegen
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

<form method="POST" action="{{ route('drivers.store') }}">
@csrf


<h3 class="text-xl font-semibold mb-4" style="color:#328586;">
Persoonlijke gegevens
</h3>

<div class="grid grid-cols-2 gap-6 mb-10">

<div>
<label class="block font-semibold mb-1">Voornaam *</label>
<input type="text"
name="first_name"
value="{{ old('first_name') }}"
class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-[#328586] focus:outline-none">
</div>

<div>
<label class="block font-semibold mb-1">Tussenvoegsel</label>
<input type="text"
name="infix"
value="{{ old('infix') }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

<div>
<label class="block font-semibold mb-1">Achternaam *</label>
<input type="text"
name="last_name"
value="{{ old('last_name') }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

<div>
<label class="block font-semibold mb-1">E-mailadres *</label>
<input type="email"
name="email"
value="{{ old('email') }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

<div>
<label class="block font-semibold mb-1">Telefoonnummer *</label>
<input type="text"
name="phone_number"
value="{{ old('phone_number') }}"
class="w-full border border-gray-300 rounded-lg p-3">
</div>

</div>


<h3 class="text-xl font-semibold mb-4" style="color:#328586;">
Rijbewijs
</h3>

<div class="grid grid-cols-2 gap-6 mb-10">

<div>
<label class="block font-semibold mb-1">Rijbewijs type *</label>

<select name="license"
class="w-full border border-gray-300 rounded-lg p-3">

<option value="">Selecteer</option>

<option value="C" {{ old('license') == 'C' ? 'selected' : '' }}>
C
</option>

<option value="D" {{ old('license') == 'D' ? 'selected' : '' }}>
D
</option>

</select>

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
Chauffeur Opslaan
</button>

</div>

</form>

</div>

@endsection
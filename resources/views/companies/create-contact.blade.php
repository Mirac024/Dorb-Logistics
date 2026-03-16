@extends('layout.app')

@section('content')

<div class="max-w-4xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">

<h2 class="text-2xl font-bold mb-6 text-center" style="color:#328586;">
Contactpersoon toevoegen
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
<form method="POST" action="{{ route('companies.contacts.store', $company) }}">
@csrf

<div class="grid grid-cols-2 gap-4">

<div>
<label class="block font-medium">Voornaam</label>
<input type="text" name="first_name" class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Tussenvoegsel</label>
<input type="text" name="infix" class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Achternaam</label>
<input type="text" name="last_name" class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Email</label>
<input type="email" name="email" class="w-full border rounded p-2">
</div>

<div>
<label class="block font-medium">Telefoonnummer</label>
<input type="text" name="phone_number" class="w-full border rounded p-2">
</div>

</div>

<div class="mt-8 flex justify-between">

<a href="{{ route('companies.index') }}"
class="px-4 py-2 text-white rounded"
style="background:#328586;">
Terug
</a>

<button type="submit"
class="px-6 py-2 text-white rounded font-semibold"
style="background:#58dd0f;">
Opslaan
</button>

</div>

</form>

</div>

@endsection
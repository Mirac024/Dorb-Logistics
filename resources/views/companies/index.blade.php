@extends('layout.app')

@section('content')

<div class="max-w-7xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">

<h2 class="text-2xl font-bold mb-6 text-center" style="color:#328586;">
Companies
</h2>


<div class="overflow-x-auto">

<table class="w-full border-collapse">

<thead style="background:#328586;" class="text-white">
<tr>
<th class="p-3 text-left">ID</th>
<th class="p-3 text-left">Name</th> 
<th class="p-3 text-left">Email</th>
<th class="p-3 text-left">IBAN</th>
<th class="p-3 text-left">VAT</th>
<th class="p-3 text-left">Business ID</th>
<th class="p-3 text-left">Country</th>
<th class="p-3 text-left">Phone</th>
<th class="p-3 text-left">Contact</th>
</tr>
</thead>

<tbody>

@foreach($companies as $company)

<tr class="border-b hover:bg-gray-50">

<td class="p-3 font-semibold" style="color:#58dd0f;">
{{ $company->id }}
</td>

<td class="p-3">
{{ $company->name }}
</td>

<td class="p-3">
{{ $company->email }}
</td>

<td class="p-3 text-gray-600">
{{ $company->iban }}
</td>

<td class="p-3">
<span class="px-3 py-1 rounded text-white text-sm"
style="background:#58dd0f;">
{{ $company->vat_number }}
</span>
</td>

<td class="p-3">
{{ $company->business_id }}
</td>

<td class="p-3">
{{ $company->country }}
</td>

<td class="p-3">
{{ $company->phone_number }}
</td>

<td class="p-3">
<a href="{{ route('companies.contacts.create', $company->id) }}"
class="px-3 py-1 text-white rounded"
style="background:#58dd0f;">
Contact toevoegen
</a>
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection
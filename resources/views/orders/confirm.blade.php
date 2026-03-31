<x-layouts.app>
<div class="max-w-lg mx-auto py-10 px-4">

    <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
            style="background-color: #58dd0f1a;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="16" width="20" height="4" rx="1"/>
                <rect x="4" y="10" width="16" height="6" rx="1"/>
                <rect x="6" y="4" width="12" height="6" rx="1"/>
            </svg>
        </div>
        <div>
            <h1 class="text-xl font-semibold text-gray-900">Bestelling bevestigen</h1>
            <p class="text-xs text-gray-400 mt-0.5">Controleer de gegevens voor je bestelling plaatst</p>
        </div>
    </div>

    <div class="border rounded-xl divide-y mb-6">
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Leverdatum</span>
            <span class="font-medium">{{ \Carbon\Carbon::parse($delivery_date)->translatedFormat('d F Y') }}</span>
        </div>
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Aantal pallets</span>
            <span class="font-medium">{{ $quantity }}</span>
        </div>
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Leverlocatie</span>
            <span class="font-medium text-right">
                {{ $address->address->street }} {{ $address->address->house_number }}{{ $address->address->house_number_suffix }}, {{ $address->address->city }}
            </span>
        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('orders.create') }}"
            class="flex-1 text-center border text-sm font-medium py-2.5 rounded-xl hover:bg-gray-50 transition">
            ← Terug
        </a>

        <form action="{{ route('orders.store') }}" method="POST" class="flex-1">
            @csrf
            <input type="hidden" name="delivery_date"      value="{{ $delivery_date }}">
            <input type="hidden" name="quantity"           value="{{ $quantity }}">
            <input type="hidden" name="company_address_id" value="{{ $company_address_id }}">
            <button type="submit"
                class="w-full text-white text-sm font-medium py-2.5 rounded-xl hover:opacity-90 transition"
                style="background-color: #328586;">
                Bestelling plaatsen
            </button>
        </form>
    </div>
</div>
</x-layouts.app>
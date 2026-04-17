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
            <h1 class="text-xl font-semibold text-gray-900">Nieuwe bestelling</h1>
            <p class="text-xs text-gray-400 mt-0.5">Vul de gegevens in om pallets te bestellen</p>
        </div>
    </div>

    <form action="{{ route('orders.confirm') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Leverdatum</label>
            <input type="date" name="delivery_date"
                min="{{ now()->addDays(3)->toDateString() }}"
                value="{{ old('delivery_date') }}"
                class="w-full border rounded-xl px-3 py-2 text-sm @error('delivery_date') border-red-500 @enderror"
                required>
            @error('delivery_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">
                Aantal pallets
                <span class="text-gray-400 font-normal">(max. {{ $maxPallets }})</span>
            </label>
            <input type="number" name="quantity"
                min="1" max="{{ $maxPallets }}"
                value="{{ old('quantity', 1) }}"
                class="w-full border rounded-xl px-3 py-2 text-sm @error('quantity') border-red-500 @enderror"
                required>
            @error('quantity') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Leverlocatie</label>
            <select name="company_address_id"
                class="w-full border rounded-xl px-3 py-2 text-sm @error('company_address_id') border-red-500 @enderror"
                required>
                <option value="">-- Selecteer locatie --</option>
                @foreach ($addresses as $companyAddress)
                    <option value="{{ $companyAddress->id }}" {{ old('company_address_id') == $companyAddress->id ? 'selected' : '' }}>
                        {{ $companyAddress->company->name }} — {{ $companyAddress->address->street }} {{ $companyAddress->address->house_number }}, {{ $companyAddress->address->city }}
                    </option>
                @endforeach
            </select>
            @error('company_address_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
            class="w-full text-white text-sm font-medium py-2.5 rounded-xl hover:opacity-90 transition"
            style="background-color: #328586;">
            Doorgaan →
        </button>
    </form>
</div>
</x-layouts.app>

<x-layouts.app>
<div class="max-w-2xl mx-auto py-10 px-4">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-8">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" style="background-color: #3285861a;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-semibold text-gray-900">{{ $invoice->invoice_number }}</h1>
                <p class="text-xs text-gray-400 mt-0.5">Aangemaakt op {{ $invoice->created_at->translatedFormat('d F Y') }}</p>
            </div>
        </div>
        @if ($invoice->status === 'paid')
            <span class="text-xs font-medium px-3 py-1 rounded-full" style="background-color: #58dd0f1a; color: #58dd0f;">Betaald</span>
        @else
            <span class="text-xs font-medium px-3 py-1 rounded-full" style="background-color: #fee2e2; color: #ef4444;">Onbetaald</span>
        @endif
    </div>

    {{-- Bedrijfsgegevens --}}
    <div class="border rounded-xl p-5 mb-4">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Factuur aan</p>
        <p class="text-sm font-semibold text-gray-900">{{ $invoice->company->name }}</p>
        <p class="text-sm text-gray-500">{{ $invoice->company->email }}</p>
        <p class="text-sm text-gray-500">{{ $invoice->company->phone_number }}</p>
        <p class="text-sm text-gray-500 mt-1">KVK: {{ $invoice->company->business_id }}</p>
        <p class="text-sm text-gray-500">BTW: {{ $invoice->company->vat_number }}</p>
        <p class="text-sm text-gray-500">IBAN: {{ $invoice->company->iban }}</p>
    </div>

    {{-- Bestelgegevens --}}
    <div class="border rounded-xl divide-y mb-4">
        <div class="px-5 py-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Bestelgegevens</p>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Bestelling</span>
            <a href="{{ route('orders.show', $invoice->order) }}" class="text-sm font-medium" style="color: #328586;">#{{ $invoice->order->id }}</a>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Leverdatum</span>
            <span class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($invoice->order->delivery_date)->translatedFormat('d F Y') }}</span>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Leverlocatie</span>
            <span class="text-sm font-medium text-gray-900 text-right">
                {{ $invoice->order->companyAddress->address->street }} {{ $invoice->order->companyAddress->address->house_number }},
                {{ $invoice->order->companyAddress->address->postal_code }} {{ $invoice->order->companyAddress->address->city }},
                {{ $invoice->order->companyAddress->address->country }}
            </span>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Status bestelling</span>
            <span class="text-sm font-medium text-gray-900 capitalize">{{ $invoice->order->status }}</span>
        </div>
    </div>

    {{-- Prijsopbouw --}}
    @php
        $qty       = $invoice->order->quantity;
        $km        = $invoice->order->travel_distance;
        $country   = $invoice->order->companyAddress->address->country ?? 'NL';
        $surcharge = ['NL' => 0, 'DE' => 25, 'BE' => 15, 'LU' => 20][$country] ?? 0;
        $rate      = match(true) {
            $qty === 1  => 0.50,
            $qty <= 3   => 0.45,
            $qty <= 5   => 0.40,
            default     => 0.35,
        };
        $subtotal = $km * $rate * $qty;
    @endphp

    <div class="border rounded-xl divide-y mb-4">
        <div class="px-5 py-3">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Prijsopbouw</p>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Afstand</span>
            <span class="text-sm text-gray-900">{{ $km }} km</span>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Aantal pallets</span>
            <span class="text-sm text-gray-900">{{ $qty }}</span>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Tarief per km per pallet</span>
            <span class="text-sm text-gray-900">€ {{ number_format($rate, 2, ',', '.') }}</span>
        </div>
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Subtotaal ({{ $km }} km × € {{ number_format($rate, 2, ',', '.') }} × {{ $qty }} pallets)</span>
            <span class="text-sm text-gray-900">€ {{ number_format($subtotal, 2, ',', '.') }}</span>
        </div>
        @if ($surcharge > 0)
        <div class="flex justify-between px-5 py-3">
            <span class="text-sm text-gray-500">Landtoeslag ({{ $country }})</span>
            <span class="text-sm text-gray-900">€ {{ number_format($surcharge, 2, ',', '.') }}</span>
        </div>
        @endif
        <div class="flex justify-between px-5 py-4">
            <span class="text-sm font-semibold text-gray-900">Totaalbedrag</span>
            <span class="text-sm font-semibold" style="color: #328586;">€ {{ number_format($invoice->order->price, 2, ',', '.') }}</span>
        </div>
    </div>

    <a href="{{ route('invoices.index') }}"
        class="mt-6 block text-center text-sm text-gray-500 hover:text-gray-700">
        ← Terug naar facturen
    </a>
</div>
</x-layouts.app>

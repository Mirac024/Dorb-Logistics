<x-layouts.app>
<div class="max-w-lg mx-auto py-10 px-4">

    @if (session('success'))
        <div class="mb-6 text-sm rounded-xl px-4 py-3 border"
            style="background-color: #58dd0f1a; border-color: #58dd0f; color: #328586;">
            {{ session('success') }}
        </div>
    @endif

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
            <h1 class="text-xl font-semibold text-gray-900">Bestelling #{{ $order->id }}</h1>
            <p class="text-xs text-gray-400 mt-0.5">Geplaatst op {{ $order->created_at->translatedFormat('d F Y') }}</p>
        </div>
    </div>

    <div class="border rounded-xl divide-y mb-6">
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Status</span>
            @php
                $statusConfig = [
                    'pending'     => ['label' => 'In afwachting', 'bg' => '#58dd0f1a', 'color' => '#328586'],
                    'in_progress' => ['label' => 'In behandeling', 'bg' => '#3285861a', 'color' => '#328586'],
                    'completed'   => ['label' => 'Afgerond',       'bg' => '#58dd0f1a', 'color' => '#58dd0f'],
                ];
                $s = $statusConfig[$order->status] ?? ['label' => $order->status, 'bg' => '#f3f4f6', 'color' => '#6b7280'];
            @endphp
            <span class="text-xs font-medium px-3 py-1 rounded-full"
                style="background-color: {{ $s['bg'] }}; color: {{ $s['color'] }};">
                {{ $s['label'] }}
            </span>
        </div>
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Leverdatum</span>
            <span class="font-medium">{{ \Carbon\Carbon::parse($order->delivery_date)->translatedFormat('d F Y') }}</span>
        </div>
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Aantal pallets</span>
            <span class="font-medium">{{ $order->quantity }}</span>
        </div>
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Leverlocatie</span>
            <span class="font-medium text-right">
                {{ $order->companyAddress->address->street }} {{ $order->companyAddress->address->house_number }}{{ $order->companyAddress->address->house_number_suffix }},
                {{ $order->companyAddress->address->city }}
            </span>
        </div>
        <div class="flex justify-between px-4 py-3 text-sm">
            <span class="text-gray-500">Prijs</span>
            <span class="font-medium">€ {{ number_format($order->price, 2, ',', '.') }}</span>
        </div>
    </div>

    @if ($order->invoice)
        <a href="{{ route('invoices.show', $order->invoice) }}"
            class="block text-center text-sm font-medium py-2.5 rounded-xl border mb-3 transition hover:bg-gray-50"
            style="color: #328586; border-color: #328586;">
            Factuur bekijken
        </a>
    @endif

    <a href="{{ route('orders.create') }}"
        class="block text-center text-sm font-medium py-2.5 rounded-xl transition hover:opacity-90"
        style="background-color: #328586; color: white;">
        + Nieuwe bestelling
    </a>
</div>
</x-layouts.app>
<x-layouts.app>
<div class="max-w-3xl mx-auto py-10 px-4">

    <div class="mb-8">
        <h1 class="text-xl font-semibold text-gray-900">Alle bestellingen</h1>
        <p class="text-xs text-gray-400 mt-0.5">Overzicht van alle palletleveringen</p>
    </div>

    {{-- Vrije vrachtwagens --}}
    <div class="mb-8 border rounded-xl p-5">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Vrije vrachtwagens</h2>
        @forelse ($freeTrucks as $truck)
            <div class="flex items-center justify-between py-2 border-b last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: #3285861a;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $truck->license_plate }}</p>
                        <p class="text-xs text-gray-400">{{ $truck->truckType->name ?? '—' }}</p>
                    </div>
                </div>
                <span class="text-sm font-semibold" style="color: #328586;">
                    {{ $truck->truckType->capacity ?? 0 }} pallets
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Geen vrije vrachtwagens beschikbaar.</p>
        @endforelse
    </div>

    {{-- Filters --}}
    <div class="flex gap-2 mb-6">
        <a href="{{ route('manager.orders.index') }}"
            class="text-sm px-4 py-1.5 rounded-full border transition"
            style="{{ !request('filter') ? 'background-color: #328586; color: white; border-color: #328586;' : 'color: #6b7280;' }}">
            Alle
        </a>
        <a href="{{ route('manager.orders.index', ['filter' => 'delivered']) }}"
            class="text-sm px-4 py-1.5 rounded-full border transition"
            style="{{ request('filter') === 'delivered' ? 'background-color: #328586; color: white; border-color: #328586;' : 'color: #6b7280;' }}">
            Bezorgd
        </a>
        <a href="{{ route('manager.orders.index', ['filter' => 'not_delivered']) }}"
            class="text-sm px-4 py-1.5 rounded-full border transition"
            style="{{ request('filter') === 'not_delivered' ? 'background-color: #328586; color: white; border-color: #328586;' : 'color: #6b7280;' }}">
            Niet bezorgd
        </a>
    </div>

    @forelse ($orders as $order)
        <a href="{{ route('orders.show', $order) }}"
            class="flex items-center justify-between border rounded-xl px-5 py-4 mb-3 hover:bg-gray-50 transition group">

            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                    style="background-color: #58dd0f1a;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="16" width="20" height="4" rx="1"/>
                        <rect x="4" y="10" width="16" height="6" rx="1"/>
                        <rect x="6" y="4" width="12" height="6" rx="1"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Bestelling #{{ $order->id }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $order->quantity }} pallets ·
                        {{ \Carbon\Carbon::parse($order->delivery_date)->translatedFormat('d F Y') }} ·
                        {{ $order->companyAddress->address->street }} {{ $order->companyAddress->address->house_number }}, {{ $order->companyAddress->address->city }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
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
                <svg class="w-4 h-4 text-gray-300 group-hover:text-gray-400 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
    @empty
        <div class="text-center py-16 border rounded-xl">
            <div class="w-12 h-12 rounded-xl mx-auto mb-4 flex items-center justify-center" style="background-color: #58dd0f1a;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="16" width="20" height="4" rx="1"/>
                    <rect x="4" y="10" width="16" height="6" rx="1"/>
                    <rect x="6" y="4" width="12" height="6" rx="1"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Geen bestellingen gevonden</p>
            <p class="text-xs text-gray-400 mt-1">Pas de filter aan om andere bestellingen te zien.</p>
        </div>
    @endforelse
</div>
</x-layouts.app>
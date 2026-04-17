<x-layouts.app>
<div class="max-w-2xl mx-auto py-10 px-4">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Bestellingen</h1>
            <p class="text-sm text-gray-400 mt-0.5">Overzicht van alle palletleveringen</p>
        </div>
        <a href="{{ route('orders.create') }}"
            style="background-color: #328586;"
            class="text-white text-sm font-medium px-4 py-2.5 rounded-xl hover:opacity-90 transition">
            + Nieuwe bestelling
        </a>
    </div>

    @forelse ($orders as $order)
        <a href="{{ route('orders.show', $order) }}"
            class="flex items-center justify-between border rounded-xl px-5 py-4 mb-3 hover:bg-gray-50 transition group">

            <div class="flex items-center gap-4">
                {{-- Pallet icoon --}}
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
                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->quantity }} pallets · {{ \Carbon\Carbon::parse($order->delivery_date)->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @php
                    $statusConfig = [
                        'pending'     => ['label' => 'In afwachting', 'bg' => '#58dd0f1a', 'color' => '#328586'],
                        'in_progress' => ['label' => 'In behandeling', 'bg' => '#328586' . '1a', 'color' => '#328586'],
                        'completed'   => ['label' => 'Afgerond', 'bg' => '#58dd0f1a', 'color' => '#58dd0f'],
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
            <p class="text-sm font-medium text-gray-900">Nog geen bestellingen</p>
            <p class="text-xs text-gray-400 mt-1">Plaats je eerste bestelling via de knop hierboven.</p>
        </div>
    @endforelse
</div>
</x-layouts.app>
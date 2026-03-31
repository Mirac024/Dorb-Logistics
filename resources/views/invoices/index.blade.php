<x-layouts.app>
<div class="max-w-3xl mx-auto py-10 px-4">

    <div class="mb-8">
        <h1 class="text-xl font-semibold text-gray-900">Facturen</h1>
        <p class="text-xs text-gray-400 mt-0.5">Overzicht van al uw facturen en betalingen</p>
    </div>

    @forelse ($invoices as $invoice)
        <a href="{{ route('invoices.show', $invoice) }}"
            class="flex items-center justify-between border rounded-xl px-5 py-4 mb-3 hover:bg-gray-50 transition group">

            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                    style="background-color: #3285861a;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $invoice->invoice_number }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $invoice->order->quantity }} pallets ·
                        {{ \Carbon\Carbon::parse($invoice->order->delivery_date)->translatedFormat('d F Y') }} ·
                        € {{ number_format($invoice->order->price, 2, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if ($invoice->status === 'paid')
                    <span class="text-xs font-medium px-3 py-1 rounded-full" style="background-color: #58dd0f1a; color: #58dd0f;">Betaald</span>
                @else
                    <span class="text-xs font-medium px-3 py-1 rounded-full" style="background-color: #fee2e2; color: #ef4444;">Onbetaald</span>
                @endif
                <svg class="w-4 h-4 text-gray-300 group-hover:text-gray-400 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
    @empty
        <div class="text-center py-16 border rounded-xl">
            <div class="w-12 h-12 rounded-xl mx-auto mb-4 flex items-center justify-center" style="background-color: #3285861a;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#328586" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Geen facturen gevonden</p>
            <p class="text-xs text-gray-400 mt-1">Facturen verschijnen hier zodra u een bestelling plaatst.</p>
        </div>
    @endforelse
</div>
</x-layouts.app>

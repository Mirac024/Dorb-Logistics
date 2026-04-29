<x-layouts.app>
    <div class="container mx-auto px-6 py-6">

        <h1 class="text-3xl font-bold mb-6">Mijn routes</h1>

        {{-- Filters --}}
        <div class="flex gap-2 mb-6">
            <a href="{{ route('routes.index', ['filter' => 'today']) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
                      {{ $filter === 'today' ? 'bg-indigo-600 text-white' : 'bg-white border text-gray-600 hover:bg-indigo-50' }}">
                Vandaag
            </a>
            <a href="{{ route('routes.index', ['filter' => 'future']) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
                      {{ $filter === 'future' ? 'bg-indigo-600 text-white' : 'bg-white border text-gray-600 hover:bg-indigo-50' }}">
                Toekomst
            </a>
            <a href="{{ route('routes.index', ['filter' => 'past']) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition
                      {{ $filter === 'past' ? 'bg-indigo-600 text-white' : 'bg-white border text-gray-600 hover:bg-indigo-50' }}">
                Verleden
            </a>
        </div>

        @if($routes->isEmpty())
            <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                Geen routes gevonden voor deze periode.
            </div>
        @else
            <div class="space-y-4">
                @foreach($routes as $route)
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <span class="text-lg font-semibold text-gray-800">
                                    Route #{{ $route->id }}
                                </span>
                                                        <span class="ml-3 text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($route->starts_at)->format('d-m-Y') }}
                                </span>
                                                    </div>

                                                    <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $route->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst($route->status ?? 'gepland') }}
                                </span>
                            </div>
                        </div>

                        <ol class="space-y-2">
                            @foreach($route->orders->sortBy('pivot_sequence') as $order)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 w-6 h-6 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold flex-shrink-0">
                                        {{ $order->pivot->sequence }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $order->companyAddress->address->street }}
                                            {{ $order->companyAddress->address->house_number }},
                                            {{ $order->companyAddress->address->city }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Leverdatum: {{ \Carbon\Carbon::parse($order->delivery_date)->format('d-m-Y') }}
                                            &bull; {{ $order->quantity }} pallets
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-layouts.app>

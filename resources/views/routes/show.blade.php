<x-layouts.app>
    <div class="container mx-auto px-6 py-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Route #{{ $route->id }}
                </h1>
                <p class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($route->starts_at)->format('d-m-Y') }}
                </p>
            </div>

            <a href="{{ route('routes.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 hover:bg-gray-200 transition">
                ← Terug
            </a>
        </div>

        {{-- Status --}}
        <div class="mb-6">
            <span class="px-3 py-1 rounded-full text-xs font-medium
                {{ $route->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                {{ ucfirst($route->status ?? 'gepland') }}
            </span>
        </div>

        {{-- Orders timeline --}}
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-800">
                Stops in deze route
            </h2>

            <ol class="space-y-6">
                @foreach($route->orders as $order)
                    <li class="flex gap-4">
                        {{-- sequence bubble --}}
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-sm font-bold">
                                {{ $order->pivot->sequence }}
                            </div>
                        </div>

                        {{-- content --}}
                        <div class="flex-1 border-l pl-4">
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $order->companyAddress->address->street }}
                                {{ $order->companyAddress->address->house_number }},
                                {{ $order->companyAddress->address->city }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                Leverdatum:
                                {{ \Carbon\Carbon::parse($order->delivery_date)->format('d-m-Y') }}
                                • {{ $order->quantity }} pallets
                            </p>

                            {{-- optional badge --}}
                            @if($order->status ?? false)
                                <span class="inline-block mt-2 px-2 py-1 text-xs rounded bg-gray-100 text-gray-600">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

    </div>
</x-layouts.app>

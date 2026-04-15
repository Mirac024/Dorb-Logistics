<x-layouts.app>
    <div class="container mx-auto px-6 py-6">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">Mijn routes</h1>
            <a href="{{ route('routes.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                + Nieuwe route
            </a>
        </div>

        @if($routes->isEmpty())
            <div class="bg-white rounded-2xl shadow p-8 text-center text-gray-500">
                Je hebt nog geen routes aangemaakt.
            </div>
        @else
            <div class="space-y-4">
                @foreach($routes as $route)
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <span class="text-lg font-semibold text-gray-800">Route #{{ $route->id }}</span>
                                <span class="ml-3 text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($route->starts_at)->format('d-m-Y') }}
                                </span>
                                <span class="ml-2 text-sm text-gray-500">
                                    &bull; Chauffeur: {{ $route->driverInformation->user->first_name }} {{ $route->driverInformation->user->last_name }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    {{ $route->status === 'completed' ? 'bg-green-100 text-green-700' :
                                       ($route->status === 'in_progress' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($route->status) }}
                                </span>
                                <form method="POST" action="{{ route('routes.destroy', $route) }}"
                                      onsubmit="return confirm('Weet je zeker dat je deze route wilt verwijderen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm transition">
                                        Verwijderen
                                    </button>
                                </form>
                            </div>
                        </div>

                        <ol class="space-y-2">
                            @foreach($route->orders->sortBy('pivot_sequence') as $order)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 w-6 h-6 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold shrink-0">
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

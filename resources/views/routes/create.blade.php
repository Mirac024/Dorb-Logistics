<x-layouts.app>
    <div class="container mx-auto px-6 py-6"> <!-- Tailwind container gecentreerd met padding -->

        <h1 class="text-3xl font-bold mb-6 text-center">Route aanmaken</h1>

        <form method="POST" action="/routes" class="bg-white shadow-xl rounded-2xl p-6 space-y-6 w-full">
            @csrf

            <div class="grid md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Chauffeur</label>
                    <select name="driver_id" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Kies chauffeur --</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">
                                {{ $driver->user->first_name }} {{ $driver->user->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Vrachtwagen</label>
                    <select name="truck_id" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Kies vrachtwagen --</option>
                        @foreach($trucks as $truck)
                            <option value="{{ $truck->id }}" {{ old('truck_id') == $truck->id ? 'selected' : '' }}>
                                {{ $truck->license_plate }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Trailer</label>
                    <select name="trailer_id" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Geen trailer --</option>
                        @foreach($trailers as $trailer)
                            <option value="{{ $trailer->id }}" {{ old('trailer_id') == $trailer->id ? 'selected' : '' }}>
                                {{ $trailer->license_plate }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Datum</label>
                    <input type="date" name="date" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Bestellingen toevoegen -->
            <div>
                <label class="block text-sm font-medium mb-2">Bestellingen toevoegen</label>

                <div class="flex flex-col md:flex-row md:gap-2">
                    <select id="orderSelect" class="flex-1 border rounded-lg p-2 mb-2 md:mb-0">
                        <option value="">-- Kies bestelling --</option>
                        @foreach($orders as $order)
                            <option
                                value="{{ $order->id }}"
                                data-address="{{ $order->companyAddress->address->street }} {{ $order->companyAddress->address->house_number }}, {{ $order->companyAddress->address->city }}, {{ $order->companyAddress->address->country }}">
                                #{{ $order->id }} - {{ $order->companyAddress->address->street }} {{ $order->companyAddress->address->house_number }}, {{ $order->companyAddress->address->city }}
                            </option>
                        @endforeach
                    </select>

                    <button type="button" id="addOrderBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 rounded-lg text-xl">
                        +
                    </button>
                </div>

                <div id="selectedOrdersList" class="flex flex-wrap gap-2 mt-4"></div>
                <div id="selectedOrdersInputs"></div>

                <!-- Map -->
                <div id="map" class="w-full h-[600px] rounded-xl mt-4 border"></div>

                <div class="mt-2">
                    <p>Totale afstand: <span id="distance">0 km</span></p>
                    <p>Totale tijd: <span id="duration">0 min</span></p>
                </div>
            </div>

            <input type="hidden" name="planner_id" value="{{ auth()->id() }}">

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold">
                    Route aanmaken
                </button>
            </div>

        </form>
    </div>

    <script async defer
            src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_API_KEY') }}&libraries=geometry&callback=initMyMap">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        let selectedOrders = [];
        let selectedLocations = [];

        const select = document.getElementById('orderSelect');
        const list = document.getElementById('selectedOrdersList');
        const inputs = document.getElementById('selectedOrdersInputs');
        const addBtn = document.getElementById('addOrderBtn');

        let map, directionsService, directionsRenderer;
        let optimized = false;

        function initMyMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 52.0, lng: 5.9 },
                zoom: 8,
            });

            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({ map: map });

            calculateRoute();
        }

        function calculateRoute() {
            if (!selectedLocations.length) {
                directionsRenderer.setDirections({ routes: [] });
                document.getElementById('distance').innerText = "0 km";
                document.getElementById('duration').innerText = "0 min";
                return;
            }

            const origin = "{{ env('OUR_ADDRESS') }}";

            directionsService.route({
                origin: origin,
                destination: origin,
                waypoints: selectedLocations.map(loc => ({
                    location: loc.address,
                    stopover: true
                })),
                optimizeWaypoints: !optimized,
                travelMode: 'DRIVING'
            }, function(result, status) {

                if (status !== 'OK') {
                    console.error('Route error:', status);
                    return;
                }

                directionsRenderer.setDirections(result);

                if (!optimized) {
                    const order = result.routes[0].waypoint_order;

                    selectedLocations = order.map(i => selectedLocations[i]);

                    rebuildListUI();
                    optimized = true;
                }

                updateStats(result);
            });
        }

        function updateStats(result) {
            let totalDistance = 0;
            let totalDuration = 0;

            result.routes[0].legs.forEach(leg => {
                totalDistance += leg.distance.value;
                totalDuration += leg.duration.value;
            });

            document.getElementById('distance').innerText =
                (totalDistance / 1000).toFixed(2) + " km";

            document.getElementById('duration').innerText =
                Math.round(totalDuration / 60) + " min";
        }

        addBtn.addEventListener('click', function() {
            const selectedOption = select.options[select.selectedIndex];

            const id = selectedOption.value;
            const address = selectedOption.dataset.address;
            const text = selectedOption.text;

            if (!id || selectedOrders.includes(id)) return;

            selectedOrders.push(id);

            selectedLocations.push({
                id: id,
                address: address,
                text: text
            });

            selectedOption.remove();

            addToUI(id, text);

            addHiddenInput(id);

            optimized = false;
            calculateRoute();
        });

        function addToUI(id, text) {
            const item = document.createElement('div');
            item.className = "flex items-center bg-gray-100 px-3 py-2 rounded-lg gap-2 cursor-move";
            item.setAttribute('data-id', id);

            item.innerHTML = `
        <span>${text}</span>
        <button type="button" class="removeBtn bg-red-500 text-white px-2 rounded">x</button>
    `;

            list.appendChild(item);
        }

        function addHiddenInput(id) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'orders[]';
            input.value = id;
            input.setAttribute('data-id', id);
            inputs.appendChild(input);
        }

        list.addEventListener('click', function(e) {
            if (!e.target.classList.contains('removeBtn')) return;

            const item = e.target.closest('div');
            const id = item.getAttribute('data-id');

            const removed = selectedLocations.find(loc => loc.id == id);

            selectedOrders = selectedOrders.filter(o => o !== id);
            selectedLocations = selectedLocations.filter(loc => loc.id !== id);

            item.remove();
            document.querySelector(`input[data-id='${id}']`)?.remove();

            const option = document.createElement('option');
            option.value = removed.id;
            option.text = removed.text;
            option.dataset.address = removed.address;
            select.appendChild(option);

            optimized = false;
            calculateRoute();
        });

        new Sortable(list, {
            animation: 150,
            onEnd: function () {
                updateOrderFromDOM();
            }
        });

        function updateOrderFromDOM() {
            const items = document.querySelectorAll('#selectedOrdersList > div');

            let newOrder = [];

            items.forEach(item => {
                const id = item.getAttribute('data-id');
                const found = selectedLocations.find(loc => loc.id == id);
                if (found) newOrder.push(found);
            });

            selectedLocations = newOrder;

            optimized = true;
            calculateRoute();
        }

        function rebuildListUI() {
            list.innerHTML = '';

            selectedLocations.forEach(loc => {
                addToUI(loc.id, loc.text);
            });
        }
    </script>
</x-layouts.app>

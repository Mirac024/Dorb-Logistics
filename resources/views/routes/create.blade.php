<x-layouts.app>
    <div class="container mx-auto px-6 py-6">

        <h1 class="text-3xl font-bold mb-6 text-center">Route aanmaken</h1>

        <form method="POST" action="/routes" class="bg-white shadow-xl rounded-2xl p-6 space-y-6 w-full">
            @csrf

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Chauffeur</label>
                    <select name="driver_id" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">Kies chauffeur</option>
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

            <div>
                <label class="block text-sm font-medium mb-2">Bestellingen toevoegen</label>

                <div class="flex flex-col md:flex-row md:gap-2">
                    <select id="orderSelect" class="flex-1 border rounded-lg p-2 mb-2 md:mb-0">
                        <option value="">Kies bestelling</option>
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

                <div class="mt-6 flex justify-end">
                    <button type="button" id="optimizeBtn"
                            class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-medium px-5 py-2.5 rounded-lg shadow transition">
                        Optimaliseer route
                    </button>
                </div>

                <div id="selectedOrdersList" class="flex flex-col gap-3 mt-4"></div>
                <div id="selectedOrdersInputs"></div>

                <div id="map" class="w-full h-[600px] rounded-2xl mt-4 border shadow-inner"></div>
                <div id="timeline" class="mt-6 space-y-3"></div>

                <div class="mt-4 bg-gray-50 p-4 rounded-xl border flex justify-between text-sm">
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
            src="https://maps.googleapis.com/maps/api/js?key={{ config('app.google_api_key') }}&libraries=geometry&callback=initMyMap">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        let selectedOrders = [];
        let selectedLocations = [];

        const select = document.getElementById('orderSelect');
        const list = document.getElementById('selectedOrdersList');
        const inputs = document.getElementById('selectedOrdersInputs');
        const addBtn = document.getElementById('addOrderBtn');
        const START_HOUR = 7;
        const SERVICE_TIME_MIN = 30;

        let map, directionsService, directionsRenderer;

        function formatTime(date) {
            return date.toLocaleTimeString('nl-NL', {
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function buildTimeline(result) {
            const container = document.getElementById('timeline');
            container.innerHTML = '';

            let currentTime = new Date();
            currentTime.setHours(START_HOUR, 0, 0, 0);

            const legs = result.routes[0].legs;

            const startItem = document.createElement('div');
            startItem.className = "bg-blue-50 border border-blue-200 rounded-xl p-4 shadow-sm flex justify-between items-center";

            startItem.innerHTML = `
            <div>
                <p class="font-semibold">Route Start</p>
                <p class="text-sm">{{ config('app.our_address') }}</p>
            </div>
            <div class="text-right text-sm">
                <p><span class="font-medium">Vertrek:</span> ${formatTime(currentTime)}</p>
            </div>
        `;

            container.appendChild(startItem);

            for (let i = 0; i < legs.length - 1; i++) {
                const leg = legs[i];

                currentTime = new Date(currentTime.getTime() + leg.duration.value * 1000);
                const arrivalTime = new Date(currentTime);

                currentTime = new Date(currentTime.getTime() + SERVICE_TIME_MIN * 60000);
                const departureTime = new Date(currentTime);

                const item = document.createElement('div');
                item.className = "bg-white border rounded-xl p-4 shadow-sm flex justify-between items-center";

                item.innerHTML = `
            <div>
                <p class="font-semibold text-gray-800">Bezorging ${i + 1}</p>
                <p class="text-sm text-gray-500">${leg.end_address}</p>
            </div>

            <div class="text-right text-sm">
                <p><span class="font-medium">Aankomst:</span> ${formatTime(arrivalTime)}</p>
                <p><span class="font-medium">Vertrek:</span> ${formatTime(departureTime)}</p>
            </div>
        `;

                container.appendChild(item);
            }

            const lastLeg = legs[legs.length - 1];

            currentTime = new Date(currentTime.getTime() + lastLeg.duration.value * 1000);

            const endItem = document.createElement('div');
            endItem.className = "bg-green-50 border border-green-200 rounded-xl p-4 shadow-sm flex justify-between items-center";

            endItem.innerHTML = `
                <div>
                    <p class="font-semibold">Tijd Terugkomst</p>
                    <p class="text-sm">${lastLeg.end_address}</p>
                </div>

                <div class="text-right text-sm">
                    <p><span class="font-medium">Aankomst:</span> ${formatTime(currentTime)}</p>
                </div>
            `;

            container.appendChild(endItem);
        }

        function initMyMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 52.0, lng: 5.9 },
                zoom: 8,
            });

            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({ map: map });

            calculateRoute();
        }

        function calculateRoute(shouldOptimize = false) {
            if (!selectedLocations.length) {
                directionsRenderer.setDirections({ routes: [] });
                document.getElementById('distance').innerText = "0 km";
                document.getElementById('duration').innerText = "0 min";
                return;
            }

            const origin = "{{ config('app.our_address') }}";

            directionsService.route({
                origin: origin,
                destination: origin,
                waypoints: selectedLocations.map(loc => ({
                    location: loc.address,
                    stopover: true
                })),
                optimizeWaypoints: shouldOptimize,
                travelMode: 'DRIVING'
            }, function(result, status) {

                if (status !== 'OK') {
                    console.error('Route error:', status);
                    return;
                }

                directionsRenderer.setDirections(result);

                if (shouldOptimize) {
                    const order = result.routes[0].waypoint_order;

                    selectedLocations = order.map(i => selectedLocations[i]);

                    rebuildListUI();
                    updateNumbers();
                }

                updateStats(result);
                buildTimeline(result);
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

            calculateRoute();
        });

        function addToUI(id, text) {

            const item = document.createElement('div');
            item.className = "flex items-center justify-between bg-white border shadow-sm px-4 py-3 rounded-xl cursor-move hover:shadow-md transition";
            item.setAttribute('data-id', id);

            item.innerHTML = `
            <div class="flex items-center gap-3">
                <span class="text-gray-400 font-semibold drag-handle">☰</span>
                <span class="font-medium text-gray-800">${text}</span>
            </div>

            <button type="button"
                class="removeBtn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm">
                Verwijder
            </button>
        `;

            list.appendChild(item);
            list.scrollTop = list.scrollHeight;

            updateNumbers();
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

            calculateRoute();
        });

        new Sortable(list, {
            animation: 200,
            ghostClass: 'opacity-50',
            chosenClass: 'scale-105',
            onEnd: function () {
                updateOrderFromDOM();
                updateNumbers();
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

            calculateRoute(false);
        }

        function rebuildListUI() {
            list.innerHTML = '';

            selectedLocations.forEach(loc => {
                addToUI(loc.id, loc.text);
            });

            updateNumbers();
        }

        document.getElementById('optimizeBtn').addEventListener('click', function () {

            if (selectedLocations.length < 2) {
                alert('Minimaal 2 stops nodig om te optimaliseren');
                return;
            }

            calculateRoute(true);
        });

        function updateNumbers() {
            const items = document.querySelectorAll('#selectedOrdersList > div');

            items.forEach((item, index) => {
                let numberEl = item.querySelector('.order-number');

                if (!numberEl) {
                    numberEl = document.createElement('span');
                    numberEl.className = "order-number text-sm font-bold text-blue-600";
                    item.querySelector('div').prepend(numberEl);
                }

                numberEl.innerText = `${index + 1}. `;
            });
        }
    </script>
</x-layouts.app>

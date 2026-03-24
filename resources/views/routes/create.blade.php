<x-layouts.app>
    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">Route aanmaken</h1>

        <form method="POST" action="" class="bg-white shadow-xl rounded-2xl p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Chauffeur</label>
                    <select name="driverId" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Kies chauffeur --</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Datum</label>
                    <input
                        type="date"
                        name="date"
                        required
                        class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Bestellingen toevoegen</label>

                <div class="flex gap-2">
                    <select id="orderSelect" class="w-full border rounded-lg p-2">
                        <option value="">-- Kies bestelling --</option>
                        @foreach($orders as $order)
                            <option
                                value="{{ $order->id }}"
                                data-address="{{ $order->address }}">
                                {{ $order->address }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="button"
                        id="addOrderBtn"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 rounded-lg text-xl">
                        +
                    </button>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-medium mb-2">Geselecteerde route</h3>

                <div id="selectedOrders" class="space-y-2">
                </div>
            </div>

            <div class="pt-4">
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold">
                    Route genereren
                </button>
            </div>

        </form>
    </div>

    <script>
        const select = document.getElementById('orderSelect');
        const addBtn = document.getElementById('addOrderBtn');
        const container = document.getElementById('selectedOrders');

        let selected = [];

        addBtn.addEventListener('click', () => {
            const id = select.value;
            const option = select.options[select.selectedIndex];

            if (!id || selected.includes(id)) return;

            const address = option.dataset.address;
            selected.push(id);

            const div = document.createElement('div');
            div.className = "flex justify-between items-center bg-gray-100 border rounded-lg px-3 py-2";

            div.innerHTML = `
                <span class="text-sm">${address}</span>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="orderIds[]" value="${id}">

                    <button type="button" class="text-red-500 hover:text-red-700 text-lg">
                        🗑️
                    </button>
                </div>
            `;

            div.querySelector('button').addEventListener('click', () => {
                container.removeChild(div);
                selected = selected.filter(item => item !== id);

                // enable option terug
                select.querySelector(`option[value="${id}"]`).disabled = false;
            });

            container.appendChild(div);

            // disable gekozen optie
            option.disabled = true;

            // reset select
            select.value = "";
        });
    </script>

</x-layouts.app>

@auth
    @php $role = auth()->user()->role; @endphp
@endauth

<ul class="app-menu menu list-none w-full gap-1 rounded-lg p-2 text-sm font-medium text-gray-700">
    @guest
        <li><a href="/" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Home</a></li>
        <li><a href="/login" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Login</a></li>
        <li><a href="/register" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Register</a></li>
    @endguest

    @auth
        <li><a href="/" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Home</a></li>

        @if ($role === 'planner')
            <li><a href="{{ route('routes.index') }}" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Routes</a></li>
            <li><a href="{{ route('companies.index') }}" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Bedrijven</a></li>
        @elseif ($role === 'Driver')
            <li><a href="{{ route('routes.index') }}" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Mijn routes</a></li>
        @elseif ($role === 'customer')
            <li><a href="/orders" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Bestellingen</a></li>
            <li><a href="/invoices" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Facturen</a></li>
        @elseif ($role === 'admin')
            <li><a href="/planners" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Planners</a></li>
            <li><a href="{{ route('companies.index') }}" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Bedrijven</a></li>
            <li><a href="/drivers" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Chauffeurs</a></li>
            <li><a href="/trucks" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Vrachtwagens</a></li>
            <li><a href="/trailers" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Trailers</a></li>
            <li><a href="/trucktypes" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">Vrachtwagen types</a></li>
        @endif

        <li><a href="{{ route('profile.two-factor') }}" class="rounded-lg px-3 py-2 transition hover:bg-indigo-50 hover:text-indigo-700">2FA</a></li>
        <li>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="w-full rounded-lg px-3 py-2 text-left transition hover:bg-indigo-50 hover:text-indigo-700">Logout</button>
            </form>
        </li>
    @endauth
</ul>

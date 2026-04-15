<nav class="flex items-center gap-6 text-sm font-medium">
    @guest
        <a href="/" class="text-gray-600 transition hover:text-indigo-600">Home</a>
        <a href="/login" class="text-gray-600 transition hover:text-indigo-600">Login</a>
        <a href="/register" class="text-gray-600 transition hover:text-indigo-600">Register</a>
    @endguest

    @auth
        @php $role = auth()->user()->role; @endphp

        <a href="/" class="text-gray-600 transition hover:text-indigo-600">Home</a>

        @if ($role === 'customer')
            <a href="/orders" class="text-gray-600 transition hover:text-indigo-600">Bestellingen</a>
            <a href="/invoices" class="text-gray-600 transition hover:text-indigo-600">Facturen</a>
        @elseif ($role === 'admin')
            <a href="/planners" class="text-gray-600 transition hover:text-indigo-600">Planners</a>
            <a href="/drivers" class="text-gray-600 transition hover:text-indigo-600">chauffeurs</a>
            <a href="/trucks" class="text-gray-600 transition hover:text-indigo-600">Vrachtwagens</a>
            <a href="/trucktypes" class="text-gray-600 transition hover:text-indigo-600">Vrachtwagen types</a>
        @endif

        <a href="{{ route('profile.two-factor') }}" class="text-gray-600 transition hover:text-indigo-600">2FA</a>
        <form method="POST" action="/logout" class="inline">
            @csrf
            <button type="submit" class="text-gray-600 transition hover:text-indigo-600">Logout</button>
        </form>
    @endauth
</nav>

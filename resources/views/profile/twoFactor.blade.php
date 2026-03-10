<x-layouts.app>
    <div class="w-full max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Twee-factor-authenticatie
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Beveilig uw account extra met een authenticator-app.
                </p>
            </div>

            <div class="px-8 py-6">
                @if (session('status') == 'two-factor-authentication-enabled')
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        Twee-factor-authenticatie is ingeschakeld. Rond de configuratie hieronder af.
                    </div>
                @endif

                @if (session('status') == 'two-factor-authentication-confirmed')
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        Twee-factor-authenticatie is succesvol bevestigd.
                    </div>
                @endif

                @php
                    $enabled = ! is_null(auth()->user()->two_factor_secret);
                    $confirmed = ! is_null(auth()->user()->two_factor_confirmed_at);
                @endphp

                @unless($enabled)
                    <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            2FA inschakelen
                        </button>
                    </form>
                @else
                    <div class="space-y-6">
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                            <h2 class="text-sm font-semibold text-gray-900">
                                Status
                            </h2>
                            <p class="mt-2 text-sm text-gray-600">
                                @if ($confirmed)
                                    Twee-factor-authenticatie is actief op uw account.
                                @else
                                    Scan eerst de QR-code en bevestig daarna met een code uit uw authenticator-app.
                                @endif
                            </p>
                        </div>

                        @unless($confirmed)
                            <div class="rounded-xl border border-gray-200 bg-white p-5">
                                <h2 class="text-sm font-semibold text-gray-900">QR-code</h2>
                                <p class="mt-2 text-sm text-gray-600">
                                    Scan deze code met Google Authenticator, Microsoft Authenticator of een andere TOTP-app.
                                </p>

                                <div class="mt-4 inline-block rounded-xl border border-gray-200 bg-white p-4">
                                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                                </div>
                            </div>

                            <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="rounded-xl border border-gray-200 bg-white p-5">
                                @csrf

                                <label for="code" class="mb-1 block text-sm font-semibold text-gray-700">
                                    Bevestigingscode
                                </label>
                                <input
                                    id="code"
                                    name="code"
                                    type="text"
                                    inputmode="numeric"
                                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                >

                                @error('code')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="mt-4">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                                    >
                                        Bevestigen
                                    </button>
                                </div>
                            </form>
                        @endunless

                        <div class="rounded-xl border border-gray-200 bg-white p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h2 class="text-sm font-semibold text-gray-900">Recovery codes</h2>
                                    <p class="mt-2 text-sm text-gray-600">
                                        Bewaar deze codes veilig. U kunt ze gebruiken als u geen toegang meer heeft tot uw authenticator-app.
                                    </p>
                                </div>

                                <form method="POST" action="{{ url('/user/two-factor-recovery-codes') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex items-center rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50"
                                    >
                                        Nieuwe codes genereren
                                    </button>
                                </form>
                            </div>

                            <div class="mt-4 rounded-xl bg-gray-50 p-4">
                                <ul class="space-y-2 text-sm font-mono text-gray-800">
                                    @foreach (auth()->user()->recoveryCodes() as $code)
                                        <li>{{ $code }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="inline-flex items-center rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                2FA uitschakelen
                            </button>
                        </form>
                    </div>
                @endunless
            </div>
        </div>
    </div>
</x-layouts.app>

<x-layouts.app>
    <div class="mx-auto w-full max-w-5xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
                    Registreren
                </h1>
                <p class="mt-2 text-sm text-gray-600">
                    Registreer uw bedrijf en hoofdcontactpersoon voor DORB Logistics.
                    Na registratie ontvangt u per e-mail een link om het wachtwoord in te stellen en uw e-mailadres te verifiëren.
                </p>
                <p class="mt-2 text-sm text-gray-600">
                    Velden met een <span class="text-red-500">*</span> moeten uniek zijn.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="px-8 py-6">
                @csrf

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-medium">Er zijn fouten gevonden:</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Bedrijfsgegevens</h2>

                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <label for="company_name" class="block text-sm font-semibold text-gray-700 mb-1">
                                Bedrijfsnaam
                            </label>
                            <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="company_email" class="block text-sm font-semibold text-gray-700 mb-1">
                                E-mailadres bedrijf <span class="text-red-500">*</span>
                            </label>
                            <input id="company_email" name="company_email" type="email" value="{{ old('company_email') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="country" class="block text-sm font-semibold text-gray-700 mb-1">
                                Land
                            </label>

                            <select
                                id="country"
                                name="country"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            >
                                <option value="">Selecteer een land</option>

                                @foreach(Lwwcas\LaravelCountries\Models\Country::all() as $country)
                                    <option
                                        value="{{ $country->iso_alpha_2 }}"
                                        {{ old('country') == $country->iso_alpha_2 ? 'selected' : '' }}
                                    >
                                        {{ optional($country->translate('nl', 'en'))->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label for="street" class="block text-sm font-semibold text-gray-700 mb-1">
                                Straat
                            </label>
                            <input id="street" name="street" type="text" value="{{ old('street') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="house_number" class="block text-sm font-semibold text-gray-700 mb-1">
                                Huisnummer
                            </label>
                            <input id="house_number" name="house_number" type="text" value="{{ old('house_number') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-semibold text-gray-700 mb-1">
                                Stad
                            </label>
                            <input id="city" name="city" type="text" value="{{ old('city') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="province" class="block text-sm font-semibold text-gray-700 mb-1">
                                Provincie
                            </label>
                            <input id="province" name="province" type="text" value="{{ old('province') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="postal_code" class="block text-sm font-semibold text-gray-700 mb-1">
                                Postcode
                            </label>
                            <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="bank_account" class="block text-sm font-semibold text-gray-700 mb-1">
                                Rekeningnummer / TNV <span class="text-red-500">*</span>
                            </label>
                            <input id="bank_account" name="bank_account" type="text" value="{{ old('bank_account') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="company_phone" class="block text-sm font-semibold text-gray-700 mb-1">
                                Telefoonnummer bedrijf <span class="text-red-500">*</span>
                            </label>
                            <input id="company_phone" name="company_phone" type="text" value="{{ old('company_phone') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="kvk_number" class="block text-sm font-semibold text-gray-700 mb-1">
                                KVK-nummer <span class="text-red-500">*</span>
                            </label>
                            <input id="kvk_number" name="kvk_number" type="text" value="{{ old('kvk_number') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="vat_number" class="block text-sm font-semibold text-gray-700 mb-1">
                                BTW-nummer <span class="text-red-500">*</span>
                            </label>
                            <input id="vat_number" name="vat_number" type="text" value="{{ old('vat_number') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                    </div>
                </div>

                <div class="mt-10 border-t border-gray-200 pt-8">
                    <h2 class="text-lg font-semibold text-gray-900">Hoofdcontactpersoon</h2>

                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                        <div>
                            <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-1">
                                Voornaam
                            </label>
                            <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="infix" class="block text-sm font-semibold text-gray-700 mb-1">
                                Tussenvoegsel
                            </label>
                            <input id="infix" name="infix" type="text" value="{{ old('infix') }}"
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-1">
                                Achternaam
                            </label>
                            <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label for="contact_phone" class="block text-sm font-semibold text-gray-700 mb-1">
                                Telefoonnummer <span class="text-red-500">*</span>
                            </label>
                            <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div class="md:col-span-2">
                            <label for="contact_email" class="block text-sm font-semibold text-gray-700 mb-1">
                                E-mailadres <span class="text-red-500">*</span>
                            </label>
                            <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" required
                                   class="w-full rounded-xl border border-gray-300 px-4 py-3 text-base shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                        Al een account? Inloggen
                    </a>

                    <button type="submit"
                            class="inline-flex items-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Registreren
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-layouts.app>

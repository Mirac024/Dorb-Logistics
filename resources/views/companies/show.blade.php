<x-layouts.app>
    <div class="w-full max-w-4xl">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">{{ $company->name }}</h1>
                        <p class="mt-2 text-sm text-gray-600">Bedrijfsgegevens en contactinformatie.</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('companies.contacts.create', $company) }}"
                           class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                            Contactpersoon toevoegen
                        </a>
                        <a href="{{ route('companies.index') }}"
                           class="inline-flex items-center rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                            Terug naar overzicht
                        </a>
                    </div>
                </div>
            </div>

            <div class="divide-y divide-gray-200 px-8 py-6 space-y-6">

                {{-- Bedrijfsgegevens --}}
                <div>
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Bedrijfsgegevens</h2>
                    <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-gray-500">Bedrijfsnaam</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $company->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500">IBAN / Rekeningnummer</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $company->iban }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500">BTW-nummer</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $company->vat_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500">KvK-nummer</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $company->business_id }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500">E-mailadres</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $company->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500">Telefoonnummer</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $company->phone_number }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Adres --}}
                <div class="pt-6">
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Adres</h2>
                    @if($primaryAddress)
                        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Straat + huisnummer</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $primaryAddress->street }} {{ $primaryAddress->house_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Postcode</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $primaryAddress->postal_code }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Plaats</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $primaryAddress->city }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Land</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $primaryAddress->country }}</dd>
                            </div>
                        </dl>
                    @else
                        <p class="text-sm text-gray-500">Geen adres bekend.</p>
                    @endif
                </div>

                {{-- Contactpersoon --}}
                <div class="pt-6">
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Contactpersoon</h2>
                    @if($contactPerson)
                        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Voornaam</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contactPerson->first_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Tussenvoegsel</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contactPerson->infix ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Achternaam</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contactPerson->last_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">Telefoonnummer</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contactPerson->phone_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-gray-500">E-mailadres</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $contactPerson->email }}</dd>
                            </div>
                        </dl>
                    @else
                        <p class="text-sm text-gray-500">Geen contactpersoon bekend.</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-layouts.app>

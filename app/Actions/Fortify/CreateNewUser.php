<?php

namespace App\Actions\Fortify;

use App\Models\Address;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Validate and create a newly registered user.
     *
     * @param array<string, string> $input
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'company_name' => ['required', 'string', 'max:255'],
            'company_email' => ['required', 'string', 'email', 'max:255', Rule::unique(Company::class, 'email')],
            'country' => ['required', 'string', 'size:2'],
            'street' => ['required', 'string', 'max:255'],
            'house_number' => ['required', 'string', 'max:50'],
            'house_number_suffix' => ['nullable', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:50'],
            'bank_account' => ['required', 'string', 'max:255', Rule::unique(Company::class, 'iban')],
            'company_phone' => ['required', 'string', 'max:50', Rule::unique(Company::class, 'phone_number')],
            'kvk_number' => ['required', 'string', 'max:50', Rule::unique(Company::class, 'business_id')],
            'vat_number' => ['required', 'string', 'max:50', Rule::unique(Company::class, 'vat_number')],

            'first_name' => ['required', 'string', 'max:255'],
            'infix' => ['nullable', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50', Rule::unique(User::class, 'phone_number')],
            'contact_email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
        ])->validate();

        return DB::transaction(function () use ($input) {
            $fullName = trim(implode(' ', array_filter([
                $input['first_name'],
                $input['infix'] ?? null,
                $input['last_name'],
            ])));

            $contact = User::create([
                'name' => $fullName,
                'first_name' => $input['first_name'],
                'infix' => $input['infix'] ?? null,
                'last_name' => $input['last_name'],
                'email' => $input['contact_email'],
                'phone_number' => $input['contact_phone'],
                'password' => Hash::make(Str::random(40)),
                'country'  => $input['country'],
            ]);

            $company = Company::create([
                'name' => $input['company_name'],
                'email' => $input['company_email'],
                'iban' => $input['bank_account'],
                'business_id' => $input['kvk_number'],
                'vat_number' => $input['vat_number'],
                'country' => $input['country'],
                'phone_number' => $input['company_phone'],
                'contact_person_id' => $contact->id,
            ]);

            $address = Address::create([
                'street' => $input['street'],
                'house_number' => $input['house_number'],
                'house_number_suffix' => $input['house_number_suffix'] ?? null,
                'postal_code' => $input['postal_code'],
                'city' => $input['city'],
                'province' => $input['province'] ?? null,
                'country' => $input['country'],
            ]);

            $company->users()->attach($contact->id);

            $company->addresses()->attach($address->id, [
                'is_primary' => true,
            ]);

            Password::sendResetLink([
                'email' => $contact->email,
            ]);

            return $contact;
        });
    }
}

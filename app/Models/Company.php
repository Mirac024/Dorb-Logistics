<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'iban',
        'name',
        'business_id',
        'country',
        'phone_number',
        'contact_person_id',
        'email',
        'vat_number',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function addresses()
    {
        // Addresses are related via the company_addresses pivot table (company_id, address_id)
        return $this->belongsToMany(Address::class, 'company_addresses', 'company_id', 'address_id')
                    ->withPivot(['is_primary', 'type'])
                    ->withTimestamps();
    }

    public function companyUsers(): HasMany
    {
        return $this->HasMany(CompanyUser::class);
    }
}

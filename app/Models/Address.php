<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'street',
        'house_number',
        'house_number_suffix',
        'postal_code',
        'city',
        'province',
        'country',
    ];

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_addresses', 'address_id', 'company_id')
                    ->withPivot(['is_primary', 'type'])
                    ->withTimestamps();
    }
    public function users()
    {
        return $this->hasMany(\App\Models\User::class);
    }
}

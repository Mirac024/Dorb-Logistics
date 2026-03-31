<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    protected $fillable = [
        'street',
        'house_number',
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

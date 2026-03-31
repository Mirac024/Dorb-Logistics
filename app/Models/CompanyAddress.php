<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAddress extends Model
{
    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_addresses', 'address_id', 'company_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }
    public function company()
{
    return $this->belongsTo(Company::class);
}
}
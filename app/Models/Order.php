<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   protected $fillable = [
    'delivery_date',
    'company_address_id',
    'company_id',
    'quantity',
    'status',
    'travel_distance',
    'price',
];

    public function companyAddress()
    {
        return $this->belongsTo(CompanyAddress::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
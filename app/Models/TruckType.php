<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TruckType extends Model
{
    protected $fillable = ['name', 'capacity', 'license_type', 'hasTrailer'];

    public function trucks()
    {
        return $this->hasMany(Truck::class);
    }
}
    
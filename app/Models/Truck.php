<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Truck extends Model
{
    use HasFactory;
    protected $fillable = ['truck_type_id', 'license_plate'];

    public function truckType()
{
    return $this->belongsTo(TruckType::class);
}
}

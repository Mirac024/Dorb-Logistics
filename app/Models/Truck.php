<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Truck extends Model
{
    protected $fillable = [
        'license_plate',
        'truck_type_id',
    ];

    public function truckType(): BelongsTo
    {
        return $this->belongsTo(TruckType::class);
    }
}

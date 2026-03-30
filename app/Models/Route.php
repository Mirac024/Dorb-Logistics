<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'driver_information_id',
        'truck_id',
        'planner+_id',
        'starts_at'
    ];

    protected $guarded = [
        'status'
    ];


    public function orders()
    {
        return $this->belongsToMany(Order::class, 'route_orders')
            ->withPivot('sequence')
            ->orderBy('pivot_sequence');
    }
}

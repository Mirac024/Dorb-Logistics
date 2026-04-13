<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'driver_information_id',
        'truck_id',
        'planner_id',
        'starts_at',
        'trailer_id',
    ];

    protected $guarded = [
        'status',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'route_orders')
            ->withPivot('sequence')
            ->orderBy('pivot_sequence');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use HasFactory, SoftDeletes;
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

    public function driverInformation()
    {
        return $this->belongsTo(DriverInformation::class, 'driver_information_id');
    }
}

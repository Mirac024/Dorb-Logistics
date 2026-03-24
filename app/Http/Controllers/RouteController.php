<?php

namespace App\Http\Controllers;

use App\Models\DriverInformation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function create()
    {
        $drivers = DriverInformation::all();

        $orders = (new \App\Repositories\RouteRepository)->GetOrders();

        return view('routes.create', compact('drivers', 'orders'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Truck;
use App\Models\Route;
use Illuminate\Http\Request;

class ManagerOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('companyAddress.address')->latest();

        if ($request->filter === 'delivered') {
            $query->where('status', 'completed');
        } elseif ($request->filter === 'not_delivered') {
            $query->whereIn('status', ['pending', 'in_progress']);
        }

        $orders = $query->get();

        $busyTruckIds = Route::whereNotIn('status', ['completed'])->pluck('truck_id');

        $freeTrucks = Truck::with('truckType')
            ->whereNotIn('id', $busyTruckIds)
            ->get();

        return view('orders.indexmanager', compact('orders', 'freeTrucks'));
    }
}
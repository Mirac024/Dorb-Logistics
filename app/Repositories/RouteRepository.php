<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class RouteRepository
{
    public function GetOrders()
    {
        $orders = DB::table('orders')
            ->whereDate('status', '=', 'open')
            ->get();

        return $orders;
    }
}

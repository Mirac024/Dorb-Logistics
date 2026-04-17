<?php

namespace Database\Seeders;

use App\Enum\Roles;
use App\Models\DriverInformation;
use App\Models\Order;
use App\Models\Route;
use App\Models\Trailer;
use App\Models\Truck;
use App\Models\User;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $driverInfos = DriverInformation::all();
        $trucks = Truck::all();
        $trailers = Trailer::all();
        $planners = User::where('role', Roles::PLANNER->value)->get();
        $pendingOrders = Order::where('status', 'pending')->get()->values();

        if ($driverInfos->isEmpty() || $trucks->isEmpty() || $planners->isEmpty()) {
            return;
        }

        $statuses = ['planned', 'in_progress', 'completed'];

        for ($i = 0; $i < 25; $i++) {
            $route = Route::create([
                'driver_information_id' => $driverInfos->random()->id,
                'truck_id' => $trucks->random()->id,
                'trailer_id' => $trailers->isNotEmpty() && fake()->boolean(60) ? $trailers->random()->id : null,
                'planner_id' => $planners->random()->id,
                'starts_at' => fake()->dateTimeBetween('-60 days', '+30 days')->format('Y-m-d'),
            ]);

            $route->status = fake()->randomElement($statuses);
            $route->save();

            if ($pendingOrders->isNotEmpty()) {
                $take = min(fake()->numberBetween(1, 4), $pendingOrders->count());
                $selected = $take === 1
                    ? collect([$pendingOrders->random()])
                    : $pendingOrders->random($take);

                $sequence = 1;
                foreach ($selected as $order) {
                    $route->orders()->attach($order->id, ['sequence' => $sequence++]);
                }

                $usedIds = $selected->pluck('id');
                $pendingOrders = $pendingOrders->reject(fn($o) => $usedIds->contains($o->id))->values();
            }
        }
    }
}

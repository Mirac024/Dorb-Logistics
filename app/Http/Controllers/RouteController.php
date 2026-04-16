<?php

namespace App\Http\Controllers;

use App\Models\DriverInformation;
use App\Models\Order;
use App\Models\Route;
use App\Models\Trailer;
use App\Models\Truck;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RouteController extends Controller
{
    private function formatAddress($order)
    {
        $address = $order->companyAddress->address;

        return "{$address->street} {$address->house_number}, {$address->city}, {$address->country}";
    }

    public function destroy(Route $route)
    {
        if ($route->planner_id !== auth()->id()) {
            abort(403, 'Je mag alleen je eigen routes verwijderen.');
        }

        $route->delete();

        ToastMagic::success('Route verwijderd.');

        return redirect()->back();
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role === \App\Enum\Roles::PLANNER->value) {
            $routes = Route::with(['orders.companyAddress.address', 'driverInformation.user'])
                ->where('planner_id', $user->id)
                ->orderBy('starts_at', 'desc')
                ->get();

            return view('routes.planner', compact('routes'));
        }

        $driverInfo = $user->driverInformation;

        if (!$driverInfo) {
            abort(403);
        }

        $filter = $request->query('filter', 'today');

        $query = Route::with(['orders.companyAddress.address', 'driverInformation'])
            ->where('driver_information_id', $driverInfo->id);

        $query = match($filter) {
            'future'  => $query->whereDate('starts_at', '>', today()),
            'past'    => $query->whereDate('starts_at', '<', today()),
            default   => $query->whereDate('starts_at', today()),
        };

        $routes = $query->orderBy('starts_at')->get();

        return view('routes.index', compact('routes', 'filter'));
    }

    public function create()
    {
        $drivers = DriverInformation::all();
        $trucks = Truck::all();
        $trailers = Trailer::all();

        $orders = Order::where('status', '=', 'pending')->get();

        return view('routes.create', compact('drivers', 'trucks', 'trailers', 'orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:driver_information,id',
            'truck_id' => 'required|exists:trucks,id',
            'trailer_id' => 'nullable|exists:trailers,id',
            'orders' => 'required|array|min:1',
            'orders.*' => 'exists:orders,id',
            'date' => 'required|date',
        ]);

        $orders = Order::with('companyAddress.address')
            ->whereIn('id', $validated['orders'])
            ->get()
            ->values();

        $addresses = $orders->map(function ($order) {
            $a = $order->companyAddress->address;

            return "{$a->street} {$a->house_number}, {$a->city}, {$a->country}";
        });

        $origin = env('OUR_ADDRESS');

        $response = Http::get('https://maps.googleapis.com/maps/api/directions/json', [
            'origin' => $origin,
            'destination' => $origin,
            'waypoints' => 'optimize:true|'.$addresses->implode('|'),
            'key' => env('GOOGLE_MAPS_API_KEY'),
        ]);

        $data = $response->json();

        $route = Route::create([
            'driver_information_id' => $validated['driver_id'],
            'truck_id' => $validated['truck_id'],
            'trailer_id' => $validated['trailer_id'] ?? null,
            'planner_id' => Auth::id(),
            'starts_at' => $validated['date'],
        ]);

        if (empty($data['routes'][0])) {

            foreach ($orders as $index => $order) {
                $route->orders()->attach($order->id, [
                    'sequence' => $index + 1,
                ]);
            }

            ToastMagic::success('Route aangemaakt zonder optimalisatie.');

            return back();
        }

        $routeData = $data['routes'][0];

        $optimized = $routeData['waypoint_order'];

        foreach ($optimized as $index => $orderIndex) {
            $route->orders()->attach($orders[$orderIndex]->id, [
                'sequence' => $index + 1,
            ]);
        }

        Order::whereIn('id', $validated['orders'])
            ->update(['status' => 'planned']);

        ToastMagic::success('Route aangemaakt.');

        return redirect()->back();
    }
}

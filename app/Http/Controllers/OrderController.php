<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\CompanyAddress;
use App\Models\Truck;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    private const COUNTRY_SURCHARGE = [
        'NL' => 0,
        'DE' => 25,
        'BE' => 15,
        'LU' => 20,
    ];

    private function pricePerKm(int $quantity): float
    {
        return match(true) {
            $quantity === 1      => 0.50,
            $quantity <= 3       => 0.45,
            $quantity <= 5       => 0.40,
            default              => 0.35,
        };
    }

    private function maxPallets(): int
    {
        $busyTruckIds = Route::whereNotIn('status', ['completed'])->pluck('truck_id');

        return Truck::with('truckType')
            ->whereNotIn('id', $busyTruckIds)
            ->get()
            ->sum(fn($truck) => $truck->truckType->capacity ?? 0);
    }

    public function index()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->back()->with('error', 'Je bent niet gekoppeld aan een bedrijf.');
        }

        $companyId = $company->id;

        $orders = Order::where('company_id', $companyId)
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->back()->with('error', 'Je bent niet gekoppeld aan een bedrijf.');
        }

        $companyId  = $company->id;
        $maxPallets = $this->maxPallets();
        $addresses  = CompanyAddress::with('address', 'company')->get();

        return view('orders.create', compact('addresses', 'maxPallets'));
    }

    public function confirm(Request $request)
    {
        $max  = $this->maxPallets();

        $data = $request->validate([
            'delivery_date'      => 'required|date|after:' . now()->addDays(2)->toDateString(),
            'quantity'           => "required|integer|min:1|max:{$max}",
            'company_address_id' => 'required|exists:company_addresses,id',
        ], [
            'quantity.max' => "Er zijn maximaal {$max} pallets beschikbaar.",
        ]);

        return view('orders.confirm', [
            ...$data,
            'address'     => CompanyAddress::with('address')->find($data['company_address_id']),
            'max_pallets' => $max,
        ]);
    }

    public function store(Request $request)
    {
        $max = $this->maxPallets();

        $data = $request->validate([
            'delivery_date'      => 'required|date|after:' . now()->addDays(2)->toDateString(),
            'quantity'           => "required|integer|min:1|max:{$max}",
            'company_address_id' => 'required|exists:company_addresses,id',
        ], [
            'quantity.max' => "Er zijn maximaal {$max} pallets beschikbaar.",
        ]);

        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->back()->with('error', 'Je bent niet gekoppeld aan een bedrijf.');
        }

        $companyId   = $company->id;
        $destination = CompanyAddress::with('address')->find($data['company_address_id']);
        $origin      = CompanyAddress::with('address')
                        ->where('company_id', $companyId)
                        ->first();

        $travelDistance = 0;
        $price          = 0;

        if ($origin && $destination) {
            $originAddress      = $origin->address->street . ' ' . $origin->address->house_number . ', ' . $origin->address->city;
            $destinationAddress = $destination->address->street . ' ' . $destination->address->house_number . ', ' . $destination->address->city;

            $response = Http::withHeaders([
                'Content-Type'     => 'application/json',
                'X-Goog-Api-Key'   => config('services.google.maps_key_2'),
                'X-Goog-FieldMask' => 'routes.distanceMeters',
            ])->post('https://routes.googleapis.com/directions/v2:computeRoutes', [
                'origin'      => ['address' => $originAddress],
                'destination' => ['address' => $destinationAddress],
                'travelMode'               => 'DRIVE',
                'routingPreference'        => 'TRAFFIC_UNAWARE',
                'computeAlternativeRoutes' => false,
                'languageCode'             => 'nl',
                'units'                    => 'METRIC',
            ]);

            if ($response->ok()) {
                $meters         = $response->json('routes.0.distanceMeters') ?? 0;
                $travelDistance = (int) round($meters / 1000);
                $ratePerKm      = $this->pricePerKm((int) $data['quantity']);
                $surcharge      = self::COUNTRY_SURCHARGE[$destination->address->country] ?? 0;
                $price          = ($travelDistance * $ratePerKm * (int) $data['quantity']) + $surcharge;
            }
        }

        $order = Order::create([
            ...$data,
            'company_id'      => $companyId,
            'status'          => 'pending',
            'travel_distance' => $travelDistance,
            'price'           => $price,
        ]);

        $invoiceNumber = 'FACT-' . now()->year . '-' . str_pad($order->id, 5, '0', STR_PAD_LEFT);

        Invoice::create([
            'order_id'       => $order->id,
            'company_id'     => $companyId,
            'invoice_number' => $invoiceNumber,
            'status'         => 'unpaid',
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bestelling geplaatst!');
    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }
}

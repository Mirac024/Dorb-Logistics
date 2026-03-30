<?php

namespace App\Http\Controllers;

use App\Models\Truck;
use App\Models\TruckType;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class TruckController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trucks = Truck::paginate(10);
        return view('trucks.index', compact('trucks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $truckTypes = TruckType::all();
        return view('trucks.create', compact('truckTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'truck_type_id' => 'required|exists:truck_types,id',
            'license_plate' => 'required|unique:trucks,license_plate',
        ]);
        $truck = new Truck();
        $truck->truck_type_id = $request->truck_type_id;
        $truck->license_plate = $request->license_plate;
        $truck->save();
        ToastMagic::success('Vrachtwagen toegevoegd.');
        return redirect()->route('trucks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Truck $truck)
    {
        $truckTypes = TruckType::all();

        return view('trucks.edit', compact('truck', 'truckTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'truck_type_id' => 'required|exists:truck_types,id',
            'license_plate' => 'required|unique:trucks,license_plate,' . $id,
        ]);
        $truck = Truck::find($id);
        $truck->truck_type_id = $request->truck_type_id;
        $truck->license_plate = $request->license_plate;
        $truck->save();
        ToastMagic::success('Vrachtwagen bijgewerkt.');
        return redirect()->route('trucks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Truck $truck)
    {
        $truck->delete();
        ToastMagic::success('Vrachtwagen succesvol verwijderd.');
        return redirect()->route('trucks.index');
    }
}

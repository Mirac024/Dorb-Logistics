<?php

namespace App\Http\Controllers;

use App\Models\TruckType;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class TruckTypeController extends Controller
{
    public function index()
    {
        $types = TruckType::paginate(10);
        return view('truckTypes.index')->with('types', $types);
    }

    public function create()
    {
        return view('truckTypes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:truck_types,name',
            'capacity' => 'required|integer|min:1',
            'license_type' => 'required|in:C,D',
            'hasTrailer' => 'nullable|boolean',
        ]);

        $validated['hasTrailer'] = $request->has('hasTrailer');

        TruckType::create($validated);

        ToastMagic::success('Vrachtwagen Type toegevoegd.');

        return redirect()->route('trucktypes.index');
    }

    public function show(TruckType $trucktype)
    {
        //
    }

    public function edit(TruckType $trucktype)
    {
        return view('truckTypes.edit')->with('trucktype', $trucktype);
    }

    public function update(Request $request, TruckType $trucktype)
    {
        $validated = $request->validate([
            'name' => 'required|unique:truck_types,name,' . $trucktype->id,
            'capacity' => 'required|integer|min:1',
            'license_type' => 'required|in:C,D',
            'hasTrailer' => 'nullable|boolean',
        ]);

        $trucktype->update($validated);

        ToastMagic::success('Vrachtwagen Type bijgewerkt.');

        return redirect()->route('trucktypes.index');
    }

    public function destroy(TruckType $trucktype)
    {
        $trucktype->delete();

        ToastMagic::success('Vrachtwagen Type verwijderd.');

        return redirect()->route('trucktypes.index');
    }
}

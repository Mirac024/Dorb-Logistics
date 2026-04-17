<?php

namespace App\Http\Controllers;

use App\Models\DriverInformation;
use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = User::where('role', 'driver')
            ->with('driverInformation')
            ->get();

        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'          => 'required',
            'last_name'           => 'required',
            'email'               => 'required|email|unique:users,email',
            'phone_number'        => 'required',
            'licenses'            => 'required|array|min:1',
            'licenses.*'          => 'in:AM,A1,A2,A,B,BE,B96,C1,C1E,C,CE,D1,D1E,D,DE,T,G',
            'license_number'      => 'required|string|max:20',
            'license_expiry_date' => 'required|date',
        ]);

        if (!in_array('B', $request->licenses)) {
            return back()
                ->withInput()
                ->withErrors(['licenses' => 'De chauffeur moet minimaal rijbewijs B hebben om bij ons te werken.']);
        }

        if (now()->parse($request->license_expiry_date)->isPast()) {
            return back()
                ->withInput()
                ->withErrors(['license_expiry_date' => 'Het rijbewijs is verlopen. Voer een geldige vervaldatum in.']);
        }

        $user = User::create([
            'first_name'   => $request->first_name,
            'infix'        => $request->infix,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'password'     => Hash::make('password'),
            'role'         => 'driver',
        ]);

        DriverInformation::create([
            'user_id'             => $user->id,
            'licenses'            => $request->licenses,
            'license_number'      => $request->license_number,
            'license_expiry_date' => $request->license_expiry_date,
        ]);

        return redirect()->route('drivers.index')
            ->with('success', 'Chauffeur succesvol toegevoegd');
    }

    public function edit($id)
    {
        $driver = User::where('role', 'driver')
            ->with('driverInformation')
            ->findOrFail($id);

        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name'          => 'required',
            'last_name'           => 'required',
            'email'               => 'required|email',
            'phone_number'        => 'required',
            'licenses'            => 'required|array|min:1',
            'licenses.*'          => 'in:AM,A1,A2,A,B,BE,B96,C1,C1E,C,CE,D1,D1E,D,DE,T,G',
            'license_number'      => 'required|string|max:20',
            'license_expiry_date' => 'required|date',
        ]);

        if (!in_array('B', $request->licenses)) {
            return back()
                ->withInput()
                ->withErrors(['licenses' => 'De chauffeur moet minimaal rijbewijs B hebben om bij ons te werken.']);
        }

        if (now()->parse($request->license_expiry_date)->isPast()) {
            return back()
                ->withInput()
                ->withErrors(['license_expiry_date' => 'Het rijbewijs is verlopen. Voer een geldige vervaldatum in.']);
        }

        $user = User::where('role', 'driver')
            ->with('driverInformation')
            ->findOrFail($id);

        $user->update([
            'first_name'   => $request->first_name,
            'infix'        => $request->infix,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
        ]);

        $user->driverInformation->update([
            'licenses'            => $request->licenses,
            'license_number'      => $request->license_number,
            'license_expiry_date' => $request->license_expiry_date,
        ]);

        return redirect()->route('drivers.index')
            ->with('success', 'Chauffeur succesvol bijgewerkt');
    }

    public function destroy($id)
    {
        $user = User::where('role', 'driver')
            ->with('driverInformation')
            ->findOrFail($id);

        $user->driverInformation()->delete();
        $user->delete();

        return redirect()->route('drivers.index')
            ->with('success', 'Chauffeur verwijderd');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DriverInformation;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{

    public function index()
    {
        $drivers = User::where('role','driver')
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

            'first_name' => 'required',
            'last_name' => 'required',

            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required',

            'license' => 'required'

        ]);


        $user = User::create([

            'first_name' => $request->first_name,
            'infix' => $request->infix,
            'last_name' => $request->last_name,

            'email' => $request->email,
            'phone_number' => $request->phone_number,

            'password' => Hash::make('password'),

            'role' => 'driver'

        ]);


        DriverInformation::create([

            'user_id' => $user->id,
            'license' => $request->license

        ]);


        return redirect()->route('drivers.index')
            ->with('success','Chauffeur succesvol toegevoegd');

    }


    public function edit($id)
    {

        $driver = User::where('role','driver')
            ->with('driverInformation')
            ->findOrFail($id);

        return view('drivers.edit', compact('driver'));

    }


    public function update(Request $request, $id)
    {

        $request->validate([

            'first_name' => 'required',
            'last_name' => 'required',

            'email' => 'required|email',
            'phone_number' => 'required',

            'license' => 'required'

        ]);


        $user = User::where('role','driver')
            ->with('driverInformation')
            ->findOrFail($id);


        $user->update([

            'first_name' => $request->first_name,
            'infix' => $request->infix,
            'last_name' => $request->last_name,

            'email' => $request->email,
            'phone_number' => $request->phone_number

        ]);


        $user->driverInformation->update([

            'license' => $request->license

        ]);


        return redirect()
            ->route('drivers.index')
            ->with('success','Chauffeur succesvol bijgewerkt');

    }


    public function destroy($id)
    {

        $user = User::where('role','driver')
            ->with('driverInformation')
            ->findOrFail($id);


        $user->driverInformation()->delete();
        $user->delete();


        return redirect()->route('drivers.index')
            ->with('success','Chauffeur verwijderd');

    }

}
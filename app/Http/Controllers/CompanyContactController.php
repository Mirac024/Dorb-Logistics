<?php

namespace App\Http\Controllers;

use App\Models\User;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyContactController extends Controller
{
    public function create($company)
    {
        return view('companies.create-contact', compact('company'));
    }

    public function store(Request $request, $company)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'infix' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|unique:users,phone_number',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'infix' => $validated['infix'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
        ]);

        DB::table('company_user')->insert([
            'company_id' => $company,
            'user_id' => $user->id,
        ]);

        ToastMagic::success('Contactpersoon toegevoegd.');

        return redirect()->route('companies.index');
    }
}

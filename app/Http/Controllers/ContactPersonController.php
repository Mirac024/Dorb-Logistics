<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;
use App\Enum\Roles;
use Illuminate\Support\Facades\Password;
use App\Models\CompanyUser;

class ContactPersonController extends Controller
{
    public function create()
    {
        $companies = Company::all();

        return view('contact-person.create')->with('companies', $companies);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'infix' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone_number' => 'required|number|max:14',
            'company_id' => 'required|integer|exists:companies,id',
        ]);

        try {
            $user = new User();
            $user->first_name = $validated['first_name'];
            $user->infix = $validated['infix'];
            $user->last_name = $validated['last_name'];
            $user->email = $validated['email'];
            $user->phone_number = $validated['phone_number'];
            $user->role = ROles::CUSTOMER;
            $user->save();

            $company_user = new CompanyUser();
            $company_user->company_id = $validated['company_id'];
            $company_user->user_id = $user->id;
            $company_user->save();

            Password::sendResetLink(['email' => $user->email]);
        } catch (\Exception $exception) {
            return redirect()->route('contact-person.create')->with('error', $exception->getMessage());
        }

        return redirect()->to('/contact-person.create')->with('success', 'nieuw contact persoon succesvol aangemaakt');
    }
}

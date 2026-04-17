<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::with('addresses')->get();

        return view('companies.index', compact('companies'));
    }

    public function show(Company $company)
    {
        $company->load('addresses');

        $contactPerson = User::find($company->contact_person_id);
        $primaryAddress = $company->addresses->firstWhere('pivot.is_primary', true)
            ?? $company->addresses->first();

        return view('companies.show', compact('company', 'contactPerson', 'primaryAddress'));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = DB::table('companies')
            ->select(
                'id',
                'iban',
                'name',
                'email',
                'vat_number',
                'business_id',
                'country',
                'phone_number'
            )
            ->get();

        return view('companies.index', compact('companies'));
    }
}
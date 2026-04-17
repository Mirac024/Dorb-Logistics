<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $companyId = auth()->user()->companies()->first()->id;

        $invoices = Invoice::with('order.companyAddress.address')
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('order.companyAddress.address');

        return view('invoices.show', compact('invoice'));
    }
}

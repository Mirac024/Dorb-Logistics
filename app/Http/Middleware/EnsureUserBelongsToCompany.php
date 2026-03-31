<?php

namespace App\Http\Middleware;

use App\Models\Invoice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserBelongsToCompany
{
    public function handle(Request $request, Closure $next): Response
    {
        $userCompanyIds = auth()->user()->companies()->pluck('companies.id');

        $invoice = $request->route('invoice');

        if ($invoice instanceof Invoice && ! $userCompanyIds->contains($invoice->company_id)) {
            abort(403);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use App\Enum\Roles;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanner
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== Roles::PLANNER->value) {
            return redirect()->back()->with('error', 'U heeft geen toegang tot deze pagina');
        }

        return $next($request);
    }
}

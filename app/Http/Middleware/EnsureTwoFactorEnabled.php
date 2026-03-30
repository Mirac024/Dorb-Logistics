<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Not enabled at all
        if (is_null($user->two_factor_secret)) {
            return redirect()->route('profile.two-factor');
        }

        // Enabled but not confirmed
        if (is_null($user->two_factor_confirmed_at)) {
            return redirect()->route('profile.two-factor');
        }

        return $next($request);
    }
}

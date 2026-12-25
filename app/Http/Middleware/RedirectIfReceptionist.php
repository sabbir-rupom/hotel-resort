<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfReceptionist
{
    public function handle(Request $request, Closure $next, string $guard = 'receptionist'): Response
    {
        if (Auth::guard($guard)->check()) {
            return to_route('receptionist.dashboard');
        }

        return $next($request);
    }
}

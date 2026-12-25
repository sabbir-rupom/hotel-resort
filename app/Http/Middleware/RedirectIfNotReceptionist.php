<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotReceptionist
{
    public function handle(Request $request, Closure $next, string $guard = 'receptionist'): Response
    {
        if (! Auth::guard($guard)->check()) {
            return to_route('receptionist.login');
        }

        if ((int) Auth::guard($guard)->user()->status !== 1) {
            Auth::guard($guard)->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $notify[] = ['error', 'Your account has been deactivated.'];

            return to_route('receptionist.login')->withNotify($notify);
        }

        return $next($request);
    }
}

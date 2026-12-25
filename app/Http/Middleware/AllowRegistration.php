<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AllowRegistration
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! isTrue(getSetting('registration'))) {
            $notify[] = ['error', 'User Registration is Currently Disabled'];

            return back()->withNotify($notify);
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (gs()->maintenance_mode > 0) {
            return to_route('maintenance');
        }

        return $next($request);
    }
}

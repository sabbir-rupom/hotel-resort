<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user, 403, 'Unauthorized Access');

        if ($user->status && $user->ev && $user->sv) {
            return $next($request);
        }

        return to_route('user.authorization');
    }
}

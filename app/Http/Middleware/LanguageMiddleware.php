<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LanguageMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $code = $request->session()->get('lang') ?: defaultLanguage()->code;

        $request->session()->put('lang', $code);
        app()->setLocale($code);

        return $next($request);
    }
}

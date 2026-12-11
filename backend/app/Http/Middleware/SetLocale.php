<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Map the Accept-Language header to a supported application locale.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $header = strtolower($request->header('Accept-Language', ''));

        $locale = match (true) {
            str_contains($header, 'pt') => 'pt_BR',
            str_contains($header, 'es') => 'es',
            default => 'en',
        };

        app()->setLocale($locale);

        return $next($request);
    }
}

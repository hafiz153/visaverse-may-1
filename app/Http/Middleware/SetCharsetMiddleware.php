<?php

namespace App\Http\Middleware;

use Closure;

// Set the UTF-8 charset to the response headers

class SetCharsetMiddleware
{
    public function handle($request, Closure $next)
    {
        // Add the UTF-8 charset to the response headers
        $response = $next($request);
        // $response->headers->set('Content-Type', 'text/html; charset=UTF-8');

        return $response;
    }
}

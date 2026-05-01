<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MethodCheck
{
    public function handle(Request $request, Closure $next)
    {
        $requestMethod = $request->server->get('REQUEST_METHOD');

        // dd($requestMethod, $request->method());
        if ($request->method() !== $requestMethod) {
            return response()->json(['message' => 'Method Not Allowed'], 405);
        }
        return $next($request);
    }
}


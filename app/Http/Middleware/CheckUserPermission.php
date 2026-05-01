<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserPermission
{

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->type == "client") {
            return $next($request);
        }

        // var_dump('You do not have permission to access this page.');

        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }
}

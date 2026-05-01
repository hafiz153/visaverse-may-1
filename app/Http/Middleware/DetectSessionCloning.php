<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DetectSessionCloning
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $currentSession = DB::table('user_sessions')
                ->where('user_id', $user->id)
                ->where('session_id', session()->getId())
                ->first();

            if ($currentSession && ($currentSession->ip_address !== $request->ip() || $currentSession->device_type !== $request->header('User-Agent'))) {
                // Session cloning detected, force user to log out
                Auth::logout();
                Session::flush();

                return redirect(route('login'))->withErrors(['Session cloning detected, please log in again.']);
            }
        }

        return $next($request);
    }
}


<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CheckPasswordExpiry
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->type == "client") {


            if (Auth::check() && Auth::user()->force_password_change != 1 && Auth::user()->id != 1) {
                if ($request->route()->getName() == 'profile' || $request->route()->getName() == 'user.update' || $request->route()->getName() == 'verify-password') {
                    return $next($request);
                }
                return redirect()->route('profile', Auth::user()->id)->with('message', 'Please change your default password.');
            }

            if ($user) {
                $maxPasswordAge = now()->subDays(45);

                if (!auth()->user()->isA('super_admin') && $user->password_updated_at < $maxPasswordAge && $user->password_updated_at != null) {
                    throw ValidationException::withMessages([
                        'password' => ['Your password has expired. Please contact with the administrator.'],
                    ]);
                }
            }
        }
        
        return $next($request);

    }
}

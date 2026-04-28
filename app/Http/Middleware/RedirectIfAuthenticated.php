<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {

            # Check if guard is authenticated
            if (Auth::guard($guard)->check()) {

                # Super Admin
                if ($guard === 'super_admin' && Route::is('super-admin.*')) {
                    return redirect()->route('super-admin.dashboard');
                }

                # Doctor
                elseif ($guard === 'doctor' && Route::is('doctor.*')) {
                    return redirect()->route('doctor.dashboard');
                }
                # Dispensary
                elseif ($guard === 'dispensary' && Route::is('dispensary.*')) {
                    return redirect()->route('dispensary.dashboard');
                }
                # seo
                elseif ($guard === 'seo' && Route::is('seo.*')) {
                    return redirect()->route('seo.dashboard');
                }
                # Normal User
                else {
                    return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SeoPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, $permission = null): Response
    {
        // Check if SEO user is authenticated
        if (!Auth::guard('seo')->check()) {
            abort(401, 'Unauthorized');
        }

        $user = Auth::guard('seo')->user();

        // If no specific permission required, just check if user exists
        if (!$permission) {
            return $next($request);
        }

        // Check if user has the required permission using Spatie
        if (!$user->hasPermissionTo($permission)) {
            abort(403, 'Insufficient permissions');
        }

        return $next($request);
    }
}

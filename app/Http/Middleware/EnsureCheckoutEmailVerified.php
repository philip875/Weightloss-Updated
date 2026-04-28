<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks checkout if the authenticated customer has not verified their email.
 *
 * Kept separate from Laravel's built-in `verified` middleware so the rest of
 * the app (dashboard, consultation flow) can remain accessible while still
 * gating the high-stakes checkout/payment step on a confirmed email.
 */
class EnsureCheckoutEmailVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if ($user && is_null($user->email_verified_at)) {
            return redirect()
                ->route('verification.notice')
                ->with('warning', 'Please verify your email address before completing checkout.');
        }

        return $next($request);
    }
}

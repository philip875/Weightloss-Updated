<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Heartbeat for the doctor guard. Every authenticated doctor request writes
 * last_seen_at, so DoctorAvailabilityService can tell who's actually online
 * and route new orders only to them.
 *
 * Writes are throttled to once per minute per doctor to avoid a query on
 * every single request.
 */
class TrackDoctorActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $doctor = Auth::guard('doctor')->user();

        if ($doctor) {
            $last = $doctor->last_seen_at;
            if (!$last || $last->diffInSeconds(now()) > 60) {
                $doctor->forceFill(['last_seen_at' => now()])->saveQuietly();
            }
        }

        return $next($request);
    }
}

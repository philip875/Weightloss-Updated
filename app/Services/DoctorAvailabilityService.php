<?php

namespace App\Services;

use App\Models\Doctor;
use Illuminate\Support\Collection;

/**
 * Decides which prescribers are "available right now" to receive new
 * auto-assigned orders.
 *
 * Availability = is_active AND is_available AND last_seen_at within the
 * online window. The heartbeat comes from TrackDoctorActivity middleware.
 */
class DoctorAvailabilityService
{
    /**
     * Collection of Doctor models currently accepting new orders.
     */
    public function available(): Collection
    {
        $window = (int) config('prescriber.online_window_minutes', 60);
        $cutoff = now()->subMinutes($window);

        return Doctor::query()
            ->where('is_active', true)
            ->where('is_available', true)
            ->where(function ($q) use ($cutoff) {
                // last_seen_at null is treated as offline — they've never
                // logged in since the heartbeat was introduced.
                $q->where('last_seen_at', '>=', $cutoff);
            })
            ->get();
    }

    public function isOnline(Doctor $doctor): bool
    {
        $window = (int) config('prescriber.online_window_minutes', 60);
        return $doctor->is_active
            && $doctor->is_available
            && $doctor->last_seen_at
            && $doctor->last_seen_at->gte(now()->subMinutes($window));
    }
}

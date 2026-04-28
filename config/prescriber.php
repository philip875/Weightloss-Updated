<?php

/**
 * Tunables for the prescriber workload distribution system.
 */
return [
    /*
    | Minutes of inactivity after which a doctor is treated as offline for
    | the purposes of new-order auto-assignment, even if is_available=true.
    | Catches doctors who closed their browser without toggling off-shift.
    */
    'online_window_minutes' => (int) env('PRESCRIBER_ONLINE_WINDOW_MIN', 60),

    /*
    | When a doctor toggles themselves off-shift, whether to release any
    | of their unreviewed orders (status=pending) back to the pool so the
    | remaining available doctors can pick them up.
    */
    'release_pending_on_off_shift' => (bool) env('PRESCRIBER_RELEASE_ON_OFF_SHIFT', true),
];

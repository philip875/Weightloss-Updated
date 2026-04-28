<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Reorder reminders — when a prescribed medication is running out.
    |--------------------------------------------------------------------------
    |
    | Distinct from the existing OrderReminder system, which is a prescriber-
    | set follow-up reminder for treatment progress. This set is spawned
    | automatically when a prescription is issued and prompts the patient to
    | request a repeat BEFORE they run out.
    */

    'enabled' => (bool) env('REORDER_REMINDERS_ENABLED', true),

    // Days before expected run-out to send the reminder. e.g. 7 means
    // "remind them one week before they run out".
    'lead_time_days' => (int) env('REORDER_REMINDER_LEAD_DAYS', 7),

    // If we can't determine a delivery / shipped date, how many days after
    // the prescription was issued do we assume the supply starts?
    // Conservative default — avoids under-estimating run-out.
    'default_shipping_days' => (int) env('REORDER_SHIPPING_LAG_DAYS', 2),

    /*
    |--------------------------------------------------------------------------
    | Duration text → days parser rules
    |--------------------------------------------------------------------------
    | Used when prescription_items.duration is plain text. Extend as needed.
    */
    'duration_parsing' => [
        'week' => 7,
        'weeks' => 7,
        'month' => 30,
        'months' => 30,
        'day' => 1,
        'days' => 1,
    ],
];

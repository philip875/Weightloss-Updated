<?php

/*
 * ============================================================================
 * ADDITIONS to routes/console.php
 * ============================================================================
 *
 * Append to your existing routes/console.php. Do not replace the file.
 */

use App\Jobs\SendAmendmentReminderJob;
use App\Jobs\SendReorderReminderEmailsJob;
use Illuminate\Support\Facades\Schedule;

/* ─── Phase 2 — Amendment charge reminders ────────────────────────────── */
// Hourly sweep for outstanding amendment charges. Sends up to 3 reminders
// at ~24/48/72h, then escalates to support review in the audit log.
Schedule::job(new SendAmendmentReminderJob())
    ->hourly()
    ->name('amendment-reminders')
    ->withoutOverlapping()
    ->onOneServer();

/* ─── Phase 4 — Reorder reminders ─────────────────────────────────────── */
// Daily sweep at 09:00 UK time. Finds every prescription reminder due today,
// emails the patient with a repeat-prescription CTA, marks status=sent.
Schedule::job(new SendReorderReminderEmailsJob())
    ->dailyAt('09:00')
    ->name('reorder-reminders')
    ->withoutOverlapping()
    ->onOneServer();

<?php

/*
 * ============================================================================
 * ADDITIONS to routes/customer.php
 * ============================================================================
 *
 * Append the routes below INSIDE the existing `auth:web` middleware group
 * (or wherever your customer portal routes live).
 */

use App\Http\Controllers\Customer\ReorderReminderController;
use Illuminate\Support\Facades\Route;

/* ─── Phase 4 — Reorder reminders ─────────────────────────────────────── */
Route::prefix('reminders/reorder')->name('customer.reminders.')->group(function () {
    Route::get('/', [ReorderReminderController::class, 'index'])->name('index');
    Route::post('/{reminder}/dismiss', [ReorderReminderController::class, 'dismiss'])->name('dismiss');
});

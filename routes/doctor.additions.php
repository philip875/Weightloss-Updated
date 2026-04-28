<?php

/*
 * ============================================================================
 * ADDITIONS to routes/doctor.php
 * ============================================================================
 *
 * Append the routes below INSIDE the existing `auth:doctor` middleware group.
 * Also add the `use` imports at the top of your doctor.php file.
 */

use App\Http\Controllers\Doctor\AiSummaryController;
use App\Http\Controllers\Doctor\DoctorOrderController;
use Illuminate\Support\Facades\Route;

/* ─── Phase 3 — AI consultation summary regenerate ────────────────────── */
// Prescriber-initiated. Rate-limited to 5/h per doctor per order in the
// controller so a bored clinician doesn't burn API credits.
Route::post('/orders/{order}/ai-summary/regenerate', [AiSummaryController::class, 'regenerate'])
    ->name('orders.ai-summary.regenerate');

/* ─── Phase 4 — Partial approval ──────────────────────────────────────── */
// Prescriber accepts a subset of basket items. The rest are removed and
// auto-refunded via the RefundRequestObserver. Paid-before-review enforced.
Route::post('/orders/{order}/partially-approve', [DoctorOrderController::class, 'partiallyApprove'])
    ->name('orders.partially-approve')
    ->middleware('order.paid');

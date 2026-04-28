<?php

/*
 * ============================================================================
 * PHASE 2 MODIFICATIONS to routes/doctor.php
 * ============================================================================
 *
 * Rather than adding new routes, this patch wraps the existing prescriber
 * action endpoints with the `order.paid` middleware so unpaid orders can't
 * be approved/prescribed/amended/rejected.
 *
 * Inside routes/doctor.php — find these lines and add the middleware:
 *
 *   BEFORE:
 *     Route::put('orders/{order}/approve',  [DoctorOrderController::class, 'approveOrder'])->name('orders.approve');
 *     Route::put('orders/{order}/status',   [DoctorOrderController::class, 'updateStatus'])->name('update-status');
 *     Route::post('/orders/{order}/prescribe', [DoctorOrderController::class, 'prescribeOrder'])->name('orders.prescribe');
 *     Route::post('/orders/{order}/amend', [AmendmentController::class, 'amendOrder'])->name('orders.amend');
 *
 *   AFTER:
 *     Route::put('orders/{order}/approve',  [DoctorOrderController::class, 'approveOrder'])
 *         ->name('orders.approve')
 *         ->middleware('order.paid');
 *     Route::put('orders/{order}/status',   [DoctorOrderController::class, 'updateStatus'])
 *         ->name('update-status')
 *         ->middleware('order.paid');
 *     Route::post('/orders/{order}/prescribe', [DoctorOrderController::class, 'prescribeOrder'])
 *         ->name('orders.prescribe')
 *         ->middleware('order.paid');
 *     Route::post('/orders/{order}/amend', [AmendmentController::class, 'amendOrder'])
 *         ->name('orders.amend')
 *         ->middleware('order.paid');
 *
 * Leave read-only routes (view order, see audit, view items) untouched —
 * we want support to be able to look at unpaid orders for investigation.
 *
 * The middleware alias is registered in bootstrap/app.php — see
 * bootstrap/app.php.snippet.
 */

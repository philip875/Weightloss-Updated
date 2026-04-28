<?php

/*
 * ============================================================================
 * PHASE 2 ADDITIONS to routes/superadmin.php
 * ============================================================================
 *
 * Add these `use` imports at the top of routes/superadmin.php:
 *
 *     use App\Http\Controllers\SuperAdmin\StaffController;
 *     use App\Http\Controllers\SuperAdmin\RoleController;
 *     use App\Http\Controllers\SuperAdmin\OrderAuditController;
 *     use App\Http\Controllers\SuperAdmin\RevenueAnalyticsController;
 *
 * Then paste everything below INSIDE the `Route::middleware('auth:super_admin')`
 * group that already exists in your routes/superadmin.php.
 *
 * All routes are gated by Spatie 'can:<permission>' middleware, which fires
 * via the controller constructors — no extra group wrapping needed.
 */

use App\Http\Controllers\SuperAdmin\OrderAuditController;
use App\Http\Controllers\SuperAdmin\RevenueAnalyticsController;
use App\Http\Controllers\SuperAdmin\RoleController;
use App\Http\Controllers\SuperAdmin\StaffController;
use Illuminate\Support\Facades\Route;

/* ─── Staff management (super admins + permission-scoped back-office) ─── */
Route::prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [StaffController::class, 'index'])->name('index');
    Route::get('/create', [StaffController::class, 'create'])->name('create');
    Route::post('/', [StaffController::class, 'store'])->name('store');
    Route::get('/{staff}/edit', [StaffController::class, 'edit'])->name('edit');
    Route::put('/{staff}', [StaffController::class, 'update'])->name('update');
    Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('destroy');
    Route::patch('/{staff}/toggle-status', [StaffController::class, 'toggleStatus'])->name('toggle-status');
});

/* ─── Roles & permissions ────────────────────────────────────────────── */
Route::prefix('roles')->name('roles.')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->name('index');
    Route::post('/', [RoleController::class, 'store'])->name('store');
    Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
    Route::put('/{role}', [RoleController::class, 'update'])->name('update');
    Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
});

/* ─── Order audit log ─────────────────────────────────────────────────── */
Route::get('/orders/{order}/audit', [OrderAuditController::class, 'show'])
    ->name('orders.audit');
Route::get('/orders/{order}/audit/feed', [OrderAuditController::class, 'feed'])
    ->name('orders.audit.feed');

/* ─── Revenue analytics (finance-only) ────────────────────────────────── */
Route::prefix('analytics')->name('analytics.')->group(function () {
    Route::get('/revenue', [RevenueAnalyticsController::class, 'index'])->name('revenue');
    // The existing PrescriberAnalyticsController at /super-admin/prescribers/analytics
    // should be updated with a ->middleware('can:analytics.clinical') check —
    // see PHASE_2_GUIDE.md for the one-line change.
});

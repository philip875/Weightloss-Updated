<?php
use App\Http\Controllers\Dispensary\Auth\PasswordController;
use App\Http\Controllers\Dispensary\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Dispensary\ProfileController;
 use App\Http\Controllers\Dispensary\PatientController;
use App\Http\Controllers\Dispensary\orders\OrderController;
use App\Http\Controllers\Dispensary\DispensaryController;
use App\Http\Controllers\Dispensary\DashboardController;
use App\Http\Controllers\Dispensary\DispensaryNotificationController;
use App\Http\Controllers\Api\OrderCommentController;
use App\Http\Controllers\PrescriptionPdfController;
 use Illuminate\Support\Facades\Route;
Route::prefix('dispensary')->name('dispensary.')->group(function () {
    Route::middleware('guest:dispensary')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
    });
     Route::middleware('auth:dispensary')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Signed prescription PDF — for the dispensary to pack and label
        Route::get('/prescriptions/{prescription}/pdf', [PrescriptionPdfController::class, 'forDispensary'])
            ->name('prescriptions.pdf');
        // orders details
             Route::resource('orders', OrderController::class);
            Route::controller(OrderController::class)->group(function () {
            Route::post('orders/{order}/items', 'addItem')->name('orders.add-item');
            Route::put('orders/{order}/status', 'updateStatus')->name('orders.update-status');
            Route::post('orders/batch-ship', 'batchShip')->name('orders.batch-ship');
            Route::post('orders/batch-update-status', 'batchUpdateStatus')->name('orders.batch-update-status');
            Route::post('orders/{order}/shipping', 'addShippingDetails')->name('orders.shipping');
            Route::put('orders/{order}/mark-as-shipped', 'markAsShipped')->name('orders.mark-shipped');
            Route::put('orders/{order}/mark-as-delivered', 'markAsDelivered')->name('orders.mark-delivered');
            Route::get('orders/{order}/status-history', 'statusHistory')->name('orders.status-history');
            Route::get('orders/status/approved', 'approvedOrders')->name('orders.approved');
            Route::get('orders/status/shipped', 'shippedOrders')->name('orders.shipped');
            Route::get('orders/status/delivered',   'deliveredOrders')->name('orders.delivered');
            Route::get('orders/status/shipping-failed',   'shippingFailedOrders')->name('orders.shipping-failed');
            Route::get('orders/status/cancelled',  'cancelledOrders')->name('orders.cancelled');
            Route::post('/orders/{order}/comments', [OrderCommentController::class, 'store'])->name('order-comments.store');
        });

        // Notification routes
        Route::get('/notifications', [DispensaryNotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/count', [DispensaryNotificationController::class, 'getUnreadCount'])->name('notifications.count');
        Route::post('/notifications/mark-read', [DispensaryNotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [DispensaryNotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

        // Patients Routes (Add Controller for this)
        // Route::get('/patients/awaiting', [PatientController::class, 'awaiting'])->name('awaiting');
        // Route::get('/patients/scripts', [PatientController::class, 'scripts'])->name('scripts');
        // Route::get('/patients/all', [PatientController::class, 'index'])->name('all');

        // Logout Route (POST request)
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
});

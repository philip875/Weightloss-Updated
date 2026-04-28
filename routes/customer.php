<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Website\ConsultationController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\ChatController;
use App\Http\Controllers\Customer\RefundController;
use App\Http\Controllers\Customer\ReOrderController;
use App\Http\Controllers\Customer\ReminderController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\WeightTrackingController;
use App\Http\Controllers\Customer\PrescribeOrderController;
use App\Http\Controllers\Customer\InfoRequestController;
use App\Http\Controllers\ProfileController;

Route::middleware(['auth:web'])->group(function () {
   Route::post('/submit', [ConsultationController::class, 'submitForm'])->name('submit');
   Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/consultations/create', [ConsultationController::class, 'create'])->name('customer.consultations.create');
     Route::get('/chat', [App\Http\Controllers\Customer\ChatController::class, 'index'])->name('chat.index');
    Route::post('/message/send', [App\Http\Controllers\Customer\ChatController::class, 'sendMessage'])->name('message.send');
    Route::post('/chat/mark-read', [App\Http\Controllers\Customer\ChatController::class, 'markAsRead'])->name('chat.mark-read');
    Route::get('/chats/{chatId}/latest-messages', [App\Http\Controllers\Customer\ChatController::class, 'getLatestMessages'])->name('chats.latest-messages');
    Route::get('/chats/{chatId}/new-messages', [App\Http\Controllers\Customer\ChatController::class, 'getNewMessages'])->name('chats.new-messages');
    Route::post('/chats/online-status', [App\Http\Controllers\Customer\ChatController::class, 'updateOnlineStatus'])->name('chats.online-status');
    Route::post('/chats/typing', [App\Http\Controllers\Customer\ChatController::class, 'handleTyping'])->name('chats.typing');

    // Weight tracking routes
    Route::prefix('weight-tracking')->name('weight-tracking.')->group(function () {
        Route::get('/data', [WeightTrackingController::class, 'getWeightData'])->name('data');
        Route::post('/records', [WeightTrackingController::class, 'store'])->name('store');
        Route::put('/records/{weightRecord}', [WeightTrackingController::class, 'update'])->name('update');
        Route::delete('/records/{weightRecord}', [WeightTrackingController::class, 'destroy'])->name('destroy');
        Route::get('/records', [WeightTrackingController::class, 'index'])->name('index');
    });
   Route::resource('orders', CustomerController::class)->names('customer.orders');
  Route::get('orders/{order}/view', [CustomerController::class, 'show'])->name('orders.view');
  Route::put('orders/{order}/cancel', [CustomerController::class, 'cancelOrder'])->name('orders.cancel');
  Route::get('orders/{order}/invoice', [CustomerController::class, 'downloadInvoice'])->name('orders.invoice');

  // Re-order functionality
    Route::get('/orders/{order}/items', [ReOrderController::class, 'getOrderItems'])->name('orders.items');
    Route::post('/orders/{order}/reorder', [ReOrderController::class, 'createReOrder'])->name('orders.reorder');

    // Consultation Re-order functionality
    Route::get('/consultation/reorder/{order}', [ReOrderController::class, 'showConsultationReorder'])->name('customer.consultation.reorder');
    Route::post('/consultation/reorder/{order}/save-answers', [ReOrderController::class, 'saveConsultationAnswers'])->name('customer.consultation.reorder.save-answers');
    Route::post('/consultation/reorder/{order}/save-media', [ReOrderController::class, 'saveMediaFiles'])->name('customer.consultation.reorder.save-media');
    Route::post('/consultation/reorder/{order}/submit', [ReOrderController::class, 'submitConsultationReorder'])->name('customer.consultation.reorder.submit');

    // Checkout routes — gated on verified email so payments cannot be placed
    // from an unverified/fake account.
    Route::middleware('checkout.verified')->group(function () {
        Route::get('/checkout/{order}', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout/{order}/process', [CheckoutController::class, 'processSuperPayment'])->name('checkout.process');
        Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/checkout/{order}/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
        Route::get('/checkout/{order}/failure', [CheckoutController::class, 'failure'])->name('checkout.failure');
    });

  // Add reminder routes
  Route::get('orders/{order}/reminder', [ReminderController::class, 'getReminderData'])->name('orders.reminder');
  Route::get('/reminders/active', [ReminderController::class, 'getActiveReminders'])->name('reminders.active');

Route::post('/dashboard/add-note', [DashboardController::class, 'addNote'])->name('dashboard.add-note');

// Regular refunds
Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::get('/refunds/{refundRequest}', [RefundController::class, 'show'])->name('refunds.show');
    Route::post('/orders/{order}/refund', [RefundController::class, 'store'])->name('orders.refund');
    Route::post('/refunds/{refundRequest}/cancel', [RefundController::class, 'cancelRefund'])->name('refunds.cancel');

// NEW: Prescribe Orders Routes
Route::prefix('prescribe')->name('customer.prescribe.')->group(function () {
    // Prescribe Orders
    Route::get('/orders', [PrescribeOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [PrescribeOrderController::class, 'show'])->name('orders.show');    // Prescribe Order Payments
    Route::get('/orders/{order}/payment', [PrescribeOrderController::class, 'paymentCheckout'])->name('orders.payment');
    Route::post('/orders/{order}/create-payment', [PrescribeOrderController::class, 'createPaymentCheckout'])->name('orders.create-payment');
    Route::post('/orders/{order}/process-payment', [PrescribeOrderController::class, 'processPayment'])->name('orders.process-payment');

    // Prescribe Refunds
    Route::get('/refunds', [PrescribeOrderController::class, 'refunds'])->name('refunds');
    Route::get('/refunds/{refundRequest}', [PrescribeOrderController::class, 'showRefund'])->name('refunds.show');

    // API endpoint for prescribe order stats
    Route::get('/stats', [PrescribeOrderController::class, 'getStats'])->name('stats');
});

  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Outstanding prescriber questions — customer views and answers them here
    Route::get('/info-requests', [InfoRequestController::class, 'index'])->name('info-requests.index');
    Route::post('/info-requests/{infoRequest}/respond', [InfoRequestController::class, 'respond'])
        ->name('info-requests.respond');

    // Consultation routes — mutate medical answers and must remain authenticated
    Route::post('/consultation/update-single-answer', [ConsultationController::class, 'updateSingleAnswer'])
        ->name('consultation.update-single-answer');

    Route::post('/consultation/update-reorder', [ConsultationController::class, 'updateReorderAnswers'])
        ->name('consultation.update-reorder');

    Route::get('/consultation/media-upload/{orderId}', [ConsultationController::class, 'showMediaUpload'])
        ->name('consultation.media-upload');
 });
// Authentication routes
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

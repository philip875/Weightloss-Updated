<?php
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Doctor\Auth\AuthenticatedSessionController as AuthController;
use App\Http\Controllers\Doctor\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Doctor\ProfileController;
use App\Http\Controllers\Doctor\DoctorOrderController;
use App\Http\Controllers\Doctor\GpEmailLogController;
use App\Http\Controllers\Doctor\ChatController;
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\NotificationController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\DoctorReminderController;
use App\Http\Controllers\Doctor\AmendmentController;
use App\Http\Controllers\Doctor\InfoRequestController;
use App\Http\Controllers\Doctor\AvailabilityController;
use App\Http\Controllers\Api\OrderCommentController;
use App\Livewire\SuperAdmin\Chat;
Route::prefix('doctor')->name('doctor.')->group(function () {
    Route::middleware('guest:doctor')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
    });
    Route::middleware('auth:doctor')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Notification routes
        Route::controller(NotificationController::class)->group(function () {
            Route::get('/notifications', 'index')->name('notifications.index');
            Route::get('/notifications/count', 'getUnreadCount')->name('notifications.count');
            Route::post('/notifications/mark-read', 'markAsRead')->name('notifications.mark-read');
            Route::post('/notifications/mark-all-read', 'markAllAsRead')->name('notifications.mark-all-read');
        });

        // Chat routes
             Route::get('/chats/{userId}', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chats/send', [ChatController::class, 'sendMessage'])->name('chats.send');
    Route::post('/chats/mark-read', [ChatController::class, 'markAsRead'])->name('chats.mark-read');
    Route::get('/chats/{chatId}/latest-messages', [ChatController::class, 'getLatestMessages'])->name('chats.latest-messages');
    Route::get('/chats/{chatId}/new-messages', [ChatController::class, 'getNewMessages'])->name('chats.new-messages');
    Route::get('/chats/unread-count', [ChatController::class, 'getUnreadCount'])->name('chats.unread-count');
    Route::post('/chats/typing', [ChatController::class, 'handleTyping'])->name('chats.typing');
    Route::post('/chats/online-status', [ChatController::class, 'updateOnlineStatus'])->name('chats.online-status');
    Route::get('/chats/{userId}/consultation-submission', [ChatController::class, 'getConsultationSubmission'])->name('chats.consultation-submission');

        // Order Management Routes
        Route::resource('orders', DoctorOrderController::class);
        Route::get('/patients', [DoctorOrderController::class, 'allPatients'])->name('patients.all');
        Route::get('/awaiting-patients', [DoctorOrderController::class, 'awaitingPatients'])->name('patients.awaiting');
        Route::get('/rejected-patients', [DoctorOrderController::class, 'rejectedPatients'])->name('patients.rejected');
        Route::resource('chat', ChatController::class);
        Route::put('orders/{order}/approve', [DoctorOrderController::class, 'approveOrder'])->name('orders.approve');
        Route::put('orders/{order}/status',[DoctorOrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/orders/{order}/prescribe', [DoctorOrderController::class, 'prescribeOrder'])
        ->name('orders.prescribe');
        Route::get('/orders/{order}/items-for-prescription', [DoctorOrderController::class, 'itemsForPrescription'])
            ->name('orders.items-for-prescription');
        Route::get('/prescriptions/{prescription}/pdf', [DoctorOrderController::class, 'prescriptionPdf'])
            ->name('prescriptions.pdf');
        Route::post('/orders/{order}/comments', [OrderCommentController::class, 'store'])->name('order-comments.store');
        Route::post('/orders/{order}/send-gp-notification', [DoctorOrderController::class, 'sendGpNotification'])->name('orders.send-gp-notification');

        // GP Email Logs Routes
        Route::get('/gp-email-logs', [GpEmailLogController::class, 'index'])->name('gp-email-logs.index');
        Route::get('/gp-email-logs/{id}', [GpEmailLogController::class, 'show'])->name('gp-email-logs.show');
         Route::post('/orders/{order}/amend', [AmendmentController::class, 'amendOrder'])
        ->name('orders.amend');
    Route::get('/orders/{order}/amendment-details', [AmendmentController::class, 'getAmendmentDetails'])
        ->name('orders.amendment-details');

        // Request-more-info: moves order to awaiting_customer_info and notifies patient
        Route::post('/orders/{order}/info-requests', [InfoRequestController::class, 'store'])
            ->name('orders.info-requests.store');
        Route::get('/orders/{order}/info-requests', [InfoRequestController::class, 'index'])
            ->name('orders.info-requests.index');
    Route::get('prescriber/chat', [ChatController::class, 'chat'])->name('new.chat.index');



        // Profile routes
        Route::controller(ProfileController::class)->group(function () {
            Route::get('/profile', 'edit')->name('profile.edit');
            Route::patch('/profile', 'update')->name('profile.update');
            Route::delete('/profile', 'destroy')->name('profile.destroy');
        });

        Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

        // Consultation Reviews API
        Route::get('/consultation/reviews/order/{orderId}', [App\Http\Controllers\ConsultationReviewController::class, 'getOrderReviewsForDoctor'])->name('consultation.reviews.order');

        // Prescriber availability (on-shift / off-shift) toggle
        Route::post('/availability', [AvailabilityController::class, 'update'])->name('availability.update');

        // Reminder routes
        Route::post('orders/{order}/reminder', [DoctorReminderController::class, 'setReminder'])->name('orders.reminder.set');
        Route::get('orders/{order}/reminder', [DoctorReminderController::class, 'getReminderData'])->name('orders.reminder.get');
        Route::delete('orders/{order}/reminder', [DoctorReminderController::class, 'cancelReminder'])->name('orders.reminder.cancel');
        Route::get('reminders/active', [DoctorReminderController::class, 'getActiveReminders'])->name('reminders.active');
    });
});

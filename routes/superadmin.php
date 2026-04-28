<?php

use App\Http\Controllers\SuperAdmin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\SuperAdmin\Auth\PasswordController;
use App\Http\Controllers\SuperAdmin\ProfileController;
use App\Http\Controllers\SuperAdmin\ConsultationController;
use App\Http\Controllers\SuperAdmin\CategoryController;
use App\Http\Controllers\SuperAdmin\ProductController;
use App\Http\Controllers\SuperAdmin\ProductImportController;
use App\Http\Controllers\SuperAdmin\Orders\OrderController;
use App\Http\Controllers\SuperAdmin\DispensaryController;
use App\Http\Controllers\SuperAdmin\DoctorController;
use App\Http\Controllers\SuperAdmin\CustomerController;
use App\Http\Controllers\SuperAdmin\DiscountController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\SideProductController;
use App\Http\Controllers\SuperAdmin\RefundController;
use App\Http\Controllers\SuperAdmin\SuperAdminNotificationController;
use App\Http\Controllers\SuperAdmin\GpLocationController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\OrderCommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Doctor\ChatController;
use App\Http\Controllers\SuperAdmin\ConsultationPackageController;
use App\Http\Controllers\SuperAdmin\PrescriberWorkloadController;
use App\Http\Controllers\SuperAdmin\PrescriberAnalyticsController;
use App\Http\Controllers\SuperAdmin\RxRecipientController;

 Route::prefix('super-admin')->name('super-admin.')->group(function () {

    // Guest Routes
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
    });

    // Authenticated Routes
    Route::middleware('auth:super_admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
   Route::get('/dashboard/analytics', [DashboardController::class, 'getAnalyticsData'])
        ->name('dashboard.analytics');

        // Prescriber workload + analytics
        Route::prefix('prescribers')->name('prescribers.')->group(function () {
            Route::get('/workload', [PrescriberWorkloadController::class, 'index'])->name('workload');
            Route::post('/{doctor}/reassign', [PrescriberWorkloadController::class, 'reassign'])->name('reassign');
            Route::post('/{doctor}/availability', [PrescriberWorkloadController::class, 'setAvailability'])->name('set-availability');
            Route::get('/analytics', [PrescriberAnalyticsController::class, 'index'])->name('analytics');
        });

        // Rx email recipients — addresses that auto-receive every issued prescription PDF
        Route::prefix('rx-recipients')->name('rx-recipients.')->group(function () {
            Route::get('/', [RxRecipientController::class, 'index'])->name('index');
            Route::post('/', [RxRecipientController::class, 'store'])->name('store');
            Route::put('/{rxRecipient}', [RxRecipientController::class, 'update'])->name('update');
            Route::patch('/{rxRecipient}/toggle', [RxRecipientController::class, 'toggle'])->name('toggle');
            Route::delete('/{rxRecipient}', [RxRecipientController::class, 'destroy'])->name('destroy');
        });
        // Consultations
        Route::resource('consultations', ConsultationController::class);
        Route::post('consultations/{consultation}/status', [ConsultationController::class, 'updateStatus'])
            ->name('consultations.update-status');

        // Categories
        Route::resource('categories', CategoryController::class);
        Route::post('categories/{category}/status', [CategoryController::class, 'updateStatus'])->name('categories.update-status');
        Route::post('categories/{category}/featured', [CategoryController::class, 'updateFeatured'])->name('categories.update-featured');

        // Products
        Route::resource('products', ProductController::class);
        Route::resource('side-products', SideProductController::class);
        Route::get('/api/products/{id}/related-products', [ProductApiController::class, 'getRelatedProducts']);
        Route::post('products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.update-status');
        Route::post('products/{product}/featured', [ProductController::class, 'updateFeatured'])->name('products.update-featured');
        Route::post('products/{product}/bestseller', [ProductController::class, 'updateBestseller'])->name('products.update-bestseller');

        // Product Import
        Route::get('product/import', [ProductImportController::class, 'showImportForm'])->name('products.import');
        Route::post('products/import', [ProductImportController::class, 'import'])->name('products.import.process');
        Route::get('products/import/template', [ProductImportController::class, 'downloadTemplate'])->name('products.import.template');
        Route::get('products/import/sample', [ProductImportController::class, 'downloadSampleData'])->name('products.import.sample');

        // Dispensaries
        Route::resource('dispensaries', DispensaryController::class);
        Route::put('dispensaries/{dispensary}/toggle-status', [DispensaryController::class, 'toggleStatus'])->name('dispensaries.toggle-status');
            // Doctors
        Route::resource('prescriber', DoctorController::class);
        Route::put('doctors/{doctors}/toggle-status', [DoctorController::class, 'toggleStatus'])->name('doctors.toggle-status');
        Route::resource('customers', CustomerController::class);
        Route::put('customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        
        // GP Locations Management
        Route::prefix('gp-locations')->name('gp-locations.')->group(function () {
            Route::get('/', [GpLocationController::class, 'index'])->name('index');
            Route::get('/search', [GpLocationController::class, 'search'])->name('search');
            Route::get('/{gpLocation}/edit', [GpLocationController::class, 'edit'])->name('edit');
            Route::put('/{gpLocation}', [GpLocationController::class, 'update'])->name('update');
            Route::get('/{gpLocation}', [GpLocationController::class, 'show'])->name('show');
            Route::post('/{gpLocation}/update-email', [GpLocationController::class, 'updateEmail'])->name('update-email');
            Route::post('/bulk-update-emails', [GpLocationController::class, 'bulkUpdateEmails'])->name('bulk-update-emails');
        });

             Route::resource('orders', OrderController::class);
            Route::controller(OrderController::class)->group(function () {
                Route::post('orders/{order}/items', 'addItem')->name('orders.add-item');
                Route::put('orders/{order}/status', 'updateStatus')->name('orders.update-status');
                Route::post('orders/{order}/shipping', 'addShippingDetails')->name('orders.shipping');
                Route::put('orders/{order}/mark-as-shipped', 'markAsShipped')->name('orders.mark-shipped');
                Route::put('orders/{order}/mark-as-delivered', 'markAsDelivered')->name('orders.mark-delivered');
                Route::get('orders/{order}/status-history', 'statusHistory')->name('orders.status-history');
                Route::get('orders/status/pending',   'pendingOrders')->name('orders.pending');
               Route::get('orders/status/approved',  'approvedOrders')->name('orders.approved');
               Route::get('orders/status/shipped',  'shippedOrders')->name('orders.shipped');
               Route::get('orders/status/delivered',  'deliveredOrders')->name('orders.delivered');
               Route::get('orders/status/shipping-failed', 'shippingFailedOrders')->name('orders.shipping-failed');
            Route::get('orders/status/rejected',  'cancelledOrders')->name('orders.cancelled');
            });
        Route::post('/orders/{order}/comments', [OrderCommentController::class, 'store'])->name('order-comments.store');

         Route::resource('discounts', DiscountController::class);
         Route::get('discounts/{discount}/toggle-status', [DiscountController::class, 'toggleStatus'])
        ->name('discounts.toggle-status');
           Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::get('/refunds/{refundRequest}', [RefundController::class, 'show'])->name('refunds.show');
    Route::post('/refunds/{refundRequest}/approve', [RefundController::class, 'approve'])->name('refunds.approve');
    Route::post('/refunds/{refundRequest}/reject', [RefundController::class, 'reject'])->name('refunds.reject');
    Route::post('/refunds/{refundRequest}/process', [RefundController::class, 'processRefund'])->name('refunds.process');
// Consultation Packages Routes
Route::prefix('consultation-packages')->name('consultation-packages.')->group(function () {
    Route::get('/', [ConsultationPackageController::class, 'index'])->name('index');
    Route::get('/create', [ConsultationPackageController::class, 'create'])->name('create');
    Route::post('/', [ConsultationPackageController::class, 'store'])->name('store');
    Route::get('/{consultationPackage}', [ConsultationPackageController::class, 'show'])->name('show');
    Route::get('/{consultationPackage}/edit', [ConsultationPackageController::class, 'edit'])->name('edit');
    Route::put('/{consultationPackage}', [ConsultationPackageController::class, 'update'])->name('update');
    Route::delete('/{consultationPackage}', [ConsultationPackageController::class, 'destroy'])->name('destroy');
    Route::post('/update-order', [ConsultationPackageController::class, 'updateOrder'])->name('update-order');
});
//chat route
    Route::get('chat', [ChatController::class, 'chat'])->name('chat.index');
// notification
Route::get('/notifications', [SuperAdminNotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/mark-read', [SuperAdminNotificationController::class, 'markAsRead'])->name('notifications.mark-read');
Route::post('/notifications/mark-all-read', [SuperAdminNotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
         Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
         Route::put('password', [PasswordController::class, 'update'])->name('password.update');
         Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
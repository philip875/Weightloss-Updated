<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\ProductController;
use App\Http\Controllers\Website\AboutController;
use App\Http\Controllers\Website\PrivacyPolicyController;
use App\Http\Controllers\Website\TermsConditionController;
use App\Http\Controllers\Website\DeliveryReturnController;
use App\Http\Controllers\Website\HowItWorksController;
use App\Http\Controllers\Website\BlogController;
use App\Http\Controllers\Website\ContactUsController;
use App\Http\Controllers\Website\WhatYouPayController;
use App\Http\Controllers\Website\ProductReviewController;
use App\Http\Controllers\Website\PaymentController;
use App\Http\Controllers\Website\SitemapController;
use App\Http\Controllers\Website\DiscountController;
use App\Http\Controllers\Website\PageController;
use App\Http\Controllers\Website\NewsletterController ;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\ChatController;
use App\Http\Controllers\SuperAdmin\SideProductController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AuthenticatedSessionController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ConsultationReviewController;
use App\Http\Controllers\Consultation\BodyPhotoController;
use App\Http\Controllers\OrderPaymentController;
use App\Http\Controllers\UploadVerification;
use App\Http\Controllers\Api\GpLocationApiController;

// API Routes for GP Locations (public access for registration/consultation)
Route::prefix('api/gp-locations')->group(function () {
    Route::get('/search', [GpLocationApiController::class, 'search']);
    Route::get('/{id}', [GpLocationApiController::class, 'show']);
});

Broadcast::routes(['middleware' => ['web', 'auth:web']]);
    Route::middleware('guest:web')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store']);
    });
// Website routes
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/responsible-pharmacist', [HomeController::class, 'pharmacist'])->name('pharmacist');
Route::get('/products/list', [ProductController::class, 'products'])->name('products');
Route::get('/weightloss-treatments/mounjaro', [PageController::class, 'Mounjaro'])->name('Mounjaro');
Route::get('/weightloss-treatments/wegovy', [PageController::class, 'Wegovy'])->name('Wegovy');
Route::get('/what-to-choose', [PageController::class, 'WhatToChoose'])->name('WhatToChoose');
Route::get('/review', [PageController::class, 'review'])->name('review');
// Product reviews routes
Route::get('/products/{product}/reviews', [ProductReviewController::class, 'index'])->name('product.reviews.index');
Route::post('/products/{product}/reviews', [ProductReviewController::class, 'store'])->name('product.reviews.store');
Route::put('/reviews/{review}', [ProductReviewController::class, 'update'])->name('product.reviews.update');
Route::delete('/reviews/{review}', [ProductReviewController::class, 'destroy'])->name('product.reviews.destroy');

// Additional routes for review statistics and count
Route::get('/products/{product}/review-stats', [ProductReviewController::class, 'stats'])->name('product.reviews.stats');
Route::get('/products/{product}/reviews/count', [ProductReviewController::class, 'count'])->name('product.reviews.count');
Route::get('/products/{id}/side-products', [SideProductController::class, 'getSideProducts']);
Route::get('/products-by-category', [ProductController::class, 'getProductsByCategory'])->name('products.byCategory');

// Resource routes
Route::resource('about-us', AboutController::class);
Route::resource('terms-Condition', TermsConditionController::class);
Route::resource('privacy-policy', PrivacyPolicyController::class);
Route::resource('delivery-return', DeliveryReturnController::class);
Route::resource('how-it-works', HowItWorksController::class);
Route::resource('contact-us', ContactUsController::class);
Route::resource('what-you-pay', WhatYouPayController::class);

// Other specific routes
Route::get('/products', [HomeController::class, 'eligibilityCheck'])->name('eligibility_check');
Route::get('/blog', [ContactUsController::class, 'index'])->name('blog.index');

// CONSULTATION ROUTES
Route::prefix('consultation')->name('website.consultation.')->group(function () {
    Route::get('/', [ConsultationController::class, 'index'])->name('form');
    Route::post('/consultation', [ConsultationController::class, 'store'])->name('store');
    Route::post('/thanks', [ConsultationController::class, 'test'])->name('test');
    Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
    Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failure');
    Route::get('/payment/refund', [PaymentController::class, 'refund'])->name('payment.refund');
    Route::get('/thanks', [ConsultationController::class, 'thanks'])->name('order.success');
});
Route::post('/validate-discount', [DiscountController::class, 'validateDiscount']);

// Authenticated routes
Route::middleware(['auth:web'])->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{chat}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/message/send', [ChatController::class, 'sendMessage'])->name('message.send');
});

// Specific product routes
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/product-details', [HomeController::class, 'productdetial'])->name('productdetial');
Route::get('/sitemap.xml', [SitemapController::class, 'generateSitemap'])->name('sitemap');
Route::prefix('blog')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('blog.show');
});
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
// Updated consultation routes with body photos step
Route::group(['prefix' => 'consultation'], function () {
    Route::get('/', [ConsultationController::class, 'index'])->name('consultation.index');
    Route::get('/details', [ConsultationController::class, 'details'])->name('consultation.details');
    Route::get('/verification', [ConsultationController::class, 'verification'])->name('consultation.verification');
    Route::get('/body-photos', [BodyPhotoController::class, 'bodyPhotos'])->name('consultation.body-photos'); // New route
    Route::get('/bmi', [ConsultationController::class, 'bmi'])->name('consultation.bmi');
    Route::get('/questions', [ConsultationController::class, 'questions'])->name('consultation.questions');
    Route::get('/questions/{question_number}', [ConsultationController::class, 'questionDetail'])->name('consultation.question');
     Route::get('/products', [ConsultationController::class, 'products'])->name('consultation.products');
    Route::get('/checkout', [OrderPaymentController::class, 'checkout'])->name('consultation.checkout');
    Route::get('/checkout-no-payment', [OrderPaymentController::class, 'checkoutNoPayment'])->name('consultation.checkout-no-payment');
    Route::get('/complete', [ConsultationController::class, 'complete'])->name('consultation.complete');
    Route::get('/thank-you', [ConsultationController::class, 'thankyou'])->name('consultation.thank-you');

    // Consultation Review Routes
    Route::get('/reviews', [ConsultationReviewController::class, 'index'])->name('consultation.reviews');
    Route::get('/reviews/{id}', [ConsultationReviewController::class, 'show'])->name('consultation.review.show');
    Route::get('/review/{orderId}', [ConsultationReviewController::class, 'create'])->name('consultation.review.create');
    Route::get('/review-form/{orderId}', [ConsultationReviewController::class, 'showForm'])->name('consultation.review-form');
    Route::get('/reviews/compare/{reviewId1}/{reviewId2}', [ConsultationReviewController::class, 'compare'])->name('consultation.review.compare');
    Route::get('/Checkout-flow', [ConsultationController::class, 'testindex'])->name('testindex');

});

// Updated API routes with body photos endpoints
Route::prefix('api/consultation')->middleware('auth:web')->group(function () {
    Route::post('/save-user', [ConsultationController::class, 'saveUser']);
    Route::post('/upload-verification', [UploadVerification::class, 'uploadVerificationDocuments']);
    Route::post('/upload-body-photos', [BodyPhotoController::class, 'uploadBodyPhotos']);
    Route::get('/body-photos', [BodyPhotoController::class, 'getUserBodyPhotos']);
    Route::post('/calculate-bmi', [ConsultationController::class, 'calculateBMI']);
    Route::get('/questions', [ConsultationController::class, 'getQuestions']);
    Route::post('/save-answers', [ConsultationController::class, 'saveAnswers']);
    Route::get('/formatted-questions', [ConsultationController::class, 'getFormattedQuestions']);
    Route::get('/products', [ConsultationController::class, 'getProducts']);
    Route::post('/save-products', [OrderPaymentController::class, 'saveSelectedProducts']);
    Route::post('/order-summary', [OrderPaymentController::class, 'getOrderSummary']);
    Route::post('/process-order', [OrderPaymentController::class, 'processOrder']);
    Route::get('/session-data', [ConsultationController::class, 'getSessionData']);
    Route::post('/save-session', [ConsultationController::class, 'saveSessionData']);
    Route::post('/clear-testing-session', [OrderPaymentController::class, 'clearTestingSession']); // Clear Google testing session

    // Consultation Review API routes
    Route::post('/reviews', [ConsultationReviewController::class, 'store'])->name('api.consultation.reviews.store');
    Route::get('/reviews/order/{orderId}', [ConsultationReviewController::class, 'getOrderReviews']);
});
    // catch all undefined or unhandled routes and log them for 404 error tracking:
    Route::fallback(function () {
    \Illuminate\Support\Facades\Log::info('FALLBACK ROUTE HIT', [
        'url' => request()->fullUrl(),
        'path' => request()->path(),
    ]);

    abort(404);
});
require __DIR__.'/auth.php';
require __DIR__.'/superadmin.php';
require __DIR__.'/doctor.php';
require __DIR__.'/dispensary.php';
require __DIR__.'/customer.php';
require __DIR__.'/seo.php';

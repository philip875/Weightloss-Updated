<?php

/*
 * ============================================================================
 * ADDITION TO routes/web.php  —  New Weight-Loss consultation flow + SEO
 * ============================================================================
 *
 *   HOW TO APPLY THIS PATCH
 *   -----------------------
 *   Append the entire contents of this file to the END of your existing
 *   routes/web.php, inside the regular routing scope. Keep your existing
 *   `use` statements and add these new ones at the top of the file.
 *
 *   The legacy /consultation/* routes are preserved in your original file
 *   by design — this file only ADDS new routes and adds 301 redirects on
 *   the landing path. Nothing here removes or overrides existing routes.
 *
 */

use App\Http\Controllers\WeightLoss\CompleteController as WLCompleteController;
use App\Http\Controllers\WeightLoss\OrderReviewController as WLOrderReviewController;
use App\Http\Controllers\WeightLoss\PaymentController as WLPaymentController;
use App\Http\Controllers\WeightLoss\QuestionnaireController as WLQuestionnaireController;
use App\Http\Controllers\WeightLoss\UpsellController as WLUpsellController;
use App\Http\Controllers\WeightLoss\VerifyController as WLVerifyController;
use App\Http\Controllers\WeightLoss\VideoVerificationController as WLVideoController;
use App\Http\Controllers\Website\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Weight Loss — new flow (Inertia + React)
|--------------------------------------------------------------------------
*/
Route::prefix('weight-loss')->name('weight-loss.')->group(function () {

    // Brochure (later migration) — stub for now so links resolve
    Route::get('/', fn () => redirect('/weight-loss/questionnaire'))->name('index');

    Route::get('/questionnaire', [WLQuestionnaireController::class, 'show'])->name('questionnaire.show');
    Route::post('/questionnaire', [WLQuestionnaireController::class, 'store'])->name('questionnaire.store');

    Route::get('/video-verification', [WLVideoController::class, 'show'])->name('video-verification.show');
    Route::post('/video-verification', [WLVideoController::class, 'store'])->name('video-verification.store');

    Route::get('/verify', [WLVerifyController::class, 'show'])->name('verify.show');
    Route::post('/verify', [WLVerifyController::class, 'store'])->name('verify.store');

    Route::get('/upsell', [WLUpsellController::class, 'show'])->name('upsell.show');
    Route::post('/upsell', [WLUpsellController::class, 'store'])->name('upsell.store');

    Route::get('/order-review', [WLOrderReviewController::class, 'show'])->name('order-review.show');
    Route::post('/order-review', [WLOrderReviewController::class, 'proceed'])->name('order-review.proceed');

    Route::get('/payment', [WLPaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment', [WLPaymentController::class, 'store'])->name('payment.store');

    Route::get('/complete/{order}', WLCompleteController::class)->name('complete');
});

/*
|--------------------------------------------------------------------------
| Legacy redirects (preserve SEO juice)
|--------------------------------------------------------------------------
|
| Anyone who has old /consultation/* URLs indexed in Google, bookmarked,
| or linked from email will be sent to the right new URL with 301. This
| is *additive* — your existing /consultation routes still work for
| admin / legacy use.
*/
Route::permanentRedirect('/consultation/index', '/weight-loss/questionnaire');
Route::permanentRedirect('/consultation/questions', '/weight-loss/questionnaire');
Route::permanentRedirect('/consultation/verification', '/weight-loss/verify');
Route::permanentRedirect('/consultation/body-photos', '/weight-loss/video-verification');
Route::permanentRedirect('/consultation/bmi', '/weight-loss/questionnaire');
Route::permanentRedirect('/consultation/products', '/weight-loss/upsell');
Route::permanentRedirect('/consultation/checkout', '/weight-loss/payment');

/*
|--------------------------------------------------------------------------
| SEO — sitemap
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

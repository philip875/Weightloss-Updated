<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use App\Services\WeightLossFlowService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderReviewController extends Controller
{
    public function __construct(
        protected WeightLossFlowService $flow,
        protected SeoService $seo,
    ) {}

    public function show(Request $request): Response
    {
        $state = $this->flow->state($request);
        if (empty($state['id_verified'])) {
            return Inertia::location(route('weight-loss.verify.show'));
        }

        $this->seo->set([
            'title' => 'Review Your Order',
            'robots' => 'noindex, nofollow',
        ]);

        return Inertia::render('WeightLoss/OrderReview', [
            'state' => $state,
            'cart' => $this->flow->cartSummary($request),
        ]);
    }

    /**
     * Proceed to payment — no payload, just advances state.
     */
    public function proceed(Request $request)
    {
        $this->flow->advance($request, WeightLossFlowService::STEP_REVIEW);
        return redirect()->route('weight-loss.payment.show');
    }
}

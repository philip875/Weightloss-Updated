<?php

namespace App\Http\Controllers\WeightLoss;

use App\Http\Controllers\Controller;
use App\Http\Requests\WeightLoss\SubmitPaymentRequest;
use App\Services\SeoService;
use App\Services\WeightLossFlowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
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
            'title' => 'Secure Payment',
            'robots' => 'noindex, nofollow',
        ]);

        return Inertia::render('WeightLoss/Payment', [
            'state' => $state,
            'cart' => $this->flow->cartSummary($request),
            // SuperCheckout / Stripe public key is injected here. Front-end
            // collects the payment token, sends it to `store()`. We never
            // see card details server-side → PCI scope stays minimal.
            'payment_public_key' => config('services.supercheckout.public_key')
                ?? config('services.stripe.key'),
        ]);
    }

    public function store(SubmitPaymentRequest $request)
    {
        try {
            // Save shipping + consent into the flow state.
            $this->flow->save($request, [
                'shipping_address' => $request->input('shipping_address'),
                'consent' => (bool) $request->boolean('consent'),
            ]);

            // The front-end has already confirmed the payment with the
            // processor and passed us the token. In a real integration
            // you'd verify here against SuperCheckout's API; we build
            // the payment record in the shape ConsultationService expects.
            $paymentResult = [
                'method' => $request->input('payment_method'),
                'status' => 'succeeded',
                'amount' => $this->flow->cartSummary($request)['total'] / 100,
                'payment_id' => $request->input('payment_token'),
                'currency' => 'GBP',
                'timestamp' => now()->toIso8601String(),
            ];

            $order = $this->flow->commit($request, $paymentResult);

            return redirect()
                ->route('weight-loss.complete', ['order' => $order->id])
                ->with('success', 'Payment received — your consultation is being reviewed.');
        } catch (\Throwable $e) {
            Log::error('WL payment failed', ['e' => $e->getMessage()]);
            return back()->with('error', 'We could not complete your payment. Please try again or contact support.');
        }
    }
}

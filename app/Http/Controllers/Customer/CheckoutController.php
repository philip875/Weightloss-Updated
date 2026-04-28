<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Http\Controllers\Customer\ReOrderController;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
     private $apiKey;
    private $baseUrl;
    private $paymentService;
    private $reOrderController;

    public function __construct(PaymentService $paymentService, ReOrderController $reOrderController)
    {
        $this->apiKey = env('SUPER_PAYMENTS_API_KEY');
        $this->baseUrl = env('superpayments.base_url');
        $this->paymentService = $paymentService;
        $this->reOrderController = $reOrderController;
    }
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order');
        }

        // All products are Rx — checkout is blocked until the doctor has
        // reviewed the consultation and moved the order to 'approved'.
        // An 'amended' order is also ready for payment of the new total.
        if (!in_array($order->status, ['approved', 'amended'], true)) {
            return redirect()->route('orders.view', $order->id)
                ->with('error', 'This order is not ready for payment yet. You will be notified once your prescriber has reviewed your consultation.');
        }

        $order->load(['items.product.files', 'doctor', 'user']);

        $checkoutSession = $this->paymentService->createCheckoutSession();
// dd($checkoutSession);
        if ($checkoutSession['error']) {
            return redirect()->back()->with('error', 'Payment system failed to load. Please refresh the page.');
        }

        // Store session ID for payment processing
        session(['checkout_session_id' => $checkoutSession['id']]);

        return view('customer.checkout.show', [
            'order' => $order,
            'initialAmount' => $order->total,
            'checkoutSessionToken' => $checkoutSession['token'],
            'checkoutSessionId' => $checkoutSession['id']
        ]);
    }



public function processSuperPayment(Request $request, Order $order)
{
    if ($order->user_id !== Auth::id()) {
        abort(403, 'Unauthorized access to order');
    }

    if (!in_array($order->status, ['approved', 'amended'], true)) {
        return redirect()->route('orders.view', $order->id)
            ->with('error', 'This order is not ready for payment.');
    }

    $user = Auth::user();
    // Payment amount is always read from the server-side order total —
    // never from request input — so a tampered client can't underpay.
    $paymentAmount = (float) $order->total;

    // Use actual production payment service
    $paymentResponse = $this->paymentService->processPaymentWithCheckoutSession(
        $order->id,
        $user->id,
        $paymentAmount,
        $user->email,
        $user->phone ?? null
    );

    // Check if payment was successful
    if (!$paymentResponse['success']) {
        return redirect()->back()
            ->with('error', 'Payment failed: ' . ($paymentResponse['message'] ?? 'Unknown error'))
            ->withInput();
    }

    // Create payment record only if payment was successful
    $payment = DB::transaction(function () use ($order, $user, $paymentAmount, $paymentResponse) {
        return Payment::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'payment_id' => $paymentResponse['payment_intent_id'],
            'amount' => $paymentAmount,
            'status' => $paymentResponse['status'],
            'payment_method' => 'supercheckout',
            'payment_details' => json_encode([
                'billing_name' => $user->name,
                'payment_date' => now()->toDateTimeString(),
                'method_details' => 'SuperCheckout Payment',
                'processor' => 'SuperCheckout',
                'currency' => 'GBP',
                'timestamp' => now()->toIso8601String(),
                'super_payment_response' => $paymentResponse['super_payment_response'] ?? null,
                'api_data_sent' => $paymentResponse['api_data_sent'] ?? null,
                'checkout_session_id' => $paymentResponse['checkout_session_id'] ?? null,
            ]),
        ]);
    });

    // Check if this is a consultation reorder
    $isConsultationReorder = session()->has('consultation_reorder_data');

    if ($isConsultationReorder) {
        // For consultation reorders, update to approved after payment
        $order->update([
            'status' => 'pending',
            'is_reorder' => 1,
        ]);

        // Save consultation data and media files after successful payment
        $this->saveConsultationDataAfterPayment($order);
    } else {
        // For regular reorders, keep status as pending (default)
        $order->update([
            'is_reorder' => 1,
        ]);
    }

    return view('customer.checkout.success', [
        'order' => $order,
        'payment' => $payment,
    ]);
}
 public function success(Order $order)
{
    if ($order->user_id !== Auth::id()) {
        abort(403, 'Unauthorized access to order');
    }

    // Load order relationships and payment information
    $order->load(['items.product.files', 'doctor', 'user', 'payment']);

    // Get the most recent payment for this order
    $payment = $order->payment;

    return view('customer.checkout.success', compact('order', 'payment'));
}

/**
 * Save consultation data and media files after successful payment
 */
private function saveConsultationDataAfterPayment(Order $order)
{
    try {
        $consultationData = session('consultation_reorder_data');

        if (!$consultationData) {
            Log::info('No consultation data found in session for order: ' . $order->id);
            return;
        }

        // Save consultation answers to database
        if (!empty($consultationData['answers'])) {
            $this->reOrderController->saveAnswersToDatabase(
                $consultationData['answers'],
                $consultationData['original_order_id']
            );
        }

        // Handle media files upload
        if (!empty($consultationData['body_photos']) || !empty($consultationData['verification_documents'])) {
            $this->reOrderController->handleMediaFilesUpload([
                'body_photos' => $consultationData['body_photos'] ?? [],
                'verification_documents' => $consultationData['verification_documents'] ?? []
            ], $consultationData['original_order_id']);
        }

        // Clear session data after successful save
        session()->forget('consultation_reorder_data');

        Log::info('Consultation data saved successfully for order: ' . $order->id);

    } catch (\Exception $e) {
        Log::error('Failed to save consultation data after payment: ' . $e->getMessage(), [
            'order_id' => $order->id,
            'consultation_data' => $consultationData ?? null
        ]);
    }
}
}

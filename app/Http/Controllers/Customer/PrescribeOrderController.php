<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class PrescribeOrderController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Display prescribe orders
     */
    public function index()
    {
        $prescribeOrders = Order::with(['items.product', 'doctor.profilePhoto', 'allPayments'])
    ->where('user_id', Auth::id())
    ->where('is_prescribed', true)
    ->where('amount_difference', '>=', 0)
    ->orderBy('created_at', 'desc')
    ->paginate(15);
         return view('customer.prescribe.orders.index', compact('prescribeOrders'));
    }

    /**
     * Display prescribe refunds
     */
   public function refunds()
{
    $prescribeRefunds = RefundRequest::with(['order.doctor.profilePhoto', 'order.allPayments'])
        ->whereHas('order', function($query) {
            $query->where('user_id', Auth::id())
                  ->where('is_prescribed', true)
                  ->where('amount_difference', '<', 0);
        })
        ->orderBy('created_at', 'desc')
        ->get();
    return view('customer.prescribe.refunds.index', compact('prescribeRefunds'));
}


    /**
     * Show prescribe order details
     */
    public function show(Order $order)
    {
        // Ensure user owns this order and it's prescribed
        if ($order->user_id !== Auth::id() || !$order->is_prescribed) {
            abort(404);
        }

        $order->load([
            'items.product',
            'doctor.profilePhoto',
            'allPayments',
            'shippingDetails',
            'refundRequests' => function($query) {
                $query->orderBy('created_at', 'desc');
            }
        ]);

        // Get payment summary
        $paymentSummary = [
            'total_paid' => $order->allPayments()->where('status', 'paid')->where('amount', '>', 0)->sum('amount'),
            'total_refunded' => abs($order->allPayments()->where('payment_type', 'amendment_refund')->sum('amount')),
            'pending_amount' => $order->allPayments()->where('status', 'pending')->where('amount', '>', 0)->sum('amount'),
            'original_payment' => $order->allPayments()->whereIn('payment_type', ['original', null])->first(),
            'refund_payments' => $order->allPayments()->where('payment_type', 'amendment_refund')->get(),
            'additional_payments' => $order->allPayments()->where('payment_type', 'amendment_additional')->get()
        ];

        return view('customer.prescribe.orders.show', compact('order', 'paymentSummary'));
    }

    /**
     * Show prescribe refund details
     */
    public function showRefund(RefundRequest $refundRequest)
    {
        // Ensure user owns this refund request and it's for a prescribed order
        if ($refundRequest->customer_id !== Auth::id() || !$refundRequest->order->is_prescribed) {
            abort(404);
        }

        $refundRequest->load(['order.doctor.profilePhoto', 'order.items.product', 'order.allPayments']);

        return view('customer.prescribe.refunds.show', compact('refundRequest'));
    }

    /**
     * Create checkout session for prescribe order payment
     */
    public function createPaymentCheckout(Order $order)
    {
        // dd($order);
        try {
            // Ensure user owns this order and it's prescribed
            if ($order->user_id !== Auth::id() || !$order->is_prescribed) {
                abort(404);
            }

            // Calculate pending amount
            $totalPaid = $order->allPayments()->where('status', 'paid')->where('amount', '>', 0)->sum('amount');
            $totalRefunded = abs($order->allPayments()->where('payment_type', 'amendment_refund')->sum('amount'));
           $pendingAmount = max(0, $order->amount_difference);
            if ($pendingAmount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No pending payment found for this order.'
                ], 400);
            }

            // Create checkout session
            $sessionResult = $this->paymentService->createCheckoutSession(
                $this->paymentService->convertToPence($pendingAmount),
                [
                    'order_id' => $order->id,
                    'order_type' => 'prescribe_order',
                    'customer_id' => Auth::id(),
                    'pending_amount' => $pendingAmount
                ]
            );

            if (!$sessionResult['token'] || !$sessionResult['id']) {
                Log::error('Failed to create checkout session for prescribe order', [
                    'order_id' => $order->id,
                    'error' => $sessionResult['error']
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create payment session. Please try again.'
                ], 500);
            }

            // Store session data
            Session::put('checkout_session_id', $sessionResult['id']);
            Session::put('prescribe_order_id', $order->id);
            Session::put('pending_payment_amount', $pendingAmount);

            return response()->json([
                'success' => true,
                'checkoutSessionToken' => $sessionResult['token'],
                'checkoutSessionId' => $sessionResult['id'],
                'amount' => $pendingAmount,
                'amountInPence' => $this->paymentService->convertToPence($pendingAmount)
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating prescribe order payment checkout: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating payment session.'
            ], 500);
        }
    }
public function processPayment(Order $order, Request $request)
{
    try {
        // Ensure user owns this order and it's prescribed
        if ($order->user_id !== Auth::id() || !$order->is_prescribed) {
            abort(404);
        }

        $pendingAmount = Session::get('pending_payment_amount');
        if (!$pendingAmount) {
            return redirect()
                ->route('customer.prescribe.orders')
                ->with('error', 'Payment session expired. Please try again.');
        }

        $user = Auth::user();
        $paymentResult = $this->paymentService->processPaymentWithCheckoutSession(
            $order->id,
            $user->id,
            $pendingAmount,
            $user->email,
            $user->phone ?? null
        );

        if ($paymentResult['success']) {
            // Find the pending payment record
            $pendingPayment = Payment::where('order_id', $order->id)
    ->where('status', 'pending')
    ->where('amount', '>', 0)
    ->latest()
    ->first();
// Update order status
$order->update(['status' => 'amended']);
// Find the pending payment for this order
$pendingPayment = $order->allPayments()
    ->where('status', 'pending')
    ->where('amount', '>', 0)
    ->latest()
    ->first();

// Update that payment’s status
if ($pendingPayment) {
    $pendingPayment->update([
        'status' => 'paid',
        'payment_flow_status' => 'amend_paid', // optional, if you track flow
    ]);
}

            // Clear session data
            Session::forget(['checkout_session_id', 'prescribe_order_id', 'pending_payment_amount']);

            return redirect()
                ->route('customer.prescribe.orders')
                ->with('success', 'Payment processed successfully!');
        }

        return redirect()
            ->route('customer.prescribe.orders')
            ->with('error', $paymentResult['message'] ?? 'Payment failed. Please try again.');

    } catch (\Exception $e) {
        Log::error('Error processing prescribe order payment: ' . $e->getMessage(), [
            'order_id' => $order->id,
            'user_id' => Auth::id()
        ]);

        return redirect()
            ->route('customer.prescribe.orders')
            ->with('error', 'An error occurred while processing payment. Please try again.');
    }
}


    /**
     * Show prescribe order payment checkout page
     */
    public function paymentCheckout(Order $order)
    {
        try {
            // Ensure user owns this order and it's prescribed
            if ($order->user_id !== Auth::id() || !$order->is_prescribed) {
                abort(404);
            }

            // Load required relationships
            $order->load([
                'items.product.files',
                'doctor.profilePhoto',
                'allPayments'
            ]);

            // Calculate payment summary
            $paymentSummary = [
                'total_paid' => $order->allPayments()->where('status', 'paid')->where('amount', '>', 0)->sum('amount'),
                'total_refunded' => abs($order->allPayments()->where('payment_type', 'amendment_refund')->sum('amount')),
                'pending_amount' => $order->allPayments()->where('status', 'pending')->where('amount', '>', 0)->sum('amount'),
            ];
// dd($paymentSummary);
            // Calculate actual pending amount
            $pendingAmount = max(0, $order->amount_difference);
            // $pendingAmount = max(0, $order->total - ($paymentSummary['total_paid'] - $paymentSummary['total_refunded']));
// dd($pendingAmount);
            if ($pendingAmount <= 0) {
                return redirect()->route('customer.prescribe.orders.show', $order->id)
                    ->with('error', 'No pending payment found for this prescribe order.');
            }

            // Create checkout session
            $sessionResult = $this->paymentService->createCheckoutSession(
                $pendingAmount,
                $order->id,
                Auth::id()
            );

            if (!$sessionResult['token'] || !$sessionResult['id']) {
                Log::error('Failed to create checkout session for prescribe order payment page', [
                    'order_id' => $order->id,
                    'error' => $sessionResult['error']
                ]);

                return redirect()->route('customer.prescribe.orders.show', $order->id)
                    ->with('error', 'Unable to set up payment. Please try again later.');
            }

            // Store session data
            Session::put('checkout_session_id', $sessionResult['id']);
            Session::put('prescribe_order_id', $order->id);
            Session::put('pending_payment_amount', $pendingAmount);

            return view('customer.prescribe.checkout.index', compact(
                'order',
                'paymentSummary',
                'pendingAmount'
            ))->with([
                'checkoutSessionToken' => $sessionResult['token'],
                'checkoutSessionId' => $sessionResult['id']
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating prescribe order payment checkout page: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('customer.prescribe.orders.show', $order->id)
                ->with('error', 'An error occurred while setting up payment.');
        }
    }

    /**
     * Get prescribe order statistics for dashboard
     */
    public function getStats()
    {
        $userId = Auth::id();

        return [
            'total_prescribe_orders' => Order::where('user_id', $userId)
                ->where('is_prescribed', true)
                ->count(),
            'pending_prescribe_orders' => Order::where('user_id', $userId)
                ->where('is_prescribed', true)
                ->whereIn('status', ['pending', 'approved'])
                ->count(),
            'prescribe_refunds' => RefundRequest::whereHas('order', function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->where('is_prescribed', true);
            })->count(),
            'pending_prescribe_refunds' => RefundRequest::whereHas('order', function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->where('is_prescribed', true);
            })->where('status', 'pending')->count()
        ];
    }
}
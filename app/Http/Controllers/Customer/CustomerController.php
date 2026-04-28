<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\RefundRequest; // Added missing import
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show(string $id)
    {
        $order = Order::with('discounts')->where('user_id', Auth::id())->findOrFail($id);
          return view('customer.orders.show', compact('order'));

    }



    /**
     * Cancel the specified order.
     */
    public function cancelOrder(Request $request, string $id)
    {
        try {
            $order = Order::with('payment')->where('user_id', Auth::id())
                          ->whereIn('status', ['pending', 'confirmed']) // Allow cancelling confirmed orders too
                          ->findOrFail($id);

            $orderTotal = $order->total;
            $orderNumber = $order->order_number ?? $order->id;

            DB::beginTransaction();

            try {
                // Update order status
                $order->status = 'cancelled';
                $order->save();

                // Check for existing refund request
                $existingRefund = RefundRequest::where('order_id', $order->id)
                    ->whereIn('status', ['pending', 'approved', 'processed'])
                    ->first();

                if (!$existingRefund) {
                    // Get payment transaction ID safely
                    $transactionId = null;
                    if ($order->payment) {
                        $transactionId = $order->payment->payment_id ?? $order->payment->transaction_id ?? null;
                    }

                    // Get currency from payment details or default to GBP
                    $currency = 'GBP';
                    if ($order->payment && $order->payment->payment_details) {
                        $paymentDetails = is_string($order->payment->payment_details)
                            ? json_decode($order->payment->payment_details, true)
                            : $order->payment->payment_details;
                        $currency = $paymentDetails['currency'] ?? 'GBP';
                    }

                    // Create refund request
                    $refundRequest = RefundRequest::create([
                        'order_id'        => $order->id,
                        'customer_id'     => $order->user_id,
                        'refund_amount'   => $order->total,
                        'currency'        => $currency,
                        'transaction_id'  => $transactionId,
                        'reason'          => 'Order cancelled by customer - automatic refund request generated',
                        'status'          => 'pending',
                    ]);

                    Log::info('Order cancelled and refund request created', [
                        'order_id' => $order->id,
                        'refund_request_id' => $refundRequest->id,
                        'user_id' => Auth::id(),
                        'refund_amount' => $order->total
                    ]);

                    $successMessage = 'Order #' . $orderNumber . ' has been cancelled successfully. A refund request for £' . number_format($orderTotal, 2) . ' has been automatically created and will be processed by our team.';
                } else {
                    $successMessage = 'Order #' . $orderNumber . ' has been cancelled successfully. A refund request already exists for this order.';
                }

                DB::commit();

                return redirect()->route('customer.orders.index')
                                 ->with('success', $successMessage);

            } catch (\Exception $e) {
                DB::rollback();

                Log::error('Error during order cancellation transaction', [
                    'order_id' => $id,
                    'user_id' => Auth::id(),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                throw $e;
            }

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Attempt to cancel non-existent or unauthorized order', [
                'order_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('customer.orders.index')
                             ->with('error', 'Order not found or cannot be cancelled. Only pending or confirmed orders can be cancelled.');

        } catch (\Exception $e) {
            Log::error('Failed to cancel order', [
                'order_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('customer.orders.index')
                             ->with('error', 'Failed to cancel order. Please try again or contact support.');
        }
    }

    public function downloadInvoice(string $id)
    {
        try {
            $order = Order::with('items.product', 'customer')
                          ->where('user_id', Auth::id())
                          ->findOrFail($id);

            $data = [
                'order' => $order,
                'date' => now()->format('M d, Y'),
                'invoice_no' => 'INV-' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
            ];

            $pdf = PDF::loadView('customer.orders.invoice', $data);
            return $pdf->download('invoice-' . $order->id . '.pdf');

        } catch (\Exception $e) {
            Log::error('Failed to generate invoice', [
                'order_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Failed to generate invoice. Please try again.');
        }
    }
}

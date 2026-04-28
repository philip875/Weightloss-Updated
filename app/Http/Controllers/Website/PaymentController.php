<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use App\Repositories\OrderRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
class PaymentController extends Controller
{
    protected $orderRepository;
    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }
    /**
     * Handle successful payment completion.
     */
    public function success(Request $request)
    {
        try {
            // Get the order ID from the request
            $orderId = $request->input('order_id');

            // Retrieve the order
            $order = $this->orderRepository->findOrFail($orderId);

            // Generate data layer for analytics
            $dataLayer = $this->generateDataLayer($order);

            // Return the success view with order and data layer
            return view('frontend.orders.order-success', [
            ]);
        } catch (\Exception $e) {
            Log::error('Error in payment success: ' . $e->getMessage());
            return redirect()->route('home')->with('error', 'There was an issue processing your order.');
        }
    }
    /**
     * Handle payment cancellation.
     */
    public function cancel(Request $request)
    {
        // You may want to log the cancellation or update order status if needed
        $orderId = $request->input('order_id');

        if ($orderId) {
            try {
                $order = $this->orderRepository->find($orderId);
                if ($order) {
                    // Update order status to cancelled if needed
                    // $this->orderRepository->updateStatus($order, 'cancelled');
                    Log::info('Order cancelled: ' . $orderId);
                }
            } catch (\Exception $e) {
                Log::error('Error in payment cancellation: ' . $e->getMessage());
            }
        }

        return view('frontend.orders.order-cancel');
    }
    /**
     * Handle payment failure.
     */
    public function failed(Request $request)
    {
        // You may want to log the failure or update order status if needed
        $orderId = $request->input('order_id');

        if ($orderId) {
            try {
                $order = $this->orderRepository->find($orderId);
                if ($order) {
                    // Update order status to failed if needed
                    // $this->orderRepository->updateStatus($order, 'failed');
                    Log::info('Payment failed for order: ' . $orderId);
                }
            } catch (\Exception $e) {
                Log::error('Error in payment failure: ' . $e->getMessage());
            }
        }

        return view('frontend.orders.order-failed');
    }
    /**
     * Generate data layer array for analytics.
     */
    private function generateDataLayer(Order $order)
    {
        $shipping = $order->shippingDetails;
        $user = $order->customer;
        return [
            'event' => 'purchase',
            'Transaction_ID' => $order->id,
            'Order_Value' => $order->total,
            'Name' => trim(($shipping->recipient_name) ?: $user->name),
            'email' => $user->email,
            'phone' => $shipping->phone_number ?? $user->phone,
            'address' => trim($shipping->address_line1 . ' ' . $shipping->address_line2),
            'city' => $shipping->city,
            'country' => $shipping->country,
            'postal_code' => $shipping->postal_code,
            'Region' => $shipping->state,
            'Currency' => 'GBP',
        ];
    }
   public function refund()
{
    return response()->json([
        'success' => true,
        'refund_id' => 'refund_mock_123456789',
        'message' => 'Refund processed successfully.',
        'status' => 'processed',
        'amount' => 506,
        'currency' => 'GBP',
        'processed_at' => now()->toDateTimeString(),
    ]);
}

}

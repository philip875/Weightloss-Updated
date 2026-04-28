<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Payment;
use App\Models\Discount;
use App\Models\ShippingDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Repositories\EmailRepository;

class OrderService
{
    protected $paymentService;
    protected $emailRepository;

    public function __construct(
        PaymentService $paymentService,
        EmailRepository $emailRepository
    ) {
        $this->paymentService = $paymentService;
        $this->emailRepository = $emailRepository;
    }

    /**
     * Calculate shipping cost based on method
     */
    public function calculateShippingCost($shippingMethod)
    {
        switch ($shippingMethod) {
            case 'royal_mail_24':
                return 4.95;
            case 'standard':
            default:
                return 3.95;
        }
    }

    /**
     * Calculate order totals
     */
    public function calculateOrderTotals($products, $shippingMethod = 'standard')
    {
        $subtotal = 0;
        $productDetails = [];

        // Get product details and calculate subtotal
        foreach ($products as $productData) {
            $product = Product::find($productData['id']);
            if (!$product) {
                throw new \Exception("Product with ID {$productData['id']} not found");
            }

            $quantity = $productData['quantity'] ?? 1;
            $price = $productData['price'] ?? $product->price;
            $itemSubtotal = $price * $quantity;

            $productDetails[] = [
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $itemSubtotal
            ];

            $subtotal += $itemSubtotal;
        }

        $shippingCost = $this->calculateShippingCost($shippingMethod);
        $tax = 0.00; // No tax for now
        $total = $subtotal + $shippingCost + $tax;

        return [
            'products' => $productDetails,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'tax' => $tax,
            'total' => $total
        ];
    }

    /**
     * Create order with items, payment, and shipping details - ONLY ON PAYMENT SUCCESS
     */
    public function createOrder($userId, $products, $shippingMethod, $packageData = [])
    {
        try {
            $user = User::find($userId);
            $paymentResult = $this->processPayment($userId, $packageData);
            // Check if payment was successful
            if (!$paymentResult['success'] || $paymentResult['status'] !== 'paid') {
                Log::error('Payment failed - not creating order', [
                    'user_id' => $userId,
                    'payment_result' => $paymentResult
                ]);
                throw new \Exception('Payment processing failed: ' . ($paymentResult['message'] ?? 'Unknown payment error'));
            }

            Log::info('Payment successful - proceeding with order creation', [
                'user_id' => $userId,
                'payment_status' => $paymentResult['status']
            ]);

            // Payment successful, now create the order
            DB::beginTransaction();

            // Use the already calculated totals from packageData
            $subtotal = $packageData['subtotal'] ?? 0;
            $shippingCost = $packageData['shipping_cost'] ?? $this->calculateShippingCost($shippingMethod);
            $discountAmount = $packageData['discount_data']['discount_amount'] ?? 0.00;
            $orderTotal = $packageData['order_total'] ?? ($subtotal + $shippingCost - $discountAmount);

            Log::info('Creating order with provided totals', [
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'order_total' => $orderTotal
            ]);

            $order = Order::create([
                'user_id' => $userId,
                'doctor_id' => null,
                'dispensary_id' => 2,
                'subtotal' => $subtotal,
                'tax' => 0.00,
                'shipping' => $shippingCost,
                'discount' => $discountAmount,
                'total' => $orderTotal,
                'status' => 'pending',
                'notes' => null,
            ]);
if (!empty($packageData['discount_data']['code'])) {
    $discount = Discount::where('code', $packageData['discount_data']['code'])->first();
    if ($discount) {
        $discount->increment('times_used');

        // Get Discount ID
        $discountId = $discount->id;
         $order->discount_id = $discountId;
        $order->save();
    }
}
            // Create order items from provided products data
            foreach ($products as $productData) {
                $product = Product::find($productData['id']);
                if (!$product) {
                    throw new \Exception("Product with ID {$productData['id']} not found");
                }

                $quantity = $productData['quantity'] ?? 1;
                $price = $productData['price'] ?? $product->price;
                $itemSubtotal = $price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->title,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal
                ]);
            }

            // Create shipping details
            $this->createShippingDetails($order, $user, $shippingMethod, $packageData);
            $payment = $this->createPaymentRecord($order, $paymentResult, $packageData);

            // Auto-assign to the least-loaded online prescriber. Order
            // stays unassigned in the shared queue if nobody is online.
            app(OrderAssignmentService::class)->assignNewOrder($order);

            DB::commit();
            $this->emailRepository->sendOrderCreatedNotification($order);
            if($order){
            app(NotificationService::class)->sendOrderCreatedNotifications($order);
            }
            return $order;


        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Order creation failed', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Process payment via SuperPayments API - Updated to use userId instead of order
     */
    private function processPayment($userId, $packageData)
    {
        try {
            $user = User::find($userId);
            $orderTotal = $packageData['order_total'] ?? 0;

            // Use the PaymentService to process payment with checkout session
            $paymentResult = $this->paymentService->processPaymentWithCheckoutSession(
                'TEMP_' . $userId . '_' . time(),
                $user->id,
                $orderTotal,
                $user->email,
                $user->phone
            );

            Log::info('Payment processing result', [
                'user_id' => $userId,
                'success' => $paymentResult['success'],
                'status' => $paymentResult['status'] ?? 'unknown'
            ]);

            return $paymentResult;

        } catch (\Exception $e) {
            Log::error('Payment processing error', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'status' => 'failed',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Create shipping details from user data
     */
    private function createShippingDetails($order, $user, $shippingMethod, $packageData)
    {
        try {
            $shippingAddress = $packageData['shipping_address'] ?? [];
            $shippingData = [
                'order_id'         => $order->id,
                'recipient_name'   => trim($user->name ?? ''),
                'address_line1'    => $shippingAddress['address1'] ?? '',
                'address_line2'    => $shippingAddress['address2'] ?? null,
                'city'             => $shippingAddress['city'] ?? '',
                'state'            => $shippingAddress['country'] ?? '',
                'postal_code'      => $shippingAddress['postal_code'] ?? '',
                'country'          => $shippingAddress['country'] ?? '',
                'phone_number'     => $shippingAddress['phone'] ?? '',
                'shipping_carrier' => $packageData['shipping_method'] ?? null,
            ];

            $shippingDetail = ShippingDetail::create($shippingData);
            return $shippingDetail;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Create payment record - payment already processed
     */
    private function createPaymentRecord($order, $paymentResult, $packageData)
    {
        try {
            $paymentDetails = [
                'frontend_payment_data' => $packageData['payment_data'] ?? null,
                'super_payments_response' => $paymentResult['super_payment_response'] ?? null,
                'api_request_data' => $paymentResult['api_data_sent'] ?? null,
                'payment_intent_id' => $paymentResult['payment_intent_id'] ?? null,
                'redirect_url' => $paymentResult['redirect_url'] ?? null,
                'checkout_session_id' => $paymentResult['checkout_session_id'] ?? null,
                'processed_at' => now()->toDateTimeString()
            ];

            // Payment should be 'paid' since we only create orders on successful payment
            $payment = Payment::create([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'payment_id' => $paymentResult['payment_intent_id'] ?? 'SP_' . $order->id . '_' . time(),
                'amount' => $order->total,
                'status' => 'paid', // Always paid since we only create orders on success
                'payment_method' => 'super_payments',
                'payment_details' => json_encode($paymentDetails)
            ]);

            return $payment;

        } catch (\Exception $e) {
            Log::error('Failed to create payment record', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'payment_result' => $paymentResult
            ]);
            throw $e;
        }
    }

    /**
     * Verify payment status before creating order (new method)
     */
    public function verifyPaymentAndCreateOrder($userId, $products, $shippingMethod, $packageData = [])
    {
        try {
            // Check if payment data indicates success
            $paymentData = $packageData['payment_data'] ?? [];
            $frontendPaymentStatus = $paymentData['status'] ?? '';

            if ($frontendPaymentStatus !== 'SUCCESS') {
                throw new \Exception('Frontend payment verification failed. Status: ' . $frontendPaymentStatus);
            }
            // If all verifications pass, create the order
            return $this->createOrder($userId, $products, $shippingMethod, $packageData);

        } catch (\Exception $e) {
            Log::error('Payment verification failed', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get order summary for display
     */
    public function getOrderSummary($products, $shippingMethod = 'standard', $includeConsultation = false)
    {
        $totals = $this->calculateOrderTotals($products, $shippingMethod);

        $items = [];
        foreach ($totals['products'] as $productDetail) {
            $items[] = [
                'id' => $productDetail['product']->id,
                'name' => $productDetail['product']->title,
                'description' => $productDetail['product']->short_desc,
                'quantity' => $productDetail['quantity'],
                'price' => $productDetail['price'],
                'subtotal' => $productDetail['subtotal']
            ];
        }

        $consultationFee = $includeConsultation ? 29.00 : 0.00;
        $finalTotal = $totals['total'] + $consultationFee;

        return [
            'items' => $items,
            'subtotal' => $totals['subtotal'],
            'shipping_cost' => $totals['shipping_cost'],
            'consultation_fee' => $consultationFee,
            'tax' => $totals['tax'],
            'total' => $finalTotal,
            'shipping_method' => $shippingMethod
        ];
    }

    /**
     * Update order status
     */
    public function updateOrderStatus($orderId, $status, $comment = null)
    {
        try {
            $order = Order::findOrFail($orderId);
            $order->status = $status;
            $order->save();

            // Log status change
            Log::info('Order status updated', [
                'order_id' => $orderId,
                'old_status' => $order->getOriginal('status'),
                'new_status' => $status,
                'comment' => $comment
            ]);

            return $order;

        } catch (\Exception $e) {
            Log::error('Failed to update order status', [
                'order_id' => $orderId,
                'status' => $status,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get order with items
     */
    public function getOrderWithItems($orderId)
    {
        return Order::with(['items.product', 'user', 'shippingDetails', 'payments'])->findOrFail($orderId);
    }

    /**
     * Cancel order
     */
    public function cancelOrder($orderId, $reason = null)
    {
        try {
            DB::beginTransaction();

            $order = Order::findOrFail($orderId);

            if (!in_array($order->status, ['pending', 'confirmed'])) {
                throw new \Exception('Order cannot be cancelled in current status: ' . $order->status);
            }

            $order->status = 'cancelled';
            $order->save();

            DB::commit();

            Log::info('Order cancelled', [
                'order_id' => $orderId,
                'reason' => $reason
            ]);

            return $order;

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to cancel order', [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}

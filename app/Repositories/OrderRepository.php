<?php
namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use App\Models\Dispensary;
use App\Models\Doctor;
use App\Models\ShippingDetail;
use App\Models\Payment;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Interfaces\EmailRepositoryInterface;
use App\Services\SuperPaymentsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use App\Services\NotificationService;


class OrderRepository implements OrderRepositoryInterface
{
    protected $order;
    protected $orderItem;
    protected $shippingDetail;
    protected $payment;
    protected $emailRepository;
    protected $superPaymentService;
    protected $notificationService;

    public function __construct(
        Order $order,
        OrderItem $orderItem,
        ShippingDetail $shippingDetail,
        Payment $payment,
        EmailRepositoryInterface $emailRepository,
        SuperPaymentsService $superPaymentService,
        NotificationService $notificationService
    ) {
        $this->order = $order;
        $this->orderItem = $orderItem;
        $this->shippingDetail = $shippingDetail;
        $this->payment = $payment;
        $this->emailRepository = $emailRepository;
        $this->notificationService = $notificationService;

    }

    public function getAllOrders(array $filters = [])
    {

         $query = $this->order->newQuery()->with(['items', 'customer', 'doctor', 'dispensary', 'shippingDetails', 'payment']);

        // Apply filters
        if (isset($filters['status'])) {
            $query->withStatus($filters['status']);
        }

        if (isset($filters['customer_id'])) {
            $query->forCustomer($filters['customer_id']);
        }

        if (isset($filters['doctor_id'])) {
            $query->forDoctor($filters['doctor_id']);
        }

        if (isset($filters['dispensary_id'])) {
            $query->forDispensary($filters['dispensary_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        // Order by
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);

        // Pagination
        $perPage = $filters['per_page'] ?? 100;

        return $query->paginate($perPage);
    }
    public function getdcAllOrders(array $filters = [])
    {
        $query = $this->order->newQuery()->with([
            'items', 'customer', 'doctor', 'dispensary', 'shippingDetails', 'payment'
        ]);

        // Force only specific statuses
        $allowedStatuses = ['approved', 'pending', 'rejected'];
        $query->whereIn('status', $allowedStatuses);
        // Apply other filters
        if (isset($filters['customer_id'])) {
            $query->forCustomer($filters['customer_id']);
        }

        if (isset($filters['doctor_id'])) {
            $query->forDoctor($filters['doctor_id']);
        }

        if (isset($filters['dispensary_id'])) {
            $query->forDispensary($filters['dispensary_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        // Order by
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);
         // Pagination
        $perPage = $filters['per_page'] ?? 100;

        return $query->paginate($perPage);
    }
      public function getdespensaryAllOrders(array $filters = [])
    {
        $query = $this->order->newQuery()->with([
            'items', 'customer', 'doctor', 'dispensary', 'shippingDetails', 'payment'
        ]);

        // Force only specific statuses
        $allowedStatuses = ['approved', 'shipped'];
        $query->whereIn('status', $allowedStatuses);
        // Apply other filters
        if (isset($filters['customer_id'])) {
            $query->forCustomer($filters['customer_id']);
        }

        if (isset($filters['doctor_id'])) {
            $query->forDoctor($filters['doctor_id']);
        }

        if (isset($filters['dispensary_id'])) {
            $query->forDispensary($filters['dispensary_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        // Order by
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);
         // Pagination
        $perPage = $filters['per_page'] ?? 100;

        return $query->paginate($perPage);
    }
   public function getDispenaryDashboard(array $filters = [])
{
    $query = $this->order->newQuery()->with([
        'items', 'customer', 'doctor', 'dispensary', 'shippingDetails', 'payment'
    ]);

    // Only allow approved & shipped
    $query->whereIn('status', ['Approved', 'Shipped']);

    // Apply other filters
    if (!empty($filters['customer_id'])) {
        $query->forCustomer($filters['customer_id']);
    }

    if (!empty($filters['doctor_id'])) {
        $query->forDoctor($filters['doctor_id']);
    }

    if (!empty($filters['dispensary_id'])) {
        $query->forDispensary($filters['dispensary_id']);
    }

    if (!empty($filters['date_from'])) {
        $query->whereDate('created_at', '>=', $filters['date_from']);
    }

    if (!empty($filters['date_to'])) {
        $query->whereDate('created_at', '<=', $filters['date_to']);
    }

    // Sort
    $sortBy = $filters['sort_by'] ?? 'created_at';
    $sortDirection = $filters['sort_direction'] ?? 'desc';
    $query->orderBy($sortBy, $sortDirection);

    return $query->get();
}

    /**
     * Get an order by ID.
     */
    public function getOrderById($id)
    {
        return $this->order->with([
            'items.product.files' => function($query) {
                $query->where('is_main', true);
            },
            'customer.gpDetail.gpLocation',
            'doctor',
            'dispensary',
            'shippingDetails',
            'statusHistory.user',
            'payment'
        ])->findOrFail($id);
    }

    /**
     * Get orders for a specific customer.
     */
    public function getOrdersByCustomerId($customerId)
    {
        return $this->order->forCustomer($customerId)
            ->with(['items', 'doctor', 'dispensary', 'shippingDetails', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    /**
     * Get orders for a specific doctor.
     */
    public function getOrdersByDoctorId($doctorId)
    {
        return $this->order->forDoctor($doctorId)
            ->with(['items', 'customer', 'dispensary', 'shippingDetails', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    /**
     * Get orders for a specific dispensary.
     */
    public function getOrdersByDispensaryId($dispensaryId)
    {
        return $this->order->forDispensary($dispensaryId)
            ->with(['items', 'customer', 'doctor', 'shippingDetails', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    /**
     * Get orders with a specific status.
     */
   public function getOrdersByStatus($status)
{
    return $this->order
        ->when(is_array($status), function ($query) use ($status) {
            $query->whereIn('status', $status);
        }, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->with(['items', 'customer', 'doctor', 'dispensary', 'shippingDetails', 'payment'])
        ->orderBy('created_at', 'desc')
        ->paginate(50);
}


    public function createOrder(array $orderData)
    {
          try {
            return DB::transaction(function () use ($orderData) {
                // Determine order status based on payment status
                $orderStatus = $orderData['status'] ?? 'pending';

               // Check payment status if payment details are provided
if (isset($orderData['payment_details']) && isset($orderData['payment_details']['status'])
&& $orderData['payment_details']['status'] === 'paid') {
$orderStatus = 'pending';
}

                // Create the order
                $order = $this->order->create([
                    'user_id' => $orderData['user']['id'],
                    'doctor_id' => $orderData['doctor_id'],
                    'dispensary_id' => $orderData['dispensary_id'],
                    'subtotal' => $orderData['subtotal'] ?? $orderData['cart']['summary']['subtotal'] ?? 0,
                    'tax' => $orderData['tax'] ?? $orderData['cart']['summary']['tax'] ?? 0,
                    'shipping' => $orderData['shipping'] ?? $orderData['cart']['summary']['shipping'] ?? 0,
                    'discount' => $orderData['discount'] ?? 0,
                    'total' => $orderData['total'] ?? $orderData['cart']['summary']['total'] ?? 0,
                    'status' => $orderStatus,
                    'notes' => $orderData['notes'] ?? 'Created from consultation form',
                ]);

                // Add order items if available
                if (!empty($orderData['items']) && is_array($orderData['items'])) {
                    foreach ($orderData['items'] as $item) {
                        $this->addOrderItemWithoutRecalculate($order->id, $item);
                    }
                } else if (!empty($orderData['cart']['products']) && is_array($orderData['cart']['products'])) {
                    // Use cart products if no items array
                    foreach ($orderData['cart']['products'] as $product) {
                        $this->addOrderItemWithoutRecalculate($order->id, [
                            'product_id' => $product['id'],
                            'product_name' => $product['title'],
                            'quantity' => $product['quantity'] ?? 1,
                            'price' => $product['price']
                        ]);
                    }
                }

                // Create status history entry
                $statusComment = 'Order created by User';
                if ($orderStatus === 'pending') {
                    $statusComment = 'Order created with payment completed';
                }

                $order->statusHistory()->create([
                    'user_id' => $orderData['user']['id'],
                    'user_type' => 'App\\Models\\User',
                    'status' => $orderStatus,
                    'comment' => $statusComment
                ]);

                // Add shipping details if available
                if (!empty($orderData['shipping_details'])) {
                    $this->addShippingDetails($order->id, $orderData['shipping_details']);
                } else if (!empty($orderData['address'])) {
                    // Use address data if no shipping_details
                    $this->addShippingDetails($order->id, $orderData['address']);
                }

                // Add payment details if available
                if (!empty($orderData['payment_details'])) {
                    $this->addPaymentDetails($order->id, $orderData['user']['id'], $orderData['payment_details']);
                } else if (!empty($orderData['payment'])) {
                    // Use payment data if no payment_details
                    $this->addPaymentDetails($order->id, $orderData['user']['id'], $orderData['payment']);
                }

                // Only recalculate if frontend totals are missing
                if (!isset($orderData['total']) && !isset($orderData['cart']['summary']['total'])
                    || ($orderData['total'] ?? $orderData['cart']['summary']['total'] ?? 0) == 0) {
                    $order->calculateTotals();
                }

                // Send order confirmation email
                $this->emailRepository->sendOrderCreatedNotification($order);

                return $order->fresh(['items', 'customer', 'doctor', 'dispensary', 'shippingDetails', 'statusHistory', 'payment']);
            });
        } catch (\Exception $e) {
            Log::error('Order creation failed: ' . $e->getMessage(), [
                'orderData' => $orderData,
                'trace' => $e->getTraceAsString()
            ]);
            throw new \Exception("Order creation failed: " . $e->getMessage());
        }
    }

    /**
     * Add a new order item without recalculating order totals.
     */
    public function addOrderItemWithoutRecalculate($orderId, array $itemData)
    {
        $order = $this->getOrderById($orderId);

        // Create the order item
        $orderItem = $order->items()->create([
            'product_id' => $itemData['product_id'],
            'product_name' => $itemData['product_name'],
            'quantity' => $itemData['quantity'],
            'price' => $itemData['price'],
            'subtotal' => $itemData['price'] * $itemData['quantity']
        ]);

        return $orderItem;
    }

    /**
     * Update an order.
     */
    public function updateOrder($id, array $newDetails)
    {
        $order = $this->getOrderById($id);

        // Begin transaction
        return DB::transaction(function () use ($order, $newDetails) {
            // Update order details
            $order->update($newDetails);

            // Recalculate totals if needed
            if (isset($newDetails['recalculate']) && $newDetails['recalculate']) {
                $order->calculateTotals();
            }

            return $order->fresh();
        });
    }

    /**
     * Delete an order.
     */
    public function deleteOrder($id)
    {
        $order = $this->getOrderById($id);
        return $order->delete();
    }

    /**
     * Add an order item and recalculate totals.
     */
    public function addOrderItem($orderId, array $itemData)
    {
        $order = $this->getOrderById($orderId);
        $orderItem = $order->items()->create([
            'product_id' => $itemData['product_id'],
            'product_name' => $itemData['product_name'],
            'quantity' => $itemData['quantity'],
            'price' => $itemData['price'],
            'subtotal' => $itemData['price'] * $itemData['quantity']
        ]);
        $order->calculateTotals();

        return $orderItem;
    }

    /**
     * Update order status and create history record.
     */
 public function updateOrderStatus($orderId, $status, $comment = null)
{
    $order = $this->getOrderById($orderId);
    $user = auth()->user();
    $previousStatus = $order->status;
    $result = $order->updateStatus($status, $user->id, get_class($user), $comment);
    if ($result) {
        $this->emailRepository->sendOrderStatusUpdatedNotification($order, $previousStatus, $comment);
        app(NotificationService::class)->sendOrderStatusUpdateNotifications($order, $previousStatus, $status);
    }
    return $result;
}

    /**
     * Add or update shipping details for an order.
     */
    public function addShippingDetails($orderId, array $shippingData)
    {
        $order = $this->getOrderById($orderId);

        // Normalize keys with fallback
        $normalized = [
            'order_id' => $orderId,
            'recipient_name' => $shippingData['full_name'] ?? null,
            'address_line1' => $shippingData['address_line1'] ?? null,
            'address_line2' => $shippingData['address_line2'] ?? null,
            'city' => $shippingData['city'] ?? null,
            'state' => $shippingData['state'] ?? null,
            'postal_code' => $shippingData['zip'] ?? null,
            'country' => $shippingData['country'] ?? 'UK',
            'phone_number' => $shippingData['phone'] ?? null,
            'tracking_number' => $shippingData['tracking_number'] ?? null,
            'shipping_carrier' => $shippingData['shipping_carrier'] ?? null,
            'shipped_at' => $shippingData['shipped_at'] ?? null,
            'delivered_at' => $shippingData['delivered_at'] ?? null,
            'delivery_notes' => $shippingData['delivery_notes'] ?? null,
        ];

        // Create or update
        $shippingDetails = $order->shippingDetails;
        if ($shippingDetails) {
            $shippingDetails->update($normalized);
            return $shippingDetails->fresh();
        } else {
            return $this->shippingDetail->create($normalized);
        }
    }

    /**
     * Add payment details to an order.
     */
public function addPaymentDetails($orderId, $userId, array $paymentData)
{
      // Generate payment ID if not provided
    if (empty($paymentData['payment_id'])) {
        $paymentData['payment_id'] = 'PAY-' . strtoupper(Str::random(10));
    }

    // Handle both direct payment data and nested payment_details structure
    if (isset($paymentData['payment_details'])) {
        // If we received a nested payment_details structure, extract values from it
        $paymentMethod = $paymentData['payment_details']['payment_method'] ?? $paymentData['payment_method'] ?? 'card';
        $paymentStatus = $paymentData['payment_details']['status'] ?? $paymentData['status'] ?? 'pending';
        $paymentAmount = $paymentData['payment_details']['amount'] ?? $paymentData['amount'] ?? 0;

        // Get payment_details array from the nested structure
        if (isset($paymentData['payment_details']['payment_details'])) {
            $paymentDetailsArray = is_array($paymentData['payment_details']['payment_details'])
                ? $paymentData['payment_details']['payment_details']
                : (json_decode($paymentData['payment_details']['payment_details'], true) ?: []);
        } else {
            // If no nested payment_details, build from available fields
            $paymentDetailsArray = [
                'billing_name' => $paymentData['payment_details']['billing_name'] ?? $paymentData['billing_name'] ?? null,
                'payment_date' => $paymentData['payment_details']['payment_date'] ?? now()->format('Y-m-d H:i:s'),
                'method_details' => $paymentMethod,
                'processor' => $paymentData['payment_details']['processor'] ?? 'SuperCheckout',
                'currency' => $paymentData['payment_details']['currency'] ?? $paymentData['currency'] ?? 'GBP',
                'timestamp' => $paymentData['payment_details']['timestamp'] ?? $paymentData['timestamp'] ?? now()->toIso8601String()
            ];
        }
    } else {
        // Direct payment data structure
        $paymentMethod = $paymentData['method'] ?? $paymentData['payment_method'] ?? 'card';
        $paymentStatus = $paymentData['status'] ?? 'pending';
        $paymentAmount = $paymentData['amount'] ?? 0;

        // Build payment details array from direct fields
        $paymentDetailsArray = [
            'billing_name' => $paymentData['billing_name'] ?? null,
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'method_details' => $paymentMethod,
            'processor' => 'SuperCheckout',
            'currency' => $paymentData['currency'] ?? 'GBP',
            'timestamp' => $paymentData['timestamp'] ?? now()->toIso8601String()
        ];
    }
    $order = $this->order->with(['customer', 'shippingDetails'])->find($orderId);
    $customer = $order->customer;
    $shipping = $order->shippingDetails;
    // Get checkout session ID from session
    $checkoutSessionId = session('checkout_session_id');
// dd($checkoutSessionId, $paymentStatus, $paymentDetailsArray);
    // if ($checkoutSessionId && $paymentStatus !== 'paid' && $paymentStatus !== 'completed') {
    //     try {
            // Prepare data for SuperPayments API call
            $apiData = [
                'amount' => $paymentAmount,
                'currency' =>  'GBP',
                'externalReference' => "ORDER_{$orderId}",
                'metadata' => [
                    'order_id' => (string)$orderId,
                    'customer_id' => (string)$userId,
                    'email' => $customer->email ?? '',
                    'phone' => $shipping->phone_number ?? ''
                ]
            ];
$apiKey = env('SUPER_PAYMENTS_API_KEY');
// dd($paymentAmount);
// $paymentAmount = round($paymentAmount * 100);
$paymentAmount = (int) round($paymentAmount * 100);
    $apiData = [
                'amount' => $paymentAmount,
                'currency' =>  'GBP',
                    'successUrl' => 'https://myweightlosscentre.co.uk/consultation/thanks',
                    'cancelUrl' => 'https://myweightlosscentre.co.uk/consultation/payment/failed',
                     'failureUrl' => 'https://myweightlosscentre.co.uk/consultation/payment/failed',
                     'externalReference' => "ORDER_{$orderId}",
                     'metadata' => [
                    'order_id' => (string)$orderId,
                    'customer_id' => (string)$userId,
                    'email' => $customer->email ?? '',
                    'phone' => $shipping->phone_number ?? ''
                ]
            ];
$response = Http::withHeaders([
    'Authorization' => $apiKey,
    'Accept' => 'application/json',
    'Content-Type' => 'application/json',
])->post("https://api.superpayments.com/2025-02-01/checkout-sessions/{$checkoutSessionId}/proceed", $apiData);
// dd($response->body());
if ($response->successful()) {
    $responseData = $response->json();
    $paymentDetailsArray['super_payment_response'] = $responseData;
    $redirectUrl = $responseData['redirectUrl'] ?? null;
    $paymentIntentId = $responseData['paymentIntentId'] ?? null;
    if ($redirectUrl === 'https://myweightlosscentre.co.uk/consultation/thanks') {
        $paymentStatus = 'paid';
    } else {
        $paymentStatus = 'failed';
    }
    Log::info('SuperPayments status determined', [
        'redirectUrl' => $redirectUrl,
        'final_payment_status' => $paymentStatus,
    ]);
}

        // } catch (\Exception $e) {
        //     Log::error('SuperPayment API Error: ' . $e->getMessage(), [
        //         'trace' => $e->getTraceAsString()
        //     ]);
        // }


    // Format payment details for storage
    $paymentDetails = json_encode($paymentDetailsArray);
// dd($paymentDetails);
    // Log payment data for debugging
    Log::info('Creating payment record', [
        'order_id' => $orderId,
        'status' => $paymentStatus,
        'method' => $paymentMethod,
        'amount' => $paymentAmount
    ]);

    // Create the payment record
    $payment = $this->payment->create([
        'order_id' => $orderId,
        'user_id' => $userId,
        'payment_id' => $paymentIntentId ?? '',
         'amount' => $paymentAmount,
        'status' => $paymentStatus,
        'payment_method' => $paymentMethod,
        'payment_details' => $paymentDetails
    ]);

    // Update order status if payment is paid/completed
    if ($paymentStatus === 'paid' || $paymentStatus === 'completed') {
        $order = $this->order->find($orderId);
        if ($order && $order->status === 'pending') {
            $this->updateOrderStatus($orderId, 'pending', 'Payment completed via SuperCheckout');
        }
    }

    return $payment;
}

    /**
     * Update payment status.
     */
    public function updatePaymentStatus($orderId, $status, $additionalData = [])
    {
        $payment = $this->payment->where('order_id', $orderId)->first();

        if (!$payment) {
            Log::warning("Attempted to update payment status for order #{$orderId} but no payment record found");
            return null;
        }

        $payment->status = $status;

        // Update payment details if provided
        if (!empty($additionalData)) {
            $currentDetails = json_decode($payment->payment_details, true) ?: [];
            $updatedDetails = array_merge($currentDetails, [
                'updated_at' => now()->format('Y-m-d H:i:s'),
                'status_reason' => $additionalData['reason'] ?? 'Status updated',
                'transaction_reference' => $additionalData['reference'] ?? null,
            ]);

            $payment->payment_details = json_encode($updatedDetails);
        }

        $payment->save();

        // Also update order status if payment is completed
        if ($status === 'completed' || $status === 'paid') {
            $order = $this->order->find($orderId);
            if ($order && $order->status === 'pending') {
                // Use the existing method to update order status
                $this->updateOrderStatus($orderId, 'pending', 'Payment completed');
            }
        }

        return $payment;
    }

    /**
     * Get payment for an order.
     */
    public function getOrderPayment($orderId)
    {
        return $this->payment->where('order_id', $orderId)->first();
    }

    /**
     * Mark an order as shipped.
     */
    public function markOrderAsShipped($orderId, $trackingNumber = null, $carrier = null)
    {
        $order = $this->getOrderById($orderId);
        $shippingDetails = $order->shippingDetails;

        if (!$shippingDetails) {
            throw new \Exception('Shipping details must be added before marking an order as shipped');
        }
        return $shippingDetails->markAsShipped($trackingNumber, $carrier);
    }

    /**
     * Mark an order as delivered.
     */
    public function markOrderAsDelivered($orderId, $notes = null)
    {
        $order = $this->getOrderById($orderId);
        $shippingDetails = $order->shippingDetails;

        if (!$shippingDetails) {
            throw new \Exception('Shipping details must be added before marking an order as delivered');
        }

        return $shippingDetails->markAsDelivered($notes);
    }

    /**
     * Get order status history.
     */
    public function getOrderStatusHistory($orderId)
    {
        $order = $this->getOrderById($orderId);
        return $order->statusHistory()->with('user')->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get all customers.
     */
    public function getCustomers()
    {
        return User::all();
    }

    /**
     * Get products with optional filtering.
     */
    public function getProducts(array $products = [])
    {
        if (!empty($products)) {
            return Product::whereIn('id', $products)->get();
        }
        return Product::all();
    }

    /**
     * Get all doctors.
     */
    public function getDoctors()
    {
        return Doctor::all();
    }

    /**
     * Get all dispensaries.
     */
    public function getDispensaries()
    {
        return Dispensary::all();
    }
}
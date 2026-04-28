<?php

namespace App\Http\Controllers\Dispensary\orders;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- Import this!
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\AddOrderItemRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\ShippingDetailsRequest;
use App\Http\Requests\MarkAsShippedRequest;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\RoyalMailShippingRepository;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Dispensary;
use App\Models\Product;
use App\Models\OrderNotification;
use App\Services\RoyalMailShippingService;
use Illuminate\Support\Facades\Log;
class OrderController extends Controller
{
    use AuthorizesRequests;

    protected $orderRepository;
    protected $royalMailShippingService;
    protected $royalMailShippingRepo;


    /**
     * Create a new controller instance.
     */
    public function __construct(
        OrderRepositoryInterface $orderRepository,
        RoyalMailShippingService $royalMailShippingService,
        RoyalMailShippingRepository $royalMailShippingRepo

    ) {
        $this->orderRepository = $orderRepository;
        $this->royalMailShippingService = $royalMailShippingService;
         $this->royalMailShippingRepo = $royalMailShippingRepo;
    }

    /**
     * Display a listing of the orders.
     */
    public function index(Request $request)
    {
         $user = auth()->user();
        $filters = $this->buildFilters($request, $user);
        $orders = $this->orderRepository->getdespensaryAllOrders($filters);
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        }
         return view('dispensaries.orders.index', compact('orders', 'filters'));
    }


    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $customers = User::all();
        $doctors = Doctor::all();
        $dispensaries = Dispensary::all();
        $products = Product::all();
         return view('dispensaries.orders.create', compact('customers', 'doctors', 'dispensaries', 'products'));
    }


    /**
     * Store a newly created order in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        // Validate doctor id
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
        ]);

        // Create the order
        $orderData = $request->validated();
        $order = $this->orderRepository->createOrder($orderData);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => $order
            ], 201);
        }

        return redirect()->route('super-admin.orders.index', $order->id)
            ->with('success', 'Order created successfully');
    }

    /**
     * Display the specified order.
     */
  public function show($id)
{
    $order = $this->orderRepository->getOrderById($id);
    if (!$order) {
        abort(404, 'Order not found.');
    }
    // dd($order);
    $dispensary = $order->dispensary;
    return view('dispensaries.orders.show', compact('order', 'dispensary'));
}



    /**
     * Show the form for editing the specified order.
     */
    public function edit($id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to edit this order
        $this->authorize('update', $order);

        return view('orders.edit', compact('order'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(UpdateOrderRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to update this order
        $this->authorize('update', $order);

        // Update the order
        $updatedOrder = $this->orderRepository->updateOrder($id, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully',
                'data' => $updatedOrder
            ]);
        }

        return redirect()->route('dispensary.orders.show', $order->id)
            ->with('success', 'Order updated successfully');
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy($id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to delete this order
        $this->authorize('delete', $order);

        // Delete the order
        $this->orderRepository->deleteOrder($id);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully'
            ]);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully');
    }

    /**
     * Add an item to the order.
     */
    public function addItem(AddOrderItemRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to update this order
        $this->authorize('update', $order);

        // Add the item to the order
        $item = $this->orderRepository->addOrderItem($id, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item added to order successfully',
                'data' => $item
            ]);
        }

        return redirect()->route('dispensary.orders.show', $id)
            ->with('success', 'Item added to order successfully');
    }

    /**
     * Update the order status.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);
        $statusHistory = $this->orderRepository->updateOrderStatus(
            $id,
            $request->status,
            $request->comment
        );
        if ($request->status === 'shipped') {
            try {
                $shippingResult = $this->royalMailShippingService->processShipping($order->fresh());
                $data = [
                    'status' => $order->fresh()->status,
                    'statusHistory' => $statusHistory,
                    'shipping' => [
                        'tracking_number' => $order->fresh()->shippingDetails->tracking_number,
                        'shipped_at' => $order->fresh()->shippingDetails->shipped_at,
                        'shipping_carrier' => $order->fresh()->shippingDetails->shipping_carrier
                    ]
                ];
            } catch (\Exception $e) {
                Log::error('Failed to process shipping: ' . $e->getMessage(), [
                    'order_id' => $id,
                    'trace' => $e->getTraceAsString()
                ]);

                // Still return success but with error message
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Order status updated successfully but shipping process failed: ' . $e->getMessage(),
                        'data' => [
                            'status' => $order->fresh()->status,
                            'statusHistory' => $statusHistory
                        ]
                    ]);
                }

                return redirect()->route('dispensary.orders.show', $id)
                    ->with('warning', 'Order status updated but shipping process failed: ' . $e->getMessage());
            }
        } else {
            $data = [
                'status' => $order->fresh()->status,
                'statusHistory' => $statusHistory
            ];
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'data' => $data
            ]);
        }

        return redirect()->route('dispensary.orders.show', $id)
            ->with('success', 'Order status updated successfully');
    }

    /**
     * Add or update shipping details for an order.
     */
    public function addShippingDetails(ShippingDetailsRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to update this order
        $this->authorize('update', $order);

        // Add or update shipping details
        $shippingDetails = $this->orderRepository->addShippingDetails($id, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Shipping details updated successfully',
                'data' => $shippingDetails
            ]);
        }
        return redirect()->route('dispensary.orders.show', $id)
            ->with('success', 'Shipping details updated successfully');
    }

    /**
     * Mark an order as shipped.
     */
    public function markAsShipped(Request $request, $id)
    {
         $order = $this->orderRepository->getOrderById($id);
        $this->authorize('ship', $order);
        $shippingDetails = $this->orderRepository->markOrderAsShipped(
            $id,
            $request->tracking_number,
            $request->shipping_carrier
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order marked as shipped successfully',
                'data' => [
                    'order' => $order->fresh(),
                    'shippingDetails' => $shippingDetails
                ]
            ]);
        }

        return redirect()->route('dispensary.orders.show', $id)
            ->with('success', 'Order marked as shipped successfully');
    }

    /**
     * Mark an order as delivered.
     */
    public function markAsDelivered(Request $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Only dispensaries should be able to mark orders as delivered
        $this->authorize('deliver', $order);

        // Mark the order as delivered
        $shippingDetails = $this->orderRepository->markOrderAsDelivered(
            $id,
            $request->notes
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order marked as delivered successfully',
                'data' => [
                    'order' => $order->fresh(),
                    'shippingDetails' => $shippingDetails
                ]
            ]);
        }

        return redirect()->route('dispensary.orders.show', $id)
            ->with('success', 'Order marked as delivered successfully');
    }

    /**
     * Get order status history.
     */
    public function statusHistory($id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to view this order
        $this->authorize('view', $order);

        $statusHistory = $this->orderRepository->getOrderStatusHistory($id);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $statusHistory
            ]);
        }

        return view('dispensaries.orders.status-history', compact('order', 'statusHistory'));
    }

    /**
     * Build filters based on user role and request parameters.
     */

     /**
 * Display approved orders.
 */
public function approvedOrders(Request $request)
{
$orders = $this->orderRepository->getOrdersByStatus(['approved', 'amended']);
// dd($orders);
    $title = 'Approved Orders';
     $notification = OrderNotification::where('target_type', 'dispensary')
    ->where('type', 'order_approved')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
     return view('dispensaries.orders.index', compact('orders', 'title'));
}

/**
 * Display shipped orders.
 */
public function shippedOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('shipped');
    $title = 'Shipped Orders';
     $notification = OrderNotification::where('target_type', 'dispensary')
    ->where('type', 'order_shipped')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
    return view('dispensaries.orders.index', compact('orders', 'title'));
}

/**
 * Display delivered orders.
 */
public function deliveredOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('delivered');
    $title = 'Delivered Orders';
    return view('dispensaries.orders.index', compact('orders', 'title'));
}

/**
 * Display shipping failed orders.
 */
public function shippingFailedOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('shipping_failed');
    $title = 'Shipping Failed Orders';
    return view('dispensaries.orders.index', compact('orders', 'title'));
}

/**
 * Display cancelled orders.
 */
public function cancelledOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('rejected');
    $title = 'Rejected Orders';
     $notification = OrderNotification::where('target_type', 'dispensary')
    ->where('type', 'order_rejected')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}

    return view('dispensaries.orders.index', compact('orders', 'title'));
}
    private function buildFilters(Request $request, $user)
    {
        $filters = [];

        // Add filters from request
        if ($request->has('status')) {
            $filters['status'] = $request->status;
        }

        if ($request->has('date_from')) {
            $filters['date_from'] = $request->date_from;
        }

        if ($request->has('date_to')) {
            $filters['date_to'] = $request->date_to;
        }

        // Add sorting
        if ($request->has('sort_by')) {
            $filters['sort_by'] = $request->sort_by;
            $filters['sort_direction'] = $request->sort_direction ?? 'desc';
        }

        // Add pagination
        if ($request->has('per_page')) {
            $filters['per_page'] = $request->per_page;
        }

        // Apply role-specific filters
        if ($user instanceof \App\Models\Doctor) {
            $filters['doctor_id'] = $user->id;
        } elseif ($user instanceof \App\Models\Dispensary) {
            $filters['dispensary_id'] = $user->id;
        }

        return $filters;
    }

    public function batchUpdateStatus(Request $request)
{
    $request->validate([
        'order_ids' => 'required|array',
        'order_ids.*' => 'exists:orders,id',
        'status' => 'required|string|in:processing,packed,shipped,delivered',
    ]);

    try {
        $results = [];
        $errors = [];

        foreach ($request->order_ids as $orderId) {
            try {
                $order = $this->orderRepository->getOrderById($orderId);

                // Check authorization
                $this->authorize('updateStatus', $order);

                // Update status
                $statusHistory = $this->orderRepository->updateOrderStatus(
                    $orderId,
                    $request->status,
                    'Batch update by ' . auth()->user()->name
                );

                // If shipping, process with Royal Mail
                if ($request->status === 'shipped') {
                    try {
                        $shippingResult = $this->royalMailShippingService->processShipping($order->fresh());
                        $results[] = [
                            'order_id' => $orderId,
                            'order_number' => $order->order_number,
                            'success' => true,
                            'tracking_number' => $order->fresh()->shippingDetails->tracking_number ?? null
                        ];
                    } catch (\Exception $e) {
                        $errors[] = [
                            'order_id' => $orderId,
                            'order_number' => $order->order_number,
                            'error' => 'Shipping failed: ' . $e->getMessage()
                        ];
                    }
                } else {
                    $results[] = [
                        'order_id' => $orderId,
                        'order_number' => $order->order_number,
                        'success' => true
                    ];
                }

            } catch (\Exception $e) {
                $errors[] = [
                    'order_id' => $orderId,
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json([
            'success' => true,
            'message' => count($results) . ' orders processed successfully',
            'results' => $results,
            'errors' => $errors
        ]);

    } catch (\Exception $e) {
        Log::error('Batch update failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Batch update failed: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Batch ship multiple orders
 */
public function batchShip(Request $request)
{
    $results = [];
    $errors = [];

    // Decode order_ids if it's a stringified JSON array
    $orderIds = is_string($request->order_ids)
        ? json_decode($request->order_ids, true)
        : $request->order_ids;

    // Handle comma-separated string (from your frontend)
    if (is_string($orderIds)) {
        $orderIds = explode(',', $orderIds);
    }

    if (!is_array($orderIds) || empty($orderIds)) {
        throw new \Exception('No valid orders selected.');
    }

    foreach ($orderIds as $orderId) {
        $order = $this->orderRepository->getOrderById($orderId);

        // Process shipping with Royal Mail
        $shippingResult = $this->royalMailShippingRepo->createShippingOrder($order->fresh());

        // Update order status to shipped
        $statusHistory = $this->orderRepository->updateOrderStatus(
            $orderId,
            'shipped'
        );

        $results[] = [
            'order_id' => $orderId,
            'order_number' => $order->order_number,
            'success' => true,
            'tracking_number' => $order->fresh()->shippingDetails->tracking_number ?? null
        ];
    }

    $successCount = count($results);

  $message = $successCount . ' order(s) shipped successfully';
    return back()->with('success', $message);
}

}
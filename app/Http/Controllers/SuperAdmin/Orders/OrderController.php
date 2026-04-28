<?php

namespace App\Http\Controllers\SuperAdmin\orders;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\AddOrderItemRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\ShippingDetailsRequest;
use App\Http\Requests\MarkAsShippedRequest;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Dispensary;
use App\Models\Product;
use App\Models\OrderNotification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class OrderController extends Controller
{
    use AuthorizesRequests;
    /**
     * The order repository instance.
     */
    protected $orderRepository;

    /**
     * Create a new controller instance.
     */
    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;

        // Apply middleware for different roles
        // $this->middleware('auth:doctor')->only(['store']);
        // $this->middleware('auth:doctor,dispensary,super_admin')->except(['store']);
    }

    /**
     * Display a listing of the orders.
     */
    public function index(Request $request)
    {
         $user = auth()->user();
         $filters = $this->buildFilters($request, $user);
         $orders = $this->orderRepository->getAllOrders($filters);
      OrderNotification::unread()->update([
                'is_read' => true,
                'read_at' => now()
            ]);

         return view('superadmin.orders.index', compact('orders', 'filters'));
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
        return view('superadmin.orders.create',compact('customers', 'doctors', 'dispensaries', 'products'));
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
         $this->authorize('view', $order);
        return view('superadmin.orders.show', compact('order'));
    }


    /**
     * Show the form for editing the specified order.
     */
    public function edit($id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Check if user has permission to edit this order
        $this->authorize('update', $order);

        return view('superadmin.orders.edit', compact('order'));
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

        return redirect()->route('orders.show', $order->id)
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

        return redirect()->route('orders.show', $id)
            ->with('success', 'Item added to order successfully');
    }

    /**
     * Update the order status.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, $id)
{
    $order = $this->orderRepository->getOrderById($id);
    $this->authorize('updateStatus', $order);

    $statusHistory = $this->orderRepository->updateOrderStatus(
        $id,
        $request->status,
        $request->comment
    );
    return redirect()->route('super-admin.orders.index', $id)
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

        return redirect()->route('orders.show', $id)
            ->with('success', 'Shipping details updated successfully');
    }

    /**
     * Mark an order as shipped.
     */
    public function markAsShipped(MarkAsShippedRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);

        // Only dispensaries should be able to mark orders as shipped
        $this->authorize('ship', $order);

        // Mark the order as shipped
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

        return redirect()->route('orders.show', $id)
            ->with('success', 'Order marked as shipped successfully');
    }

    /**
     * Mark an order as delivered.
     */
    public function markAsDelivered(Request $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);
        $this->authorize('deliver', $order);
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
        return redirect()->route('orders.show', $id)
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

        return view('superadmin.orders.status-history', compact('order', 'statusHistory'));
    }

    /**
     * Build filters based on user role and request parameters.
     */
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
    /**
 * Display pending orders.
 */
public function pendingOrders(Request $request)
{
     $orders = $this->orderRepository->getOrdersByStatus('pending');
    $title = 'Pending Orders';
    $currentStatus = 'pending';
     $notification = OrderNotification::where('target_type', 'super_admin')
    ->where('type', 'order_pending')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
     return view('superadmin.orders.index', compact('orders', 'title', 'currentStatus'));
}

/**
 * Display approved orders.
 */
public function approvedOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('approved');
    $title = 'Approved Orders';
    $currentStatus = 'approved';
     $notification = OrderNotification::where('target_type', 'super_admin')
    ->where('type', 'order_approved')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
    return view('superadmin.orders.index', compact('orders', 'title', 'currentStatus'));
}

/**
 * Display shipped orders.
 */
public function shippedOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('shipped');
    $title = 'Shipped Orders';
    $currentStatus = 'shipped';
    return view('superadmin.orders.index', compact('orders', 'title', 'currentStatus'));
}

/**
 * Display delivered orders.
 */
public function deliveredOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('delivered');
    $title = 'Delivered Orders';
    $currentStatus = 'delivered';
     $notification = OrderNotification::where('target_type', 'super_admin')
    ->where('type', 'order_shipped')
    ->first();
if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
    return view('superadmin.orders.index', compact('orders', 'title', 'currentStatus'));
}

/**
 * Display shipping failed orders.
 */
public function shippingFailedOrders(Request $request)
{
    $orders = $this->orderRepository->getOrdersByStatus('shipping_failed');
    $title = 'Shipping Failed Orders';
    $currentStatus = 'shipping_failed';

    return view('superadmin.orders.index', compact('orders', 'title', 'currentStatus'));
}

/**
 * Display cancelled orders.
 */
public function cancelledOrders(Request $request)
{

    $orders = $this->orderRepository->getOrdersByStatus('rejected');
    $title = 'Rejected Orders';
    $currentStatus = 'Rejected';
              $notification = OrderNotification::where('target_type', 'super_admin')
    ->where('type', 'order_rejected')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
    return view('superadmin.orders.index', compact('orders', 'title', 'currentStatus'));
}
}

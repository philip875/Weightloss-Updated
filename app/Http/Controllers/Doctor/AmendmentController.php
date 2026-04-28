<?php
namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderAmendmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AmendmentController extends Controller
{
    protected $amendmentService;

    public function __construct(OrderAmendmentService $amendmentService)
    {
        $this->amendmentService = $amendmentService;
    }

    public function amendOrder(Request $request, Order $order)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:500'
        ]);

        // Only the doctor assigned to this order may amend it.
        $doctorId = Auth::guard('doctor')->id();
        if (!$doctorId) {
            abort(403, 'Amendments must be performed by an authenticated doctor.');
        }
        if ($order->doctor_id !== null && (int) $order->doctor_id !== (int) $doctorId) {
            abort(403, 'This order is assigned to another doctor.');
        }

        if (!$order->canBeAmended()) {
            return response()->json([
                'success' => false,
                'message' => 'This order is not in an amendable state (current status: ' . $order->status . ').'
            ], 422);
        }

        try {
            // Format items with product details
            $formattedItems = [];
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $formattedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->title,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ];
            }

            $result = $this->amendmentService->amendOrder(
                $order->id,
                $formattedItems,
                $doctorId,
                $request->reason
            );
return response()->json([
    'success'        => true,
    'message'        => 'Prescription amended successfully',
    'new_order_id'   => $result['new_order']->id,
    'payment_action' => $result['payment_action']
]);


        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to amend prescription: ' . $e->getMessage()
            ], 422);
        }
    }

    public function getAmendmentDetails(Order $order)
    {
        $amendment = $order->latestAmendment;

        if (!$amendment) {
            return response()->json([
                'success' => false,
                'message' => 'No amendment found for this order'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'amendment' => $amendment->load('doctor'),
            'payment_status' => $amendment->payment_status,
            'amount_difference' => $amendment->amount_difference
        ]);
    }
}

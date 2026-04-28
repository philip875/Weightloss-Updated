<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\DiscountRepositoryInterface;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    protected $discountRepository;

    public function __construct(DiscountRepositoryInterface $discountRepository)
    {
        $this->discountRepository = $discountRepository;
    }

    public function validateDiscount(Request $request)
    {
        $code = $request->input('code');
        $productIds = $request->input('products', []);
        $orderAmount = $request->input('order_amount', 0);

        // Basic validation
        if (empty($code)) {
            return response()->json([
                'valid' => false,
                'message' => 'Please enter a discount code.'
            ]);
        }

        // Validate order amount is provided and valid
        if ($orderAmount <= 0) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid order amount.'
            ]);
        }

        // Use repository to validate discount
        $validation = $this->discountRepository->validateDiscount($code, $orderAmount);

        if (!$validation['valid']) {
            return response()->json([
                'valid' => false,
                'message' => $validation['message']
            ]);
        }

        $discount = $validation['discount'];

        // Prepare items array for discount calculation
        $items = $this->prepareItemsArray($productIds, $request, $orderAmount);

        // Apply discount to get the actual discount amount
        $result = $this->discountRepository->applyDiscountToOrder($code, $orderAmount, $items);

        if (!$result['valid']) {
            return response()->json([
                'valid' => false,
                'message' => $result['message']
            ]);
        }

        $discountAmount = $result['discount_amount'] ?? 0;

        // Increment usage count only after successful validation
        // $discount->increment('times_used');

        return response()->json([
            'valid' => true,
            'type' => $discount->type,
            'value' => $discount->value,
            'discount_amount' => $discountAmount,
            'success' => 'Discount applied successfully.',
        ]);
    }

    /**
     * Prepare items array from product IDs for repository validation
     */
    private function prepareItemsArray($productIds, $request, $orderAmount)
    {
        $items = [];

        // If no product IDs provided, create a general item for order amount validation
        if (empty($productIds)) {
            return [[
                'product_id' => null,
                'product' => null,
                'quantity' => 1,
                'price' => $orderAmount,
                'subtotal' => $orderAmount
            ]];
        }

        foreach ($productIds as $productId) {
            // Get product details
            $product = \App\Models\Product::find($productId);

            if ($product) {
                $quantity = $request->input("quantities.{$productId}", 1);
                $price = $product->hasDiscount() ? $product->discounted_price : $product->price;
                $subtotal = $price * $quantity;

                $items[] = [
                    'product_id' => $productId,
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal
                ];
            }
        }

        return $items;
    }

    /**
     * Apply discount to order (alternative method for checkout process)
     */
    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'order_amount' => 'required|numeric|min:0.01',
            'items' => 'array'
        ]);

        $code = $request->input('code');
        $orderAmount = $request->input('order_amount');
        $items = $request->input('items', []);

        $result = $this->discountRepository->applyDiscountToOrder($code, $orderAmount, $items);

        if (!$result['valid']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 400);
        }

        // Store discount in session for checkout
        session()->put('discount', [
            'id' => $result['discount']->id,
            'code' => $result['discount']->code,
            'type' => $result['discount']->type,
            'value' => $result['discount']->value,
            'discount_amount' => $result['discount_amount'],
        ]);

        // Increment usage count
        // $result['discount']->increment('times_used');

        return response()->json([
            'success' => true,
            'message' => 'Discount applied successfully.',
            'discount_amount' => $result['discount_amount'],
            'discount' => $result['discount']
        ]);
    }

    /**
     * Remove applied discount
     */
    public function removeDiscount()
    {
        session()->forget('discount');

        return response()->json([
            'success' => true,
            'message' => 'Discount removed successfully.'
        ]);
    }
}

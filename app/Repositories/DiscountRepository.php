<?php

namespace App\Repositories;

use App\Models\Discount;
use App\Models\Order;
use App\Repositories\Interfaces\DiscountRepositoryInterface;

class DiscountRepository implements DiscountRepositoryInterface
{
    public function getAllDiscounts($filters = [])
    {
        $query = Discount::query();

        // Apply filters
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where('code', 'like', "%{$search}%");
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
        }

        // Apply sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);

        // Paginate results
        $perPage = $filters['per_page'] ?? 15;
        return $query->paginate($perPage);
    }

    public function getDiscountById($id)
    {
        return Discount::findOrFail($id);
    }

    public function getDiscountByCode($code)
    {
        return Discount::where('code', $code)->first();
    }

    public function createDiscount(array $data)
    {
        // dd($data);
        // Handle first_order_type for first_order discounts
        if ($data['type'] === 'first_order' && isset($data['first_order_type'])) {
            // Store the actual discount calculation type in a separate field or handle it in logic
            $data['first_order_discount_type'] = $data['first_order_type'];
            unset($data['first_order_type']);
        }

        // Extract relational data
        $categoryIds = $data['categories'] ?? [];
        $productIds = $data['products'] ?? [];
$discountData = collect($data)
    ->except(['categories', 'products', 'first_order_type'])
    ->toArray();

$discount = Discount::create($discountData);

        // Attach products if provided
        if (!empty($productIds)) {
            $discount->products()->sync($productIds);
        }

        // Attach categories if provided
        if (!empty($categoryIds)) {
            $discount->categories()->sync($categoryIds);
        }

        return $discount;
    }

    public function updateDiscount($id, array $data)
    {
        // Handle first_order_type for first_order discounts
        if ($data['type'] === 'first_order' && isset($data['first_order_type'])) {
            $data['first_order_discount_type'] = $data['first_order_type'];
            unset($data['first_order_type']);
        }

        $discount = $this->getDiscountById($id);
        $discount->update($data);

        if (isset($data['products'])) {
            $discount->products()->sync($data['products']);
        }
        if (isset($data['categories'])) {
            $discount->categories()->sync($data['categories']);
        }

        return $discount;
    }

    public function deleteDiscount($id)
    {
        return $this->getDiscountById($id)->delete();
    }

    public function toggleStatus($id)
    {
        $discount = $this->getDiscountById($id);
        $discount->active = !$discount->active;
        $discount->save();

        return $discount;
    }

    public function validateDiscount($code, $orderAmount)
    {
        $discount = $this->getDiscountByCode($code);

        if (!$discount) {
            return ['valid' => false, 'message' => 'Discount code not found.'];
        }

        if (!$discount->active) {
            return ['valid' => false, 'message' => 'Discount code is inactive.'];
        }

        if ($discount->expires_at && $discount->expires_at < now()) {
            return ['valid' => false, 'message' => 'Discount code has expired.'];
        }

        if ($discount->quantity !== null && $discount->times_used >= $discount->quantity) {
            return ['valid' => false, 'message' => 'Discount code usage limit reached.'];
        }

        if ($discount->minimum_order_amount && $orderAmount < $discount->minimum_order_amount) {
            return [
                'valid' => false,
                'message' => 'Minimum order amount of £' . number_format($discount->minimum_order_amount, 2) . ' required.'
            ];
        }

        if ($discount->type === 'first_order') {
            $userId = auth()->id();
            if ($userId && Order::where('user_id', $userId)->exists()) {
                return [
                    'valid' => false,
                    'message' => 'This discount is only available for your first order. It can\'t be used on repeat purchases.'
                ];
            }
        }

        return ['valid' => true, 'discount' => $discount];
    }

    public function applyDiscountToOrder($code, $orderAmount, $items = [])
    {
        $validation = $this->validateDiscount($code, $orderAmount);
        $userId = auth()->id();

        if (empty($code) && $userId) {
            $discount = $this->getFirstOrderDiscount($userId);
            if ($discount) {
                $validation = $this->validateDiscount($discount->code, $orderAmount);

                if ($validation['valid']) {
                    $discount = $validation['discount'];
                    $discountAmount = $this->calculateFirstOrderDiscount($discount, $orderAmount);

                    return [
                        'valid' => true,
                        'discount' => $discount,
                        'discount_amount' => $discountAmount,
                        'auto_applied' => true
                    ];
                }
            }
        }

        if (!$validation['valid']) {
            return $validation;
        }

        $discount = $validation['discount'];
        $discountAmount = 0;

        // Apply discount based on type
        if ($discount->type === 'percentage') {
            $discountAmount = $orderAmount * ($discount->value / 100);
        } elseif ($discount->type === 'fixed_amount') {
            $discountAmount = min($discount->value, $orderAmount);
        } elseif ($discount->type === 'first_order') {
            $discountAmount = $this->calculateFirstOrderDiscount($discount, $orderAmount);
        } elseif ($discount->type === 'product_specific') {
            // Calculate discount for specific products
            foreach ($items as $item) {
                if ($discount->products->contains($item['product_id'])) {
                    if ($discount->discount_type === 'percentage') {
                        $discountAmount += $item['subtotal'] * ($discount->value / 100);
                    } else {
                        $discountAmount += min($discount->value * $item['quantity'], $item['subtotal']);
                    }
                }
            }
        } elseif ($discount->type === 'category_specific') {
            // Calculate discount for specific categories
            $categoryIds = $discount->categories->pluck('id')->toArray();

            foreach ($items as $item) {
                $product = $item['product'];

                if (in_array($product->category_id, $categoryIds) ||
                    in_array($product->sub_category, $categoryIds) ||
                    in_array($product->child_category, $categoryIds)) {

                    if ($discount->discount_type === 'percentage') {
                        $discountAmount += $item['subtotal'] * ($discount->value / 100);
                    } else {
                        $discountAmount += min($discount->value * $item['quantity'], $item['subtotal']);
                    }
                }
            }
        }

        return [
            'valid' => true,
            'discount' => $discount,
            'discount_amount' => $discountAmount,
            'type' => $discount->type,
            'value' => $discount->value,
            'success' => 'Discount applied successfully.'
        ];
    }

    /**
     * Calculate first order discount amount based on discount type
     */
    private function calculateFirstOrderDiscount($discount, $orderAmount)
    {
         $discountType = $discount->first_order_discount_type ?? 'percentage';
        if ($discountType === 'percentage') {
             $percentage = min(max($discount->value, 0), 100);
            return $orderAmount * ($percentage / 100);
        } elseif ($discountType === 'fixed_amount') {
            return min($discount->value, $orderAmount);
        }

        // Default to percentage if type is unclear
        $percentage = min(max($discount->value, 0), 100);
        return $orderAmount * ($percentage / 100);
    }

    /**
     * Check if user has any previous orders (for first order discount validation)
     */
    public function userHasPreviousOrders($userId)
    {
        return Order::where('user_id', $userId)->exists();
    }

    public function getFirstOrderDiscount($userId)
    {
        // Check if user has previous orders
        $hasPreviousOrders = Order::where('user_id', $userId)->exists();

        if ($hasPreviousOrders) {
            return null;
        }

        // Find an active first-order discount
        return Discount::where('type', 'first_order')
            ->where('active', true)
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->first();
    }
}
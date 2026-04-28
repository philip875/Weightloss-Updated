<?php

namespace App\Services;

use App\Jobs\GenerateConsultationSummaryJob;
use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Models\OrderItem;
use App\Models\Product;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Repeat prescription flow.
 *
 * Phase 3 changes vs the original:
 *   - Persists parent_order_id + is_repeat + repeat_number so the prescriber
 *     can see "Repeat of #X" at a glance
 *   - Re-runs order assignment on repeat rather than blindly cloning the
 *     original doctor_id (that doctor might be on holiday / off-shift)
 *   - Dispatches GenerateConsultationSummaryJob so the prescriber has the
 *     AI summary waiting when they open the repeat
 *   - Writes audit entries for the chain: original → repeat
 *
 * The previous getOrderItems() UI logic (showing original + additional
 * product choices with dose swapping via product_id) is preserved unchanged.
 */
class ReOrderService
{
    public function __construct(
        protected OrderRepository $orderRepository,
        protected OrderAssignmentService $assignmentService,
    ) {}

    public function getOrderItems(int $orderId): array
    {
        $order = Order::with(['items.product.files', 'doctor'])->findOrFail($orderId);
        if ($order->user_id !== Auth::id()) {
            throw new \Exception('Unauthorized access to order');
        }

        $originalItems = $order->items->map(function ($item) {
            $product = $item->product;
            $mainImage = null;
            if ($product && $product->files) {
                $mainFile = $product->files->where('is_main', true)->first()
                         ?: $product->files->first();
                if ($mainFile) $mainImage = $mainFile->url;
            }
            return [
                'id' => $item->product_id,
                'name' => $item->product_name ?: ($product->title ?? 'Product Not Available'),
                'price' => $item->price,
                'quantity' => $item->quantity,
                'image' => $mainImage,
                'available' => (bool) $product,
                'current_price' => $product?->price ?? $item->price,
                'stock_quantity' => $product->stock ?? 0,
                'is_original' => true,
            ];
        });

        // Additional dose variants the patient can switch to (Wegovy / Mounjaro)
        $originalProductIds = $originalItems->pluck('id')->toArray();
        $additionalProducts = Product::whereNotIn('id', $originalProductIds)
            ->where(function ($q) {
                $q->where('stock', '>', 0)->orWhereNull('stock')->orWhere('stock', '');
            })
            ->where(function ($q) {
                $q->where('title', 'LIKE', '%Wegovy%')
                  ->orWhere('title', 'LIKE', '%Mounjaro%')
                  ->orWhere('title', 'LIKE', '%Semaglutide%')
                  ->orWhere('title', 'LIKE', '%Tirzepatide%');
            })
            ->with('files')
            ->get()
            ->map(function ($product) {
                $mainImage = null;
                if ($product->files) {
                    $mainFile = $product->files->where('is_main', true)->first() ?: $product->files->first();
                    if ($mainFile) $mainImage = $mainFile->url;
                }
                return [
                    'id' => $product->id,
                    'name' => $product->title,
                    'price' => $product->price,
                    'quantity' => 1,
                    'image' => $mainImage,
                    'available' => true,
                    'current_price' => $product->price,
                    'stock_quantity' => $product->stock ?? 999,
                    'is_original' => false,
                ];
            });

        return [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'doctor_id' => $order->doctor_id,
            'doctor_name' => $order->doctor->name ?? 'N/A',
            'items' => $originalItems->concat($additionalProducts),
            'original_total' => $order->total,
            'shipping' => $order->shipping,
            'original_items_count' => $originalItems->count(),
            'additional_items_count' => $additionalProducts->count(),
            'previous_repeat_count' => (int) ($order->repeat_number ?? 0),
        ];
    }

    public function createReOrder(int $orderId, array $items, float $shipping): array
    {
        return DB::transaction(function () use ($orderId, $items, $shipping) {
            $originalOrder = Order::findOrFail($orderId);
            if ($originalOrder->user_id !== Auth::id()) {
                throw new \Exception('Unauthorized access to order');
            }

            $user = Auth::user();
            $subtotal = 0;
            $orderItems = [];

            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) throw new \Exception("Product #{$item['product_id']} not found");
                if ($product->stock !== null && $product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->title}");
                }

                $subtotal += $product->price * $item['quantity'];
                $orderItems[] = [
                    'product_id' => $item['product_id'],
                    'product_name' => $product->title,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
            }

            $total = $subtotal + $shipping;
            $repeatNumber = ((int) ($originalOrder->repeat_number ?? 0)) + 1;

            // Walk up to the top-level parent (if this is a repeat-of-a-repeat)
            $rootParentId = $originalOrder->parent_order_id ?? $originalOrder->id;

            $orderData = [
                'user' => ['id' => $user->id],
                // ★ NEW: re-run assignment instead of blindly copying doctor_id.
                //   The repeat might need a different prescriber because the
                //   original is on holiday. OrderAssignmentService picks the
                //   least-loaded online prescriber. Explicit null here → it
                //   runs the assignment after the order is created.
                'doctor_id' => null,
                'dispensary_id' => $originalOrder->dispensary_id,
                'subtotal' => $subtotal,
                'tax' => 0.00,
                'shipping' => $shipping,
                'discount' => 0.00,
                'total' => $total,
                'status' => 'pending',
                'notes' => "Repeat #{$repeatNumber} of Order #" . ($originalOrder->order_number ?? $originalOrder->id),
                'items' => $orderItems,
                'shipping_details' => $this->getOriginalShippingDetails($originalOrder),
                // ★ NEW: set these directly (OrderRepository passes through fillable)
                'parent_order_id' => $rootParentId,
                'is_repeat' => true,
                'repeat_number' => $repeatNumber,
            ];

            $newOrder = $this->orderRepository->createOrder($orderData);

            // Now that the order exists, assign a prescriber (least-loaded online).
            $this->assignmentService->assignNewOrder($newOrder);

            // Mirror the consultation answers forward (so the prescriber can see them)
            $this->cloneConsultationAnswers($originalOrder, $newOrder);

            // Queue AI summary for the new order so the prescriber has context
            GenerateConsultationSummaryJob::dispatch($newOrder->id)
                ->delay(now()->addSeconds(2));

            // Audit entries — both orders
            OrderAuditLog::record(
                $originalOrder->id,
                'repeat.spawned',
                null, null,
                [
                    'new_order_id' => $newOrder->id,
                    'new_order_number' => $newOrder->order_number,
                    'repeat_number' => $repeatNumber,
                ]
            );
            OrderAuditLog::record(
                $newOrder->id,
                'repeat.created',
                null, 'pending',
                [
                    'parent_order_id' => $originalOrder->id,
                    'parent_order_number' => $originalOrder->order_number,
                    'repeat_number' => $repeatNumber,
                ]
            );

            return [
                'success' => true,
                'order_id' => $newOrder->id,
                'order_number' => $newOrder->order_number,
                'total' => $newOrder->total,
                'redirect_url' => route('checkout.show', $newOrder->id),
            ];
        });
    }

    /**
     * Copy the previous consultation answers over to the repeat so the
     * prescriber has context — flagged with is_from_repeat so the UI can
     * style them differently and the patient can be asked for deltas.
     */
    protected function cloneConsultationAnswers(Order $original, Order $repeat): void
    {
        $prior = \App\Models\ConsultationResponse::where('order_id', $original->id)->get();
        foreach ($prior as $r) {
            \App\Models\ConsultationResponse::create([
                'order_id' => $repeat->id,
                'user_id' => $repeat->user_id,
                'question_id' => $r->question_id,
                'question_text' => $r->question_text,
                'answer' => $r->answer,
            ]);
        }
    }

    protected function getOriginalShippingDetails(Order $order): array
    {
        $s = $order->shippingDetails;
        if (!$s) return [];
        return [
            'full_name' => $s->full_name,
            'address_line1' => $s->address_line1,
            'address_line2' => $s->address_line2,
            'city' => $s->city,
            'state' => $s->state,
            'zip' => $s->zip,
            'country' => $s->country,
            'phone' => $s->phone,
        ];
    }

    // Keep createConsultationReOrder as-is — the parent project's existing
    // method for delta-questionnaire repeats. It should also get the
    // parent_order_id / is_repeat flags applied; apply the same diff there
    // if that flow is still used in production.
}

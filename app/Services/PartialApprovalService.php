<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RefundRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Handles the case where a patient added more items to their basket than the
 * prescriber is willing to approve — the prescriber accepts a subset, and
 * the system auto-refunds the value of the removed items.
 *
 * Distinct from amendment:
 *   - Amendment = prescriber chose a DIFFERENT treatment (swap item X for Y)
 *   - Partial approval = prescriber accepts FEWER items than requested
 *
 * Refund reason is tagged "Partial approval" so the Phase 2 observer
 * auto-approves it and the money moves back to the customer without a
 * super-admin having to click.
 */
class PartialApprovalService
{
    public function __construct(
        protected OrderAssignmentService $assignmentService,
    ) {}

    /**
     * @param array<int,int>  $approvedItemIds  IDs of OrderItem rows to keep
     * @param array<int,int>  $quantities       optional map of order_item_id → new quantity (for dose reductions)
     */
    public function partiallyApprove(Order $order, array $approvedItemIds, string $reason, array $quantities = []): array
    {
        return DB::transaction(function () use ($order, $approvedItemIds, $reason, $quantities) {
            $doctorId = Auth::guard('doctor')->id();
            if (!$doctorId) throw new \RuntimeException('Not authorised as prescriber.');
            if ($order->doctor_id && (int) $order->doctor_id !== (int) $doctorId) {
                throw new \RuntimeException('Order assigned to a different prescriber.');
            }

            $allItems = $order->items()->get();

            $approvedSet = collect($approvedItemIds)->map(fn ($v) => (int) $v)->unique()->values();
            if ($approvedSet->isEmpty()) {
                throw new \InvalidArgumentException('At least one item must be approved — use the Reject action for zero-item decisions.');
            }
            if ($approvedSet->count() === $allItems->count() && empty($quantities)) {
                throw new \InvalidArgumentException('All items would be approved — use the normal Approve action instead.');
            }

            // Snapshot before
            $originalTotal = (float) $order->subtotal;
            $originalItemsSnapshot = $allItems->map(fn ($i) => [
                'order_item_id' => $i->id,
                'product_id' => $i->product_id,
                'name' => $i->product_name,
                'quantity' => $i->quantity,
                'price' => $i->price,
                'line_total' => $i->price * $i->quantity,
            ])->values()->toArray();

            // Split: approved survives (maybe at reduced qty), rejected gets removed
            $approvedKept = [];
            $rejectedRemoved = [];
            $newSubtotal = 0;

            foreach ($allItems as $item) {
                if ($approvedSet->contains($item->id)) {
                    $newQty = (int) ($quantities[$item->id] ?? $item->quantity);
                    $newQty = max(1, min($newQty, $item->quantity)); // can't increase qty here

                    if ($newQty < $item->quantity) {
                        // Partial qty reduction — remove surplus
                        $removedQty = $item->quantity - $newQty;
                        $removedValue = $removedQty * $item->price;
                        $item->update(['quantity' => $newQty]);

                        $approvedKept[] = [
                            'order_item_id' => $item->id,
                            'product_id' => $item->product_id,
                            'name' => $item->product_name,
                            'original_quantity' => $item->quantity + $removedQty,
                            'approved_quantity' => $newQty,
                            'quantity_reduced' => $removedQty,
                            'refund_value' => round($removedValue, 2),
                        ];
                    } else {
                        $approvedKept[] = [
                            'order_item_id' => $item->id,
                            'product_id' => $item->product_id,
                            'name' => $item->product_name,
                            'approved_quantity' => $newQty,
                        ];
                    }

                    $newSubtotal += $newQty * $item->price;
                } else {
                    // Whole item rejected
                    $rejectedRemoved[] = [
                        'order_item_id' => $item->id,
                        'product_id' => $item->product_id,
                        'name' => $item->product_name,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'line_total' => $item->quantity * $item->price,
                    ];
                    $item->delete();
                }
            }

            $refundAmount = round($originalTotal - $newSubtotal, 2);
            $shipping = (float) ($order->shipping ?? 0);
            $discount = (float) ($order->discount ?? 0);
            $newTotal = $newSubtotal + $shipping - $discount;

            // Update the order
            $order->update([
                'subtotal' => $newSubtotal,
                'total' => $newTotal,
                'original_amount' => $originalTotal,
                'amount_difference' => -$refundAmount,
                'partially_approved_at' => now(),
                'partial_approval_metadata' => [
                    'approved' => $approvedKept,
                    'rejected' => $rejectedRemoved,
                    'reason' => $reason,
                    'decided_by_doctor_id' => $doctorId,
                    'decided_at' => now()->toIso8601String(),
                    'original_total' => $originalTotal,
                    'new_total' => $newTotal,
                    'refund_amount' => $refundAmount,
                ],
                'notes' => trim(($order->notes ?? '')
                    . ' | Partially approved on ' . now()->format('d M Y H:i')
                    . ' — ' . count($rejectedRemoved) . ' item(s) rejected: ' . $reason),
            ]);

            // Create the auto-approved refund (Phase 2 observer handles it).
            if ($refundAmount > 0) {
                $originalPayment = $order->allPayments()
                    ->whereIn('payment_type', ['original', null])
                    ->where('status', 'paid')
                    ->where('amount', '>', 0)
                    ->first();

                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $refundAmount,
                    'status' => 'Refund',
                    'payment_method' => $originalPayment?->payment_method ?? 'super_payments',
                    'payment_type' => 'partial_approval_refund',
                    'payment_flow_status' => 'partial_approval',
                    'related_payment_id' => $originalPayment?->id,
                    'payment_details' => json_encode([
                        'reason' => 'Partial approval — rejected items refunded',
                        'original_total' => $originalTotal,
                        'new_total' => $newTotal,
                        'rejected_items' => $rejectedRemoved,
                    ]),
                ]);

                RefundRequest::create([
                    'order_id' => $order->id,
                    'customer_id' => $order->user_id,
                    'refund_amount' => $refundAmount,
                    'currency' => 'GBP',
                    'transaction_id' => $originalPayment?->payment_id,
                    // Phase 2 observer keys on prefix "Amendment" OR "Partial" — see RefundRequestObserver patch below
                    'reason' => 'Partial approval — prescriber rejected ' . count($rejectedRemoved) . ' item(s)',
                    'status' => 'pending',
                ]);
            }

            // Audit trail
            OrderAuditLog::record(
                $order->id,
                'status:partially_approved',
                $order->status,
                'partially_approved',
                [
                    'approved_count' => count($approvedKept),
                    'rejected_count' => count($rejectedRemoved),
                    'refund_amount' => $refundAmount,
                    'original_items' => $originalItemsSnapshot,
                    'reason' => $reason,
                ]
            );

            // Transition status
            $order->update(['status' => 'partially_approved']);

            return [
                'success' => true,
                'order_id' => $order->id,
                'approved_count' => count($approvedKept),
                'rejected_count' => count($rejectedRemoved),
                'refund_amount' => $refundAmount,
                'new_total' => $newTotal,
                'message' => count($rejectedRemoved) . ' item(s) rejected. £' . number_format($refundAmount, 2) . ' refund auto-approved.',
            ];
        });
    }
}

<?php

namespace App\Services;

use App\Jobs\NotifyAmendmentChargeJob;
use App\Models\Doctor;
use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\Product;
use App\Models\RefundRequest;
use App\Repositories\EmailRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Orchestrates prescription amendments.
 *
 * On amend:
 *   1. Validate the order can be amended
 *   2. Compute the price delta
 *   3. Update order items + totals + status
 *   4. ★ NEW: Issue a fresh Prescription row (via PrescriptionService)
 *            and mark the prior Rx superseded
 *   5. ★ NEW: Dispatch NotifyAmendmentChargeJob for customer follow-up
 *   6. Create the pending charge or the refund request as appropriate
 *   7. Audit-log everything
 *
 * Changes vs previous version:
 *   - calls PrescriptionService::issue() so every amendment gets a new
 *     signed PDF with a fresh prescription number (was previously just
 *     mutating the order, leaving the old PDF stale)
 *   - sets payment_due_at on the order so the reminder scheduler has
 *     something to key off
 *   - dispatches NotifyAmendmentChargeJob instead of only relying on the
 *     generic "order created" email — the patient gets a clear ask to pay
 *     the difference
 */
class OrderAmendmentService
{
    public function __construct(
        protected PaymentService $paymentService,
        protected EmailRepository $emailServices,
        protected PrescriptionService $prescriptionService,
    ) {}

    public function amendOrder(int $orderId, array $newItems, int $doctorId, ?string $reason = null): array
    {
        return DB::transaction(function () use ($orderId, $newItems, $doctorId, $reason) {
            $order = Order::with(['items.product', 'allPayments'])->findOrFail($orderId);

            Log::info('amending order', [
                'order_id' => $orderId,
                'status' => $order->status,
                'amendment_status' => $order->amendment_status,
            ]);

            // Pre-amendment snapshot
            $originalTotal = (float) $order->subtotal;
            $originalItemsSnapshot = $order->items->map(fn ($i) => [
                'product_id' => $i->product_id,
                'name' => $i->product_name,
                'quantity' => $i->quantity,
                'price' => $i->price,
            ])->toArray();

            $originalPayment = $order->allPayments()
                ->whereIn('payment_type', ['original', null])
                ->first() ?? $order->allPayments()->first();

            // Compute new amounts
            $newAmount = collect($newItems)->sum(fn ($i) => $i['price'] * $i['quantity']);
            $amountDifference = $newAmount - $originalTotal;

            // Mutate order
            $this->updateOrderDetails(
                $order, $newItems, $newAmount, $originalTotal,
                $amountDifference, $reason, $originalItemsSnapshot
            );

            // ★ NEW: issue fresh Rx + mark prior superseded
            $this->issueAmendmentPrescription($order, $doctorId, $reason, $newItems);

            // Handle charge/refund
            $paymentAction = $this->handlePaymentAdjustment(
                $order, $originalPayment, $originalTotal, $amountDifference
            );

            // ★ NEW: notify customer if additional payment required
            if ($amountDifference > 0) {
                $order->forceFill([
                    'payment_due_at' => now()->addHours(72),
                    'amendment_reminder_count' => 0,
                    'last_amendment_reminder_at' => null,
                ])->save();

                NotifyAmendmentChargeJob::dispatch($order->id, (float) $amountDifference);
            }

            // Generic email (kept — doctor's already-wired notification)
            $this->emailServices->sendOrderCreatedNotification($order);

            return [
                'original_order' => $order,
                'new_order' => $order,
                'payment_action' => $paymentAction,
            ];
        });
    }

    /**
     * Issues a new Prescription for the amended order and marks any prior
     * active prescriptions as superseded. Reason is recorded against the
     * prior Rx so the audit trail reads naturally.
     */
    protected function issueAmendmentPrescription(Order $order, int $doctorId, ?string $reason, array $newItems): ?Prescription
    {
        $doctor = Doctor::find($doctorId);
        if (!$doctor) {
            Log::warning('amendment: doctor missing — skipping Rx issue', ['doctor_id' => $doctorId]);
            return null;
        }

        // Convert cart items → Rx items
        $rxItems = array_map(function ($i) {
            $product = Product::find($i['product_id']);
            return [
                'product_id' => $product?->id,
                'medication_name' => $i['product_name'] ?? ($product->title ?? 'Amended item'),
                'strength' => $product?->strength ?? null,
                'quantity' => (int) $i['quantity'],
                'dose' => $product?->default_dose ?? null,
                'frequency' => $product?->default_frequency ?? null,
                'route' => $product?->default_route ?? null,
                'duration' => $product?->default_duration ?? null,
                'notes' => null,
            ];
        }, $newItems);

        try {
            $newRx = $this->prescriptionService->issue(
                $order->fresh(),
                $doctor,
                $reason ?: 'Amendment — see items',
                $rxItems
            );

            // Mark any older active Rx for this order as superseded.
            Prescription::query()
                ->where('order_id', $order->id)
                ->where('id', '!=', $newRx->id)
                ->whereNull('superseded_by_id')
                ->update([
                    'superseded_by_id' => $newRx->id,
                    'superseded_at' => now(),
                    'supersede_reason' => $reason ?: 'Amended by prescriber',
                ]);

            OrderAuditLog::record(
                $order->id,
                'prescription.superseded',
                null, null,
                [
                    'new_prescription_id' => $newRx->id,
                    'new_prescription_number' => $newRx->prescription_number,
                    'reason' => $reason,
                ]
            );

            return $newRx;
        } catch (\Throwable $e) {
            Log::error('amendment Rx issue failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            // Do NOT roll back the amendment — the order mutation has
            // clinical value. Flag it for manual Rx re-issue instead.
            OrderAuditLog::record(
                $order->id,
                'prescription.supersede_failed',
                null, null,
                ['error' => $e->getMessage()]
            );
            return null;
        }
    }

    protected function updateOrderDetails(
        Order $order, array $newItems, float $newAmount, float $originalTotal,
        float $amountDifference, ?string $reason, array $originalItemsSnapshot
    ): void {
        $shipping = (float) ($order->shipping ?? 0);
        $discount = (float) ($order->discount ?? 0);
        $newTotal = $newAmount + $shipping - $discount;
        $fromStatus = $order->status;

        $order->update([
            'subtotal' => $newAmount,
            'total' => $newTotal,
            'status' => 'amended',
            'amendment_status' => 'amended',
            'original_amount' => $originalTotal,
            'amount_difference' => $amountDifference,
            'amendment_reason' => $reason,
            'notes' => ($order->notes ? $order->notes . ' | ' : '')
                . 'Amended on ' . now()->format('d M Y H:i')
                . ($reason ? ': ' . $reason : ''),
            'is_prescribed' => true,
        ]);

        $order->items()->delete();
        foreach ($newItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        OrderAuditLog::record(
            $order->id, 'amended', $fromStatus, 'amended',
            [
                'reason' => $reason,
                'original_total' => $originalTotal,
                'new_total' => $newTotal,
                'amount_difference' => $amountDifference,
                'original_items' => $originalItemsSnapshot,
                'new_items' => $newItems,
            ]
        );
    }

    protected function handlePaymentAdjustment(Order $order, ?Payment $originalPayment, float $originalTotal, float $amountDifference): string|array
    {
        if ($amountDifference == 0) return 'no_action';

        if ($amountDifference < 0) {
            return $this->createRefundPayment($order, $originalPayment, $originalTotal, $amountDifference);
        }

        return $this->createAdditionalPayment($order, $originalPayment, $originalTotal, $amountDifference);
    }

    protected function createRefundPayment(Order $order, ?Payment $originalPayment, float $originalTotal, float $amountDifference): array
    {
        $refundAmount = abs($amountDifference);

        $refundPayment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'payment_id' => null,
            'amount' => $refundAmount,
            'status' => 'Refund',
            'payment_method' => $originalPayment->payment_method ?? 'super_payments',
            'payment_type' => 'amendment_refund',
            'payment_flow_status' => 'amend_pending',
            'related_payment_id' => $originalPayment?->id,
            'payment_details' => $originalPayment?->payment_details,
        ]);

        // Mark reason so RefundRequestObserver can auto-approve.
        RefundRequest::create([
            'order_id' => $order->id,
            'customer_id' => $order->user_id,
            'refund_amount' => $refundAmount,
            'currency' => 'GBP',
            'transaction_id' => $originalPayment?->payment_id,
            'reason' => 'Amendment — prescriber reduced treatment',
            'status' => 'pending',
        ]);

        return [
            'action' => 'refund',
            'refund_payment' => $refundPayment,
        ];
    }

    protected function createAdditionalPayment(Order $order, ?Payment $originalPayment, float $originalTotal, float $amountDifference): array
    {
        $additionalPayment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'payment_id' => null,
            'amount' => $amountDifference,
            'status' => 'pending',
            'payment_method' => 'super_payments',
            'payment_type' => 'amendment_additional',
            'payment_flow_status' => 'amend_pending',
            'related_payment_id' => $originalPayment?->id,
            'payment_details' => json_encode([
                'reason' => 'Order amendment — additional payment',
                'original_total' => $originalTotal,
                'new_total' => $order->total,
                'difference' => $amountDifference,
            ]),
        ]);

        return [
            'action' => 'collect',
            'additional_payment' => $additionalPayment,
        ];
    }

    public function getPaymentSummary(int $orderId): array
    {
        $order = Order::with('allPayments')->findOrFail($orderId);

        return [
            'order' => $order,
            'original_amount' => $order->original_amount,
            'current_amount' => $order->total,
            'amount_difference' => $order->amount_difference,
            'total_paid' => $order->allPayments->where('status', 'paid')->where('amount', '>', 0)->sum('amount'),
            'total_refunded' => abs($order->allPayments->where('payment_type', 'amendment_refund')->sum('amount')),
            'pending_amount' => $order->allPayments->where('status', 'pending')->where('amount', '>', 0)->sum('amount'),
            'payments_breakdown' => [
                'original' => $order->allPayments->whereIn('payment_type', ['original', null]),
                'refunds' => $order->allPayments->where('payment_type', 'amendment_refund'),
                'additional' => $order->allPayments->where('payment_type', 'amendment_additional'),
            ],
        ];
    }
}

<?php

namespace App\Jobs;

use App\Mail\AmendmentChargeDueMail;
use App\Models\Order;
use App\Models\OrderAuditLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Fires once immediately after an amendment that increases the total.
 * Reminders are handled separately by SendAmendmentReminderJob via the
 * scheduler.
 */
class NotifyAmendmentChargeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $orderId,
        public float $amountDifference,
    ) {}

    public function handle(): void
    {
        $order = Order::with('customer')->find($this->orderId);
        if (!$order || !$order->customer?->email) {
            Log::warning('NotifyAmendmentChargeJob: order or customer missing', [
                'order_id' => $this->orderId,
            ]);
            return;
        }

        try {
            Mail::to($order->customer->email)
                ->queue(new AmendmentChargeDueMail($order, $this->amountDifference, false));

            OrderAuditLog::record(
                $order->id,
                'amendment.charge.notified',
                null, null,
                [
                    'amount' => $this->amountDifference,
                    'to' => $order->customer->email,
                ]
            );
        } catch (\Throwable $e) {
            Log::error('amendment charge notify failed', [
                'order_id' => $this->orderId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}

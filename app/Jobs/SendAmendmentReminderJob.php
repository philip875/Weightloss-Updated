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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Scheduled hourly. For every order that has an outstanding amendment
 * charge:
 *   - sends up to 3 reminders at ~24h / ~48h / ~72h since last contact
 *   - after the 3rd reminder, flags the order for support review (no
 *     automatic cancellation — humans make that call)
 */
class SendAmendmentReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $cutoff = now()->subHours(24);

        $orders = Order::query()
            ->with('customer')
            ->where('amendment_status', 'amended')
            ->where('amount_difference', '>', 0)
            ->where('amendment_reminder_count', '<', 3)
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('last_amendment_reminder_at')
                  ->orWhere('last_amendment_reminder_at', '<=', $cutoff);
            })
            ->whereHas('allPayments', fn ($q) =>
                $q->where('payment_type', 'amendment_additional')
                  ->where('status', 'pending')
                  ->where('amount', '>', 0)
            )
            ->get();

        Log::info('amendment reminder scan', ['count' => $orders->count()]);

        foreach ($orders as $order) {
            try {
                if (!$order->customer?->email) continue;

                Mail::to($order->customer->email)
                    ->queue(new AmendmentChargeDueMail(
                        $order,
                        (float) $order->amount_difference,
                        true
                    ));

                $newCount = $order->amendment_reminder_count + 1;

                DB::table('orders')->where('id', $order->id)->update([
                    'amendment_reminder_count' => $newCount,
                    'last_amendment_reminder_at' => now(),
                    'updated_at' => now(),
                ]);

                OrderAuditLog::record(
                    $order->id,
                    'amendment.charge.reminded',
                    null, null,
                    [
                        'reminder_number' => $newCount,
                        'amount' => $order->amount_difference,
                    ]
                );

                // 3rd reminder → flag for support review
                if ($newCount >= 3) {
                    OrderAuditLog::record(
                        $order->id,
                        'amendment.charge.escalated',
                        null, null,
                        ['reason' => '3 reminders sent without payment — support review required']
                    );
                }
            } catch (\Throwable $e) {
                Log::error('amendment reminder failed', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}

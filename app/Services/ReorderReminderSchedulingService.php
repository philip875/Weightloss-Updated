<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Models\OrderStatusHistory;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\PrescriptionReorderReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Spawns PrescriptionReorderReminder rows when a prescription is issued.
 *
 * Called from the PrescriptionObserver::created() hook, so it happens every
 * time a Rx lands in the DB — whether via normal prescribe, amendment, or
 * repeat prescription.
 *
 * Per-item logic:
 *   1. Parse the duration_days from the item (accepts either the new
 *      duration_days integer or parses the free-text duration)
 *   2. Compute supply_started_at = delivered_at → shipped_at → issued_at + 2d
 *   3. expected_runout_at = supply_started_at + duration_days
 *   4. remind_at = expected_runout_at - lead_time_days
 *   5. Insert a reminder row (or skip if duration unknown)
 *
 * Reminders for superseded prescriptions are cancelled so the patient
 * doesn't get stale reminders for amended treatments.
 */
class ReorderReminderSchedulingService
{
    public function spawnForPrescription(Prescription $rx): int
    {
        if (!config('reorder_reminders.enabled', true)) {
            return 0;
        }

        $order = $rx->order;
        if (!$order) return 0;

        $supplyStartedAt = $this->estimateSupplyStart($order, $rx);
        $leadDays = (int) config('reorder_reminders.lead_time_days', 7);

        $spawned = 0;

        DB::transaction(function () use ($rx, $order, $supplyStartedAt, $leadDays, &$spawned) {
            foreach ($rx->items as $item) {
                $durationDays = $this->resolveDurationDays($item);

                if (!$durationDays || $durationDays < 1) {
                    Log::info('reorder reminder skipped — no duration', [
                        'prescription_item_id' => $item->id,
                    ]);
                    continue;
                }

                // Persist the normalised duration onto the item so queries
                // don't have to string-parse later.
                if ($item->duration_days !== $durationDays) {
                    $item->update(['duration_days' => $durationDays]);
                }

                $runout = $supplyStartedAt->copy()->addDays($durationDays);
                $remindAt = $runout->copy()->subDays($leadDays);
                if ($remindAt->isPast()) {
                    // Very short supply (e.g. 7 days with 7-day lead) — remind tomorrow.
                    $remindAt = now()->addDay()->startOfDay();
                }

                PrescriptionReorderReminder::create([
                    'user_id' => $rx->patient_id,
                    'order_id' => $rx->order_id,
                    'prescription_id' => $rx->id,
                    'prescription_item_id' => $item->id,
                    'product_id' => $item->product_id,
                    'medication_name' => $item->medication_name,
                    'duration_days' => $durationDays,
                    'supply_started_at' => $supplyStartedAt->toDateString(),
                    'expected_runout_at' => $runout->toDateString(),
                    'remind_at' => $remindAt->toDateString(),
                    'lead_time_days' => $leadDays,
                    'status' => 'pending',
                ]);

                $spawned++;
            }

            OrderAuditLog::record(
                $rx->order_id,
                'reorder_reminders.spawned',
                null, null,
                [
                    'prescription_id' => $rx->id,
                    'count' => $spawned,
                ]
            );
        });

        return $spawned;
    }

    /**
     * Cancel pending reminders for a superseded prescription so the patient
     * doesn't get a reminder for a dose that's no longer valid.
     */
    public function cancelForPrescription(Prescription $rx): int
    {
        $count = PrescriptionReorderReminder::where('prescription_id', $rx->id)
            ->whereIn('status', ['pending'])
            ->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

        if ($count > 0) {
            OrderAuditLog::record(
                $rx->order_id,
                'reorder_reminders.cancelled',
                null, null,
                ['prescription_id' => $rx->id, 'count' => $count]
            );
        }

        return $count;
    }

    /* ─── Helpers ─────────────────────────────────────────────── */

    protected function estimateSupplyStart(Order $order, Prescription $rx): Carbon
    {
        // Best: delivered_at from OrderStatusHistory
        $delivered = OrderStatusHistory::query()
            ->where('order_id', $order->id)
            ->where('to_status', 'delivered')
            ->latest('created_at')
            ->first();
        if ($delivered) return Carbon::parse($delivered->created_at);

        // Next: shipped_at
        $shipped = OrderStatusHistory::query()
            ->where('order_id', $order->id)
            ->where('to_status', 'shipped')
            ->latest('created_at')
            ->first();
        if ($shipped) return Carbon::parse($shipped->created_at);

        // Fallback: issued_at + shipping lag
        $lag = (int) config('reorder_reminders.default_shipping_days', 2);
        return Carbon::parse($rx->issued_at)->addDays($lag);
    }

    /**
     * Resolve duration for a prescription item.
     * Order of preference:
     *   1. Explicit duration_days column
     *   2. Product's default_duration_days (if the catalogue knows)
     *   3. Parse the free-text duration string
     */
    protected function resolveDurationDays(PrescriptionItem $item): ?int
    {
        if (!empty($item->duration_days)) {
            return (int) $item->duration_days;
        }

        $product = $item->product;
        if ($product && !empty($product->default_duration_days ?? null)) {
            return (int) $product->default_duration_days;
        }

        return $this->parseDurationText($item->duration ?? '');
    }

    protected function parseDurationText(string $text): ?int
    {
        if ($text === '') return null;
        $text = strtolower(trim($text));

        // Common quick wins: "4 weeks", "1 month", "28 days"
        if (preg_match('/(\d+)\s*([a-z]+)/', $text, $m)) {
            $n = (int) $m[1];
            $unit = rtrim($m[2], 's'); // weeks → week etc.
            $map = config('reorder_reminders.duration_parsing', []);
            foreach ($map as $key => $days) {
                if (strpos($key, $unit) === 0 || $unit === $key) {
                    return $n * (int) $days;
                }
            }
        }

        return null;
    }
}

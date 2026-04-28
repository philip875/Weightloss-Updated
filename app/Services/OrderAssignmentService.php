<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Order;
use App\Models\OrderAuditLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Fair-share prescriber assignment.
 *
 * - assignNewOrder(Order)         : pick the least-loaded online doctor and
 *                                   stamp them on the order. No-op if no one
 *                                   is online — the order stays unassigned
 *                                   and shows up in the shared queue.
 * - releaseDoctor(Doctor)         : doctor has gone off-shift. Any of their
 *                                   orders that are still in 'pending' state
 *                                   (i.e. not yet actioned) are released back
 *                                   to the pool and redistributed.
 * - reassignDoctor(Doctor, actor) : super-admin forcibly redistributes an
 *                                   absent doctor's entire open queue
 *                                   (pending + awaiting_customer_info) across
 *                                   the remaining available doctors.
 *
 * The "load" metric is the count of orders in pending or awaiting_customer_info
 * already assigned to that doctor. Ties are broken by last_seen_at ascending
 * so the doctor who has been idle longest gets the next order.
 */
class OrderAssignmentService
{
    protected DoctorAvailabilityService $availability;

    public function __construct(DoctorAvailabilityService $availability)
    {
        $this->availability = $availability;
    }

    public function assignNewOrder(Order $order): ?Doctor
    {
        if (!empty($order->doctor_id)) {
            return $order->doctor; // already assigned
        }

        $chosen = $this->pickLeastLoadedOnline();
        if (!$chosen) {
            return null;
        }

        $order->doctor_id = $chosen->id;
        $order->save();

        OrderAuditLog::record(
            $order->id,
            'assigned',
            $order->status,
            $order->status,
            [
                'doctor_id'   => $chosen->id,
                'doctor_name' => $chosen->name,
                'strategy'    => 'least_loaded_online',
            ]
        );

        return $chosen;
    }

    /**
     * Release a doctor's in-flight queue when they go off-shift.
     *
     * Includes both 'pending' (not yet reviewed) and 'awaiting_customer_info'
     * (prescriber asked a question, waiting on patient reply) so the whole
     * active queue is redistributed rather than sitting idle with an
     * off-shift doctor. 'approved' orders are deliberately NOT released —
     * that was a medical judgement by the specific doctor and shouldn't be
     * moved without super-admin intervention.
     */
    public function releaseDoctor(Doctor $doctor): int
    {
        if (!config('prescriber.release_pending_on_off_shift', true)) {
            return 0;
        }

        return DB::transaction(function () use ($doctor) {
            $inFlight = Order::where('doctor_id', $doctor->id)
                ->whereIn('status', ['pending', 'awaiting_customer_info'])
                ->get();

            $count = 0;
            foreach ($inFlight as $order) {
                $previousDoctorId = $order->doctor_id;
                $order->doctor_id = null;
                $order->save();

                OrderAuditLog::record(
                    $order->id,
                    'released',
                    $order->status,
                    $order->status,
                    [
                        'released_from_doctor_id' => $previousDoctorId,
                        'reason'                  => 'doctor_off_shift',
                    ]
                );

                // Try to immediately auto-assign to someone else.
                $this->assignNewOrder($order->fresh());
                $count++;
            }
            return $count;
        });
    }

    /**
     * Super-admin forcibly reassigns an absent doctor's entire open queue.
     * Rotates through the available pool round-robin so load stays even
     * even when many orders are being moved at once.
     */
    public function reassignDoctor(Doctor $doctor, string $reason = 'admin_forced'): int
    {
        return DB::transaction(function () use ($doctor, $reason) {
            $pool = $this->availability->available()
                ->reject(fn ($d) => $d->id === $doctor->id)
                ->values();

            if ($pool->isEmpty()) {
                return 0;
            }

            $orders = Order::where('doctor_id', $doctor->id)
                ->whereIn('status', ['pending', 'awaiting_customer_info'])
                ->get();

            $i = 0;
            foreach ($orders as $order) {
                $target = $pool[$i % $pool->count()];
                $previousId = $order->doctor_id;
                $order->doctor_id = $target->id;
                $order->save();

                OrderAuditLog::record(
                    $order->id,
                    'reassigned',
                    $order->status,
                    $order->status,
                    [
                        'from_doctor_id' => $previousId,
                        'to_doctor_id'   => $target->id,
                        'to_doctor_name' => $target->name,
                        'reason'         => $reason,
                    ]
                );

                $i++;
            }
            return $orders->count();
        });
    }

    protected function pickLeastLoadedOnline(): ?Doctor
    {
        $available = $this->availability->available();
        if ($available->isEmpty()) {
            return null;
        }

        $loadPerDoctor = Order::query()
            ->whereIn('doctor_id', $available->pluck('id'))
            ->whereIn('status', ['pending', 'awaiting_customer_info'])
            ->selectRaw('doctor_id, COUNT(*) as load_count')
            ->groupBy('doctor_id')
            ->pluck('load_count', 'doctor_id');

        return $available
            ->sortBy(function (Doctor $d) use ($loadPerDoctor) {
                return [
                    (int) ($loadPerDoctor[$d->id] ?? 0),
                    // Longest-idle wins ties. last_seen_at guaranteed present
                    // because available() filters by the heartbeat window.
                    optional($d->last_seen_at)->timestamp ?? PHP_INT_MAX,
                ];
            })
            ->first();
    }
}
